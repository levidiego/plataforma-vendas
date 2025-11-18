<?php
/**
 * API - Atualizar Dados do Usuário
 */

require_once '../../config/config.php';
require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Verificar autenticação
$token = JWT::getBearerToken();
if (!$token) {
    Response::unauthorized();
}

$payload = JWT::decode($token);
if (!$payload) {
    Response::unauthorized("Token inválido");
}

$usuarioId = $payload['id'];

// Obtém dados do POST
$data = json_decode(file_get_contents("php://input"));

try {
    $query = "UPDATE usuarios SET telefone = :telefone WHERE id = :id";

    $stmt = $db->prepare($query);
    $telefone = $data->telefone ?? null;
    $stmt->bindParam(':telefone', $telefone);
    $stmt->bindParam(':id', $usuarioId, PDO::PARAM_INT);

    if ($stmt->execute()) {
        Response::success(null, "Dados atualizados com sucesso");
    } else {
        Response::error("Erro ao atualizar dados", 400);
    }

} catch(PDOException $e) {
    Response::error("Erro ao atualizar dados", 500);
}
?>
