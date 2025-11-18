<?php
/**
 * API - Processar Pagamento PIX
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../config/mercadopago.php';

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
    // Receber dados
    $data = json_decode(file_get_contents("php://input"), true);

    // Validar campos obrigatórios - aceita pedido_id OU assinatura_id
    if ((!isset($data['pedido_id']) && !isset($data['assinatura_id'])) || !isset($data['valor'])) {
        Response::error('Dados incompletos. Informe pedido_id ou assinatura_id e valor', 400);
    }

    $pedido_id = isset($data['pedido_id']) ? intval($data['pedido_id']) : null;
    $assinatura_id = isset($data['assinatura_id']) ? intval($data['assinatura_id']) : null;
    $valor = floatval($data['valor']);
    $usuario_id = $payload['id'];

    // Determinar tipo e buscar dados
    $tipo = null;
    $item = null;
    $nome_usuario = '';
    $email_usuario = '';

    if ($pedido_id) {
        // Verificar se o pedido existe e pertence ao usuário
        $query = "SELECT p.*, u.nome, u.email
                  FROM pedidos p
                  JOIN usuarios u ON p.usuario_id = u.id
                  WHERE p.id = :pedido_id AND p.usuario_id = :usuario_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':pedido_id', $pedido_id, PDO::PARAM_INT);
        $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $stmt->execute();

        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$item) {
            Response::error('Pedido não encontrado', 404);
        }

        $tipo = 'pedido';
        $nome_usuario = $item['nome'];
        $email_usuario = $item['email'];

        // Verificar se já não existe pagamento para este pedido
        $queryPag = "SELECT id FROM pagamentos WHERE pedido_id = :pedido_id AND status NOT IN ('cancelled', 'rejected')";
        $stmtPag = $db->prepare($queryPag);
        $stmtPag->bindParam(':pedido_id', $pedido_id, PDO::PARAM_INT);
        $stmtPag->execute();

        if ($stmtPag->rowCount() > 0) {
            Response::error('Pedido já possui pagamento ativo', 400);
        }

    } else if ($assinatura_id) {
        // Verificar se a assinatura existe e pertence ao usuário
        $query = "SELECT a.*, s.nome as servico_nome, u.nome, u.email
                  FROM assinaturas a
                  JOIN servicos s ON a.servico_id = s.id
                  JOIN usuarios u ON a.usuario_id = u.id
                  WHERE a.id = :assinatura_id AND a.usuario_id = :usuario_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':assinatura_id', $assinatura_id, PDO::PARAM_INT);
        $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $stmt->execute();

        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$item) {
            Response::error('Assinatura não encontrada', 404);
        }

        $tipo = 'assinatura';
        $nome_usuario = $item['nome'];
        $email_usuario = $item['email'];

        // Verificar se já não existe pagamento para esta assinatura
        $queryPag = "SELECT id FROM pagamentos WHERE assinatura_id = :assinatura_id AND status NOT IN ('cancelled', 'rejected')";
        $stmtPag = $db->prepare($queryPag);
        $stmtPag->bindParam(':assinatura_id', $assinatura_id, PDO::PARAM_INT);
        $stmtPag->execute();

        if ($stmtPag->rowCount() > 0) {
            Response::error('Assinatura já possui pagamento ativo', 400);
        }
    }

    // Criar pagamento PIX no Mercado Pago
    $reference = $tipo === 'pedido' ? 'pedido_' . $pedido_id : 'assinatura_' . $assinatura_id;
    $description = $tipo === 'pedido'
        ? 'Pedido #' . $pedido_id . ' - Plataforma de Venda'
        : 'Assinatura #' . $assinatura_id . ' - ' . $item['servico_nome'];

    $mpData = [
        'amount' => $valor,
        'description' => $description,
        'payer_email' => $email_usuario,
        'payer_name' => $nome_usuario,
        'external_reference' => $reference,
    ];

    $mpResponse = MercadoPagoAPI::createPixPayment($mpData);

    // Verificar resposta
    if (!isset($mpResponse['id'])) {
        Response::error('Erro ao criar pagamento PIX', 500);
    }

    // Extrair informações do PIX
    $payment_id = $mpResponse['id'];
    $qr_code = $mpResponse['point_of_interaction']['transaction_data']['qr_code'] ?? null;
    $qr_code_base64 = $mpResponse['point_of_interaction']['transaction_data']['qr_code_base64'] ?? null;
    $ticket_url = $mpResponse['point_of_interaction']['transaction_data']['ticket_url'] ?? null;
    $status = $mpResponse['status'];
    $status_detail = $mpResponse['status_detail'] ?? '';

    // Salvar pagamento no banco
    if ($tipo === 'pedido') {
        $insertPagamento = "INSERT INTO pagamentos
            (usuario_id, pedido_id, metodo, valor, status, transacao_id, qr_code, qr_code_base64)
            VALUES
            (:usuario_id, :pedido_id, 'pix', :valor, :status, :mp_id, :qr_code, :qr_code_base64)";

        $stmtInsert = $db->prepare($insertPagamento);
        $stmtInsert->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $stmtInsert->bindParam(':pedido_id', $pedido_id, PDO::PARAM_INT);
    } else {
        $insertPagamento = "INSERT INTO pagamentos
            (usuario_id, assinatura_id, metodo, valor, status, transacao_id, qr_code, qr_code_base64)
            VALUES
            (:usuario_id, :assinatura_id, 'pix', :valor, :status, :mp_id, :qr_code, :qr_code_base64)";

        $stmtInsert = $db->prepare($insertPagamento);
        $stmtInsert->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $stmtInsert->bindParam(':assinatura_id', $assinatura_id, PDO::PARAM_INT);
    }

    $stmtInsert->bindParam(':valor', $valor);
    $stmtInsert->bindParam(':status', $status);
    $stmtInsert->bindParam(':mp_id', $payment_id);
    $stmtInsert->bindParam(':qr_code', $qr_code);
    $stmtInsert->bindParam(':qr_code_base64', $qr_code_base64);
    $stmtInsert->execute();

    // Atualizar status do pedido ou assinatura
    if ($tipo === 'pedido') {
        $updateQuery = "UPDATE pedidos SET status = 'aguardando_pagamento', metodo_pagamento = 'pix' WHERE id = :id";
        $stmtUpdate = $db->prepare($updateQuery);
        $stmtUpdate->bindParam(':id', $pedido_id, PDO::PARAM_INT);
    } else {
        $updateQuery = "UPDATE assinaturas SET status = 'aguardando_pagamento', metodo_pagamento = 'pix' WHERE id = :id";
        $stmtUpdate = $db->prepare($updateQuery);
        $stmtUpdate->bindParam(':id', $assinatura_id, PDO::PARAM_INT);
    }
    $stmtUpdate->execute();

    // Retornar resposta com QR Code
    $responseData = [
        'payment_id' => $payment_id,
        'qr_code' => $qr_code,
        'qr_code_base64' => $qr_code_base64,
        'ticket_url' => $ticket_url,
        'status' => $status,
        'expiration' => $mpResponse['date_of_expiration'] ?? null
    ];

    if ($tipo === 'pedido') {
        $responseData['pedido_id'] = $pedido_id;
    } else {
        $responseData['assinatura_id'] = $assinatura_id;
    }

    Response::success($responseData, 'PIX gerado com sucesso! Escaneie o QR Code para pagar.');

} catch (Exception $e) {
    Response::error('Erro ao processar PIX: ' . $e->getMessage(), 500);
}
?>
