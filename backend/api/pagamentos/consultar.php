<?php
/**
 * API - Consultar Status de Pagamento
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

try {
    // Receber pedido_id ou assinatura_id via GET
    $pedido_id = $_GET['pedido_id'] ?? null;
    $assinatura_id = $_GET['assinatura_id'] ?? null;

    if (!$pedido_id && !$assinatura_id) {
        Response::error('pedido_id ou assinatura_id é obrigatório', 400);
    }

    $usuario_id = $payload['id'];

    // Buscar pagamento
    if ($pedido_id) {
        $query = "SELECT pag.*, ped.usuario_id, ped.status as item_status, ped.valor_total
                  FROM pagamentos pag
                  JOIN pedidos ped ON pag.pedido_id = ped.id
                  WHERE pag.pedido_id = :id
                  ORDER BY pag.criado_em DESC
                  LIMIT 1";

        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $pedido_id, PDO::PARAM_INT);
        $tipo = 'pedido';
    } else {
        $query = "SELECT pag.*, ass.usuario_id, ass.status as item_status, ass.valor
                  FROM pagamentos pag
                  JOIN assinaturas ass ON pag.assinatura_id = ass.id
                  WHERE pag.assinatura_id = :id
                  ORDER BY pag.criado_em DESC
                  LIMIT 1";

        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $assinatura_id, PDO::PARAM_INT);
        $tipo = 'assinatura';
    }

    $stmt->execute();
    $pagamento = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pagamento) {
        Response::error('Pagamento não encontrado', 404);
    }

    // Verificar se pertence ao usuário (ou se é admin)
    if ($pagamento['usuario_id'] != $usuario_id && $payload['tipo'] !== 'admin') {
        Response::unauthorized('Acesso negado');
    }

    // Preparar resposta
    $response = [
        'metodo' => $pagamento['metodo'],
        'valor' => floatval($pagamento['valor']),
        'status' => $pagamento['status'],
        'status_display' => getStatusDisplay($pagamento['status']),
        'criado_em' => $pagamento['criado_em'],
        'item_status' => $pagamento['item_status']
    ];

    if ($tipo === 'pedido') {
        $response['pedido_id'] = intval($pedido_id);
    } else {
        $response['assinatura_id'] = intval($assinatura_id);
    }

    // Adicionar informações específicas do método
    if ($pagamento['metodo'] === 'pix') {
        $response['qr_code'] = $pagamento['qr_code'];
        $response['qr_code_base64'] = $pagamento['qr_code_base64'];
    } elseif (in_array($pagamento['metodo'], ['credito', 'debito'])) {
        $response['parcelas'] = intval($pagamento['parcelas'] ?? 1);
    }

    // Adicionar detalhes adicionais
    if (!empty($detalhes)) {
        $response['detalhes'] = $detalhes;
    }

    Response::success($response);

} catch (Exception $e) {
    Response::error('Erro ao consultar pagamento: ' . $e->getMessage(), 500);
}

/**
 * Obter texto de exibição do status
 */
function getStatusDisplay($status) {
    return match($status) {
        'pending' => 'Aguardando Pagamento',
        'approved' => 'Aprovado',
        'authorized' => 'Autorizado',
        'in_process' => 'Em Processamento',
        'in_mediation' => 'Em Mediação',
        'rejected' => 'Rejeitado',
        'cancelled' => 'Cancelado',
        'refunded' => 'Reembolsado',
        'charged_back' => 'Estornado',
        default => 'Desconhecido'
    };
}
?>
