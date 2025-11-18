<?php
/**
 * API - Deletar Produto
 * Requer autenticação de Admin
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
    Response::unauthorized();
}

// Verificar se é admin
if ($payload['tipo'] !== 'admin') {
    Response::unauthorized('Acesso permitido apenas para administradores');
}

try {
    // Obter ID do produto (via DELETE body ou query string)
    $id = 0;

    // Tentar obter do body
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset($data['id'])) {
        $id = intval($data['id']);
    }

    // Se não veio no body, tentar query string
    if ($id === 0 && isset($_GET['id'])) {
        $id = intval($_GET['id']);
    }

    if ($id === 0) {
        Response::validationError(['id' => 'ID do produto é obrigatório']);
    }

    // Verificar se produto existe
    $queryCheck = "SELECT id, nome FROM produtos WHERE id = :id";
    $stmtCheck = $db->prepare($queryCheck);
    $stmtCheck->bindParam(':id', $id, PDO::PARAM_INT);
    $stmtCheck->execute();

    if ($stmtCheck->rowCount() === 0) {
        Response::notFound('Produto não encontrado');
    }

    $produto = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    // Verificar se produto está em pedidos
    $queryPedidos = "SELECT COUNT(*) as total FROM pedidos WHERE produto_id = :id";
    $stmtPedidos = $db->prepare($queryPedidos);
    $stmtPedidos->bindParam(':id', $id, PDO::PARAM_INT);
    $stmtPedidos->execute();
    $pedidosCount = $stmtPedidos->fetch(PDO::FETCH_ASSOC)['total'];

    if ($pedidosCount > 0) {
        // Se tem pedidos, apenas desativar em vez de deletar
        $queryDesativar = "UPDATE produtos SET ativo = 0 WHERE id = :id";
        $stmtDesativar = $db->prepare($queryDesativar);
        $stmtDesativar->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmtDesativar->execute()) {
            Response::success([
                'message' => "Produto '{$produto['nome']}' desativado com sucesso (possui {$pedidosCount} pedido(s) vinculado(s))",
                'produto_id' => $id,
                'desativado' => true
            ]);
        } else {
            Response::error('Erro ao desativar produto', 500);
        }
    } else {
        // Se não tem pedidos, pode deletar permanentemente
        $queryDelete = "DELETE FROM produtos WHERE id = :id";
        $stmtDelete = $db->prepare($queryDelete);
        $stmtDelete->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmtDelete->execute()) {
            Response::success([
                'message' => "Produto '{$produto['nome']}' deletado com sucesso",
                'produto_id' => $id,
                'deletado' => true
            ]);
        } else {
            Response::error('Erro ao deletar produto', 500);
        }
    }

} catch(PDOException $e) {
    Response::error('Erro ao deletar produto: ' . $e->getMessage(), 500);
}
?>
