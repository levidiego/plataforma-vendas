<?php
/**
 * API - Atualizar Status do Pedido (Admin Only)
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

// Verificar se é admin
if (!isset($payload['tipo']) || $payload['tipo'] !== 'admin') {
    Response::forbidden("Acesso negado. Apenas administradores podem atualizar status de pedidos.");
}

// Pegar dados do request
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['pedido_id']) || !isset($data['status'])) {
    Response::badRequest("Pedido ID e status são obrigatórios");
}

$pedidoId = intval($data['pedido_id']);
$novoStatus = $data['status'];

// Validar status
$statusValidos = ['pendente', 'confirmado', 'entregue', 'cancelado'];
if (!in_array($novoStatus, $statusValidos)) {
    Response::badRequest("Status inválido. Use: " . implode(', ', $statusValidos));
}

try {
    // Verificar se o pedido existe
    $queryCheck = "SELECT id, status FROM pedidos WHERE id = :pedido_id";
    $stmtCheck = $db->prepare($queryCheck);
    $stmtCheck->bindParam(':pedido_id', $pedidoId, PDO::PARAM_INT);
    $stmtCheck->execute();

    $pedido = $stmtCheck->fetch();
    if (!$pedido) {
        Response::notFound("Pedido não encontrado");
    }

    // Atualizar status
    $query = "UPDATE pedidos SET status = :status, atualizado_em = NOW() WHERE id = :pedido_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $novoStatus);
    $stmt->bindParam(':pedido_id', $pedidoId, PDO::PARAM_INT);

    if ($stmt->execute()) {
        Response::success([
            'message' => 'Status do pedido atualizado com sucesso',
            'pedido_id' => $pedidoId,
            'status_anterior' => $pedido['status'],
            'status_atual' => $novoStatus
        ]);
    } else {
        Response::error("Erro ao atualizar status do pedido", 500);
    }

} catch(PDOException $e) {
    Response::error("Erro ao atualizar status: " . $e->getMessage(), 500);
}
?>
