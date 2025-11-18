<?php
/**
 * API - Cadastro de Usuário (Compatível com PHP 5.6)
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../config/email.php';

$database = new Database();
$db = $database->getConnection();

// Obtém dados do POST
$data = json_decode(file_get_contents("php://input"));

// Validação
$errors = array();

if (empty($data->nome)) {
    $errors['nome'] = "Nome é obrigatório";
}

if (empty($data->email)) {
    $errors['email'] = "Email é obrigatório";
} elseif (!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Email inválido";
}

if (empty($data->senha)) {
    $errors['senha'] = "Senha é obrigatória";
} elseif (strlen($data->senha) < 6) {
    $errors['senha'] = "Senha deve ter no mínimo 6 caracteres";
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(array(
        "success" => false,
        "message" => "Erros de validação",
        "errors" => $errors
    ), JSON_UNESCAPED_UNICODE);
    exit();
}

try {
    // Verifica se email já existe
    $query = "SELECT id FROM usuarios WHERE email = :email LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $data->email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        http_response_code(400);
        echo json_encode(array(
            "success" => false,
            "message" => "Email já cadastrado"
        ), JSON_UNESCAPED_UNICODE);
        exit();
    }

    // Hash da senha
    $senhaHash = password_hash($data->senha, PASSWORD_DEFAULT);

    // Insere usuário
    $query = "INSERT INTO usuarios (nome, email, senha, telefone) VALUES (:nome, :email, :senha, :telefone)";
    $stmt = $db->prepare($query);

    $stmt->bindParam(':nome', $data->nome);
    $stmt->bindParam(':email', $data->email);
    $stmt->bindParam(':senha', $senhaHash);
    $telefone = isset($data->telefone) ? $data->telefone : null;
    $stmt->bindParam(':telefone', $telefone);

    if ($stmt->execute()) {
        $usuarioId = $db->lastInsertId();

        // Gera token JWT
        $token = JWT::encode(array(
            'id' => $usuarioId,
            'email' => $data->email,
            'tipo' => 'consumidor'
        ));

        // Enviar email de boas-vindas (não bloqueia o cadastro se falhar)
        try {
            $urlLogin = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . "/app/login.html";

            Email::sendTemplate(
                $data->email,
                'Bem-vindo à ' . (EMAIL_FROM_NAME ?? 'Plataforma de Venda'),
                'bem-vindo',
                array(
                    'nome' => $data->nome,
                    'email' => $data->email,
                    'url_login' => $urlLogin,
                    'platform_name' => EMAIL_FROM_NAME ?? 'Plataforma de Venda'
                )
            );
        } catch (Exception $e) {
            // Log erro mas não falha o cadastro
            error_log("Erro ao enviar email de boas-vindas: " . $e->getMessage());
        }

        http_response_code(201);
        echo json_encode(array(
            "success" => true,
            "message" => "Cadastro realizado com sucesso",
            "data" => array(
                'token' => $token,
                'usuario' => array(
                    'id' => $usuarioId,
                    'nome' => $data->nome,
                    'email' => $data->email,
                    'tipo' => 'consumidor'
                )
            )
        ), JSON_UNESCAPED_UNICODE);
    }

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(array(
        "success" => false,
        "message" => "Erro ao processar cadastro"
    ), JSON_UNESCAPED_UNICODE);
}
?>
