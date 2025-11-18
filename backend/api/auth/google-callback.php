<?php
/**
 * API - Google OAuth Callback
 * Recebe o código de autorização do Google e autentica o usuário
 */

session_start();

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../config/oauth-google.php';
require_once '../../config/email.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Verificar se OAuth está configurado
    if (!GoogleOAuth::isConfigured()) {
        throw new Exception('Google OAuth não está configurado. Configure CLIENT_ID e CLIENT_SECRET.');
    }

    // Obter código e estado da URL
    $code = $_GET['code'] ?? null;
    $state = $_GET['state'] ?? null;
    $error = $_GET['error'] ?? null;

    // Verificar se houve erro
    if ($error) {
        $errorMessage = match($error) {
            'access_denied' => 'Você negou o acesso à sua conta Google',
            'invalid_request' => 'Requisição inválida',
            default => 'Erro ao autenticar com Google: ' . $error
        };

        header('Location: ' . BASE_URL . '/app/login.html?error=' . urlencode($errorMessage));
        exit;
    }

    // Validar código
    if (!$code) {
        throw new Exception('Código de autorização não fornecido');
    }

    // Validar estado (proteção CSRF)
    if (!GoogleOAuth::validateState($state)) {
        throw new Exception('Estado inválido. Possível ataque CSRF.');
    }

    // Trocar código por access token
    $tokenData = GoogleOAuth::getAccessToken($code);

    if (!$tokenData) {
        throw new Exception('Erro ao obter access token do Google');
    }

    $accessToken = $tokenData['access_token'];

    // Obter informações do usuário
    $userInfo = GoogleOAuth::getUserInfo($accessToken);

    if (!$userInfo) {
        throw new Exception('Erro ao obter informações do usuário do Google');
    }

    // Dados do usuário
    $googleId = $userInfo['id'];
    $email = $userInfo['email'];
    $nome = $userInfo['name'] ?? $userInfo['given_name'] ?? 'Usuário Google';
    $fotoPerfil = $userInfo['picture'] ?? null;
    $emailVerified = $userInfo['verified_email'] ?? false;

    // Verificar se usuário já existe (por email ou google_id)
    $query = "SELECT id, nome, email, google_id, tipo
              FROM usuarios
              WHERE email = :email OR google_id = :google_id
              LIMIT 1";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':google_id', $googleId);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // Usuário já existe - fazer login

        // Se não tinha google_id, atualizar
        if (!$usuario['google_id']) {
            $updateQuery = "UPDATE usuarios
                           SET google_id = :google_id,
                               foto_perfil = :foto_perfil,
                               atualizado_em = CURRENT_TIMESTAMP
                           WHERE id = :id";
            $updateStmt = $db->prepare($updateQuery);
            $updateStmt->bindParam(':google_id', $googleId);
            $updateStmt->bindParam(':foto_perfil', $fotoPerfil);
            $updateStmt->bindParam(':id', $usuario['id']);
            $updateStmt->execute();
        }

        $usuarioId = $usuario['id'];
        $usuarioNome = $usuario['nome'];
        $usuarioTipo = $usuario['tipo'];

    } else {
        // Usuário não existe - criar conta

        $insertQuery = "INSERT INTO usuarios (nome, email, google_id, foto_perfil, tipo, senha)
                       VALUES (:nome, :email, :google_id, :foto_perfil, 'consumidor', '')";

        $insertStmt = $db->prepare($insertQuery);
        $insertStmt->bindParam(':nome', $nome);
        $insertStmt->bindParam(':email', $email);
        $insertStmt->bindParam(':google_id', $googleId);
        $insertStmt->bindParam(':foto_perfil', $fotoPerfil);

        if (!$insertStmt->execute()) {
            throw new Exception('Erro ao criar usuário');
        }

        $usuarioId = $db->lastInsertId();
        $usuarioNome = $nome;
        $usuarioTipo = 'consumidor';

        // Enviar email de boas-vindas (não bloqueia se falhar)
        try {
            $urlLogin = BASE_URL . "/app/login.html";

            Email::sendTemplate(
                $email,
                'Bem-vindo à ' . (EMAIL_FROM_NAME ?? 'Plataforma de Venda'),
                'bem-vindo',
                array(
                    'nome' => $nome,
                    'email' => $email,
                    'url_login' => $urlLogin,
                    'platform_name' => EMAIL_FROM_NAME ?? 'Plataforma de Venda'
                )
            );
        } catch (Exception $e) {
            error_log("Erro ao enviar email de boas-vindas (Google OAuth): " . $e->getMessage());
        }
    }

    // Gerar token JWT
    $token = JWT::encode(array(
        'id' => $usuarioId,
        'email' => $email,
        'tipo' => $usuarioTipo
    ));

    // Redirecionar para o app com token
    $redirectUrl = BASE_URL . '/app/login.html?google_auth=success&token=' . $token . '&nome=' . urlencode($usuarioNome);

    header('Location: ' . $redirectUrl);
    exit;

} catch (Exception $e) {
    error_log("Google OAuth Error: " . $e->getMessage());

    $errorMessage = DEBUG_MODE ? $e->getMessage() : 'Erro ao autenticar com Google';
    header('Location: ' . BASE_URL . '/app/login.html?error=' . urlencode($errorMessage));
    exit;
}
?>
