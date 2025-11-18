<?php
/**
 * API - Login de Usuário (Compatível com PHP 5.6)
 */

require_once '../../config/config.php';
require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Obtém dados do POST
$data = json_decode(file_get_contents("php://input"));

// Validação
if (empty($data->email) || empty($data->senha)) {
    http_response_code(422);
    echo json_encode(array(
        "success" => false,
        "message" => "Email e senha são obrigatórios",
        "errors" => array(
            "email" => "Email é obrigatório",
            "senha" => "Senha é obrigatória"
        )
    ), JSON_UNESCAPED_UNICODE);
    exit();
}

try {
    // Busca usuário
    $query = "SELECT id, nome, email, senha, tipo, foto_perfil FROM usuarios WHERE email = :email LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $data->email);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        http_response_code(401);
        echo json_encode(array(
            "success" => false,
            "message" => "Email ou senha incorretos"
        ), JSON_UNESCAPED_UNICODE);
        exit();
    }

    $usuario = $stmt->fetch();

    // Verifica senha
    if (!password_verify($data->senha, $usuario['senha'])) {
        http_response_code(401);
        echo json_encode(array(
            "success" => false,
            "message" => "Email ou senha incorretos"
        ), JSON_UNESCAPED_UNICODE);
        exit();
    }

    // Gera token JWT
    $token = JWT::encode(array(
        'id' => $usuario['id'],
        'email' => $usuario['email'],
        'tipo' => $usuario['tipo']
    ));

    http_response_code(200);
    echo json_encode(array(
        "success" => true,
        "message" => "Login realizado com sucesso",
        "data" => array(
            'token' => $token,
            'usuario' => array(
                'id' => $usuario['id'],
                'nome' => $usuario['nome'],
                'email' => $usuario['email'],
                'tipo' => $usuario['tipo'],
                'foto_perfil' => $usuario['foto_perfil']
            )
        )
    ), JSON_UNESCAPED_UNICODE);

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(array(
        "success" => false,
        "message" => "Erro ao processar login"
    ), JSON_UNESCAPED_UNICODE);
}
?>
