<?php
/**
 * Webhook - Mercado Pago
 * Recebe notificações de mudança de status de pagamentos
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../config/mercadopago.php';
require_once '../../config/email.php';

// Log de webhook (útil para debug)
$logFile = __DIR__ . '/../../logs/webhook.log';
$logData = [
    'timestamp' => date('Y-m-d H:i:s'),
    'method' => $_SERVER['REQUEST_METHOD'],
    'get' => $_GET,
    'post' => file_get_contents('php://input'),
    'headers' => getallheaders()
];

// Criar diretório de logs se não existir
if (!file_exists(dirname($logFile))) {
    mkdir(dirname($logFile), 0755, true);
}

file_put_contents($logFile, json_encode($logData, JSON_PRETTY_PRINT) . "\n\n", FILE_APPEND);

try {
    $database = new Database();
    $db = $database->getConnection();

    // Validar assinatura do webhook (segurança)
    if (defined('MP_WEBHOOK_SECRET') && MP_WEBHOOK_SECRET !== '') {
        $headers = getallheaders();
        $xSignature = $headers['x-signature'] ?? $headers['X-Signature'] ?? null;
        $xRequestId = $headers['x-request-id'] ?? $headers['X-Request-Id'] ?? null;

        if ($xSignature && $xRequestId) {
            // Extrair timestamp e hash da assinatura
            // Formato: ts=1234567890,v1=abc123...
            $parts = [];
            foreach (explode(',', $xSignature) as $part) {
                list($key, $value) = explode('=', $part, 2);
                $parts[$key] = $value;
            }

            $ts = $parts['ts'] ?? null;
            $hash = $parts['v1'] ?? null;

            if ($ts && $hash) {
                // Reconstruir a string que foi assinada
                $dataId = $_GET['data.id'] ?? $_GET['id'] ?? '';
                $manifest = "id:$dataId;request-id:$xRequestId;ts:$ts;";

                // Calcular hash esperado
                $expectedHash = hash_hmac('sha256', $manifest, MP_WEBHOOK_SECRET);

                // Validar
                if (!hash_equals($expectedHash, $hash)) {
                    file_put_contents($logFile, "✗ Assinatura inválida. Possível ataque!\n\n", FILE_APPEND);
                    http_response_code(401);
                    echo json_encode(['status' => 'invalid_signature']);
                    exit;
                }

                file_put_contents($logFile, "✓ Assinatura válida\n\n", FILE_APPEND);
            }
        }
    }

    // Mercado Pago envia notificação via GET
    if ($_SERVER['REQUEST_METHOD'] === 'GET' || $_SERVER['REQUEST_METHOD'] === 'POST') {

        // Extrair dados da notificação
        $type = $_GET['type'] ?? $_POST['type'] ?? null;
        $data_id = $_GET['data.id'] ?? $_POST['data']['id'] ?? $_GET['id'] ?? null;

        // Ignorar se não for notificação de pagamento
        if ($type !== 'payment' || !$data_id) {
            http_response_code(200);
            echo json_encode(['status' => 'ignored']);
            exit;
        }

        // Buscar informações do pagamento no Mercado Pago
        $paymentInfo = MercadoPagoAPI::getPayment($data_id);

        if (!$paymentInfo || !isset($paymentInfo['id'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Payment not found']);
            exit;
        }

        $payment_id = $paymentInfo['id'];
        $status = $paymentInfo['status'];
        $status_detail = $paymentInfo['status_detail'] ?? '';

        // Buscar pagamento no banco
        $query = "SELECT id, pedido_id, assinatura_id, status as current_status
                  FROM pagamentos
                  WHERE transacao_id = :mp_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':mp_id', $payment_id);
        $stmt->execute();

        $pagamento = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$pagamento) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Payment not found in database']);
            exit;
        }

        // Determinar tipo (pedido ou assinatura)
        $tipo = $pagamento['pedido_id'] ? 'pedido' : 'assinatura';
        $item_id = $pagamento['pedido_id'] ?: $pagamento['assinatura_id'];

        // Verificar se status mudou
        if ($pagamento['current_status'] === $status) {
            http_response_code(200);
            echo json_encode(['status' => 'unchanged', 'tipo' => $tipo]);
            exit;
        }

        // Atualizar status do pagamento
        $updatePagamento = "UPDATE pagamentos
                            SET status = :status
                            WHERE id = :id";
        $stmtUpdate = $db->prepare($updatePagamento);
        $stmtUpdate->bindParam(':status', $status);
        $stmtUpdate->bindParam(':id', $pagamento['id'], PDO::PARAM_INT);
        $stmtUpdate->execute();

        // Atualizar status do pedido/assinatura baseado no status do pagamento
        $item_status = match($status) {
            'approved' => 'pago',
            'pending' => 'aguardando_pagamento',
            'in_process' => 'em_processamento',
            'rejected', 'cancelled' => 'cancelado',
            'refunded', 'charged_back' => 'reembolsado',
            default => 'aguardando_pagamento'
        };

        if ($tipo === 'pedido') {
            $updateItem = "UPDATE pedidos
                           SET status = :status,
                               atualizado_em = CURRENT_TIMESTAMP
                           WHERE id = :item_id";
        } else {
            // Para assinaturas, "pago" vira "ativa"
            $assinatura_status = $item_status === 'pago' ? 'ativa' : $item_status;
            $updateItem = "UPDATE assinaturas
                           SET status = :status,
                               atualizado_em = CURRENT_TIMESTAMP
                           WHERE id = :item_id";
            $item_status = $assinatura_status;
        }

        $stmtItem = $db->prepare($updateItem);
        $stmtItem->bindParam(':status', $item_status);
        $stmtItem->bindParam(':item_id', $item_id, PDO::PARAM_INT);
        $stmtItem->execute();

        // Enviar email para o cliente se pagamento foi aprovado
        if ($status === 'approved') {
            try {
                if ($tipo === 'pedido') {
                    // Buscar dados do pedido e usuário
                    $queryItem = "SELECT p.*, u.nome, u.email
                                  FROM pedidos p
                                  JOIN usuarios u ON p.usuario_id = u.id
                                  WHERE p.id = :item_id";
                    $stmtItemData = $db->prepare($queryItem);
                    $stmtItemData->bindParam(':item_id', $item_id, PDO::PARAM_INT);
                    $stmtItemData->execute();
                    $itemData = $stmtItemData->fetch(PDO::FETCH_ASSOC);

                    if ($itemData) {
                        $urlItem = BASE_URL . "/app/pedidos.html?pedido=" . $item_id;

                        // Enviar email de pagamento confirmado
                        Email::sendTemplate(
                            $itemData['email'],
                            'Pagamento Confirmado - Pedido #' . $item_id,
                            'pagamento-confirmado',
                            array(
                                'nome' => $itemData['nome'],
                                'pedido_id' => $item_id,
                                'valor_pago' => $itemData['valor_total'],
                                'metodo_pagamento' => $itemData['metodo_pagamento'],
                                'data_pagamento' => date('Y-m-d H:i:s'),
                                'transacao_id' => $payment_id,
                                'url_pedido' => $urlItem,
                                'platform_name' => EMAIL_FROM_NAME ?? 'Plataforma de Venda'
                            )
                        );
                    }
                } else {
                    // Buscar dados da assinatura e usuário
                    $queryItem = "SELECT a.*, s.nome as servico_nome, u.nome, u.email
                                  FROM assinaturas a
                                  JOIN servicos s ON a.servico_id = s.id
                                  JOIN usuarios u ON a.usuario_id = u.id
                                  WHERE a.id = :item_id";
                    $stmtItemData = $db->prepare($queryItem);
                    $stmtItemData->bindParam(':item_id', $item_id, PDO::PARAM_INT);
                    $stmtItemData->execute();
                    $itemData = $stmtItemData->fetch(PDO::FETCH_ASSOC);

                    if ($itemData) {
                        $urlItem = BASE_URL . "/app/assinaturas.html";

                        // Enviar email de assinatura confirmada
                        Email::sendTemplate(
                            $itemData['email'],
                            'Assinatura Confirmada - ' . $itemData['servico_nome'],
                            'assinatura-confirmada',
                            array(
                                'nome' => $itemData['nome'],
                                'servico_nome' => $itemData['servico_nome'],
                                'assinatura_id' => $item_id,
                                'valor' => $itemData['valor'],
                                'metodo_pagamento' => $itemData['metodo_pagamento'],
                                'data_pagamento' => date('Y-m-d H:i:s'),
                                'transacao_id' => $payment_id,
                                'url_assinaturas' => $urlItem,
                                'platform_name' => EMAIL_FROM_NAME ?? 'Plataforma de Venda'
                            )
                        );
                    }
                }
            } catch (Exception $e) {
                error_log("Erro ao enviar email de pagamento confirmado: " . $e->getMessage());
            }
        }

        // Log de sucesso
        $logMessage = "✓ Webhook processado: Payment #{$payment_id}, Status: {$status}, ";
        $logMessage .= $tipo === 'pedido' ? "Pedido: #{$item_id}" : "Assinatura: #{$item_id}";
        file_put_contents($logFile, $logMessage . "\n\n", FILE_APPEND);

        $responseData = [
            'status' => 'success',
            'payment_id' => $payment_id,
            'new_status' => $status,
            'tipo' => $tipo
        ];

        if ($tipo === 'pedido') {
            $responseData['pedido_id'] = $item_id;
        } else {
            $responseData['assinatura_id'] = $item_id;
        }

        http_response_code(200);
        echo json_encode($responseData);

    } else {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    }

} catch (Exception $e) {
    file_put_contents($logFile, "✗ Erro no webhook: " . $e->getMessage() . "\n\n", FILE_APPEND);

    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>
