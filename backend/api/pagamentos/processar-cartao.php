<?php
/**
 * API - Processar Pagamento com Cartão (Crédito/Débito)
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

    // Validar que tem pedido_id OU assinatura_id
    if (!isset($data['pedido_id']) && !isset($data['assinatura_id'])) {
        Response::error('Informe pedido_id ou assinatura_id', 400);
    }

    // Validar campos obrigatórios
    $required = ['valor', 'token', 'payment_method_id', 'installments', 'payer_cpf'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            Response::error("Campo obrigatório: {$field}", 400);
        }
    }

    $pedido_id = isset($data['pedido_id']) ? intval($data['pedido_id']) : null;
    $assinatura_id = isset($data['assinatura_id']) ? intval($data['assinatura_id']) : null;
    $valor = floatval($data['valor']);
    $usuario_id = $payload['id'];
    $card_token = $data['token'];
    $payment_method_id = $data['payment_method_id'];
    $installments = intval($data['installments']);
    $payer_cpf = preg_replace('/[^0-9]/', '', $data['payer_cpf']);

    // Validar CPF
    if (strlen($payer_cpf) !== 11) {
        Response::error('CPF inválido', 400);
    }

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

    // Criar pagamento com Cartão no Mercado Pago
    $reference = $tipo === 'pedido' ? 'pedido_' . $pedido_id : 'assinatura_' . $assinatura_id;
    $description = $tipo === 'pedido'
        ? 'Pedido #' . $pedido_id . ' - Plataforma de Venda'
        : 'Assinatura #' . $assinatura_id . ' - ' . $item['servico_nome'];

    $mpData = [
        'amount' => $valor,
        'description' => $description,
        'payment_method_id' => $payment_method_id,
        'token' => $card_token,
        'installments' => $installments,
        'payer_email' => $email_usuario,
        'payer_cpf' => $payer_cpf,
        'external_reference' => $reference,
    ];

    $mpResponse = MercadoPagoAPI::createCardPayment($mpData);

    // Verificar resposta
    if (!isset($mpResponse['id'])) {
        Response::error('Erro ao processar pagamento', 500);
    }

    // Extrair informações do pagamento
    $payment_id = $mpResponse['id'];
    $status = $mpResponse['status'];
    $status_detail = $mpResponse['status_detail'] ?? '';
    $payment_type = $mpResponse['payment_type_id'] ?? 'credit_card';

    // Determinar método (crédito ou débito)
    $metodo = ($payment_type === 'debit_card') ? 'debito' : 'credito';

    // Salvar pagamento no banco
    if ($tipo === 'pedido') {
        $insertPagamento = "INSERT INTO pagamentos
            (usuario_id, pedido_id, metodo, valor, status, transacao_id)
            VALUES
            (:usuario_id, :pedido_id, :metodo, :valor, :status, :mp_id)";

        $stmtInsert = $db->prepare($insertPagamento);
        $stmtInsert->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $stmtInsert->bindParam(':pedido_id', $pedido_id, PDO::PARAM_INT);
    } else {
        $insertPagamento = "INSERT INTO pagamentos
            (usuario_id, assinatura_id, metodo, valor, status, transacao_id)
            VALUES
            (:usuario_id, :assinatura_id, :metodo, :valor, :status, :mp_id)";

        $stmtInsert = $db->prepare($insertPagamento);
        $stmtInsert->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $stmtInsert->bindParam(':assinatura_id', $assinatura_id, PDO::PARAM_INT);
    }

    $stmtInsert->bindParam(':metodo', $metodo);
    $stmtInsert->bindParam(':valor', $valor);
    $stmtInsert->bindParam(':status', $status);
    $stmtInsert->bindParam(':mp_id', $payment_id);
    $stmtInsert->execute();

    // Atualizar status do pedido/assinatura baseado no status do pagamento
    $item_status = match($status) {
        'approved' => 'pago',
        'pending' => 'aguardando_pagamento',
        'in_process' => 'em_processamento',
        'rejected' => 'cancelado',
        default => 'aguardando_pagamento'
    };

    if ($tipo === 'pedido') {
        $updateQuery = "UPDATE pedidos SET status = :status, metodo_pagamento = :metodo WHERE id = :id";
        $stmtUpdate = $db->prepare($updateQuery);
        $stmtUpdate->bindParam(':status', $item_status);
        $stmtUpdate->bindParam(':metodo', $metodo);
        $stmtUpdate->bindParam(':id', $pedido_id, PDO::PARAM_INT);
    } else {
        // Para assinaturas, "pago" vira "ativa"
        $assinatura_status = $item_status === 'pago' ? 'ativa' : $item_status;
        $updateQuery = "UPDATE assinaturas SET status = :status, metodo_pagamento = :metodo WHERE id = :id";
        $stmtUpdate = $db->prepare($updateQuery);
        $stmtUpdate->bindParam(':status', $assinatura_status);
        $stmtUpdate->bindParam(':metodo', $metodo);
        $stmtUpdate->bindParam(':id', $assinatura_id, PDO::PARAM_INT);
    }
    $stmtUpdate->execute();

    // Mensagem baseada no status
    $message = match($status) {
        'approved' => 'Pagamento aprovado com sucesso!',
        'pending' => 'Pagamento pendente. Aguardando confirmação.',
        'in_process' => 'Pagamento em processamento.',
        'rejected' => 'Pagamento rejeitado. Tente novamente.',
        default => 'Pagamento processado.'
    };

    // Retornar resposta
    $responseData = [
        'payment_id' => $payment_id,
        'status' => $status,
        'status_detail' => $status_detail,
        'installments' => $installments,
        'approved' => $status === 'approved'
    ];

    if ($tipo === 'pedido') {
        $responseData['pedido_id'] = $pedido_id;
    } else {
        $responseData['assinatura_id'] = $assinatura_id;
    }

    Response::success($responseData, $message);

} catch (Exception $e) {
    Response::error('Erro ao processar pagamento: ' . $e->getMessage(), 500);
}
?>
