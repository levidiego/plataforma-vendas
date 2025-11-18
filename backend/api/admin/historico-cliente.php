<?php
/**
 * API - Histórico de Compras do Cliente (Admin Only)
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
    Response::forbidden("Acesso negado");
}

if (!isset($_GET['cliente_id'])) {
    Response::badRequest("ID do cliente é obrigatório");
}

$clienteId = intval($_GET['cliente_id']);

try {
    // Buscar informações do cliente
    $queryCliente = "SELECT id, nome, email, telefone, criado_em FROM usuarios WHERE id = :cliente_id";
    $stmtCliente = $db->prepare($queryCliente);
    $stmtCliente->bindParam(':cliente_id', $clienteId, PDO::PARAM_INT);
    $stmtCliente->execute();
    $cliente = $stmtCliente->fetch();

    if (!$cliente) {
        Response::notFound("Cliente não encontrado");
    }

    // Buscar pedidos do cliente
    $queryPedidos = "SELECT p.*, pr.nome as produto_nome
                     FROM pedidos p
                     LEFT JOIN produtos pr ON p.produto_id = pr.id
                     WHERE p.usuario_id = :cliente_id
                     ORDER BY p.criado_em DESC";
    $stmtPedidos = $db->prepare($queryPedidos);
    $stmtPedidos->bindParam(':cliente_id', $clienteId, PDO::PARAM_INT);
    $stmtPedidos->execute();
    $pedidos = $stmtPedidos->fetchAll();

    // Buscar assinaturas do cliente
    $queryAssinaturas = "SELECT a.*, s.nome as servico_nome
                         FROM assinaturas a
                         LEFT JOIN servicos s ON a.servico_id = s.id
                         WHERE a.usuario_id = :cliente_id
                         ORDER BY a.criado_em DESC";
    $stmtAssinaturas = $db->prepare($queryAssinaturas);
    $stmtAssinaturas->bindParam(':cliente_id', $clienteId, PDO::PARAM_INT);
    $stmtAssinaturas->execute();
    $assinaturas = $stmtAssinaturas->fetchAll();

    // Calcular estatísticas
    $totalPedidos = count($pedidos);
    $totalAssinaturas = count($assinaturas);
    $totalGastoPedidos = array_reduce($pedidos, function($sum, $p) {
        return $sum + floatval($p['valor_total']);
    }, 0);
    $totalGastoAssinaturas = array_reduce($assinaturas, function($sum, $a) {
        return $sum + floatval($a['valor']);
    }, 0);
    $totalGasto = $totalGastoPedidos + $totalGastoAssinaturas;

    // Pedidos por status
    $pedidosPendentes = count(array_filter($pedidos, fn($p) => $p['status'] === 'pendente'));
    $pedidosConfirmados = count(array_filter($pedidos, fn($p) => $p['status'] === 'confirmado'));
    $pedidosEntregues = count(array_filter($pedidos, fn($p) => $p['status'] === 'entregue'));
    $pedidosCancelados = count(array_filter($pedidos, fn($p) => $p['status'] === 'cancelado'));

    // Assinaturas por status
    $assinaturasAtivas = count(array_filter($assinaturas, fn($a) => $a['status'] === 'ativa'));
    $assinaturasCanceladas = count(array_filter($assinaturas, fn($a) => $a['status'] === 'cancelada'));

    Response::success([
        'cliente' => $cliente,
        'estatisticas' => [
            'total_pedidos' => $totalPedidos,
            'total_assinaturas' => $totalAssinaturas,
            'total_gasto' => $totalGasto,
            'total_gasto_pedidos' => $totalGastoPedidos,
            'total_gasto_assinaturas' => $totalGastoAssinaturas,
            'pedidos_pendentes' => $pedidosPendentes,
            'pedidos_confirmados' => $pedidosConfirmados,
            'pedidos_entregues' => $pedidosEntregues,
            'pedidos_cancelados' => $pedidosCancelados,
            'assinaturas_ativas' => $assinaturasAtivas,
            'assinaturas_canceladas' => $assinaturasCanceladas
        ],
        'pedidos' => $pedidos,
        'assinaturas' => $assinaturas
    ]);

} catch(PDOException $e) {
    Response::error("Erro ao buscar histórico: " . $e->getMessage(), 500);
}
?>
