<?php
/**
 * API - Recuperação de Senha
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../config/email.php';

$database = new Database();
$db = $database->getConnection();

// Obtém dados do POST
$data = json_decode(file_get_contents("php://input"));

// Validação
if (empty($data->email)) {
    Response::validationError(["email" => "Email é obrigatório"]);
}

try {
    // Verifica se usuário existe
    $query = "SELECT id, nome, email FROM usuarios WHERE email = :email LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $data->email);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        // Por segurança, retorna sucesso mesmo se email não existir
        Response::success(null, "Se o email estiver cadastrado, você receberá instruções para recuperação");
    }

    $usuario = $stmt->fetch();

    // Gera token único
    $token = bin2hex(random_bytes(32));
    $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // Salva token no banco
    $query = "INSERT INTO tokens_recuperacao (usuario_id, token, expira_em) VALUES (:usuario_id, :token, :expira_em)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':usuario_id', $usuario['id']);
    $stmt->bindParam(':token', $token);
    $stmt->bindParam(':expira_em', $expira);
    $stmt->execute();

    // Enviar email com link de recuperação
    $linkRecuperacao = BASE_URL . "/recuperar-senha.html?token=" . $token;

    try {
        Email::sendTemplate(
            $usuario['email'],
            'Recuperação de Senha - ' . (EMAIL_FROM_NAME ?? 'Plataforma de Venda'),
            'recuperar-senha',
            array(
                'nome' => $usuario['nome'],
                'url_reset' => $linkRecuperacao,
                'expira_em' => '1 hora',
                'platform_name' => EMAIL_FROM_NAME ?? 'Plataforma de Venda'
            )
        );
    } catch (Exception $e) {
        error_log("Erro ao enviar email de recuperação: " . $e->getMessage());
    }

    // Retornar resposta (em modo debug, retorna o link também)
    if (DEBUG_MODE) {
        Response::success([
            'link' => $linkRecuperacao
        ], "Email de recuperação enviado (modo debug)");
    } else {
        Response::success(null, "Se o email estiver cadastrado, você receberá instruções para recuperação");
    }

} catch(PDOException $e) {
    Response::error("Erro ao processar recuperação de senha", 500);
}
?>
