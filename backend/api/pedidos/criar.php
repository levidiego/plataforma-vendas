<?php
/**
 * API - Criar Novo Pedido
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

// Validação
$errors = [];

if (empty($data->produto_id)) {
    $errors['produto_id'] = "Produto é obrigatório";
}

if (empty($data->quantidade) || $data->quantidade < 1) {
    $errors['quantidade'] = "Quantidade inválida";
}

if (!empty($errors)) {
    Response::validationError($errors);
}

try {
    // Buscar produto
    $queryProduto = "SELECT id, preco, estoque, `virtual` FROM produtos WHERE id = :id AND ativo = 1 LIMIT 1";
    $stmtProduto = $db->prepare($queryProduto);
    $stmtProduto->bindParam(':id', $data->produto_id, PDO::PARAM_INT);
    $stmtProduto->execute();

    if ($stmtProduto->rowCount() === 0) {
        Response::error("Produto não encontrado ou indisponível", 404);
    }

    $produto = $stmtProduto->fetch();
    $isVirtual = $produto['virtual'] == 1;

    // Verificar estoque apenas para produtos físicos
    if (!$isVirtual && $produto['estoque'] < $data->quantidade) {
        Response::error("Estoque insuficiente", 400);
    }

    $valorTotal = $produto['preco'] * $data->quantidade;

    // Iniciar transação
    $db->beginTransaction();

    // Criar pedido - metodo_pagamento será definido na página de pagamento
    $queryPedido = "INSERT INTO pedidos (usuario_id, produto_id, quantidade, valor_total)
                    VALUES (?, ?, ?, ?)";

    $stmtPedido = $db->prepare($queryPedido);
    $stmtPedido->execute([
        $usuarioId,
        $data->produto_id,
        $data->quantidade,
        $valorTotal
    ]);

    $pedidoId = $db->lastInsertId();

    // Criar registro de pagamento - metodo é sempre null inicialmente
    // O método será definido na página de pagamento
    $queryPagamento = "INSERT INTO pagamentos (usuario_id, pedido_id, valor, status)
                       VALUES (?, ?, ?, 'pending')";

    $stmtPagamento = $db->prepare($queryPagamento);
    $stmtPagamento->execute([
        $usuarioId,
        $pedidoId,
        $valorTotal
    ]);

    // Atualizar estoque apenas para produtos físicos (usando WHERE para garantir concorrência)
    if (!$isVirtual) {
        $queryEstoque = "UPDATE produtos SET estoque = estoque - ?
                         WHERE id = ? AND estoque >= ?";
        $stmtEstoque = $db->prepare($queryEstoque);
        $stmtEstoque->execute([
            $data->quantidade,
            $data->produto_id,
            $data->quantidade
        ]);

        // Verificar se conseguiu decrementar (proteção contra concorrência)
        if ($stmtEstoque->rowCount() === 0) {
            throw new Exception("Estoque insuficiente no momento da compra");
        }
    }

    // Commit
    $db->commit();

    Response::success([
        'pedido_id' => $pedidoId,
        'valor_total' => $valorTotal,
        'status' => 'pendente'
    ], "Pedido criado com sucesso", 201);

} catch(Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    Response::error("Erro ao criar pedido: " . $e->getMessage(), 500);
}
?>
