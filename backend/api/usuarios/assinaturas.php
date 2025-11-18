<?php
/**
 * API - Listar Assinaturas/Serviços do Usuário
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
$method = $_SERVER['REQUEST_METHOD'];

try {
    // GET - Listar assinaturas do usuário
    if ($method === 'GET') {
        $query = "SELECT a.*, s.nome as servico_nome
                  FROM assinaturas a
                  JOIN servicos s ON a.servico_id = s.id
                  WHERE a.usuario_id = :usuario_id
                  ORDER BY a.criado_em DESC";

        $stmt = $db->prepare($query);
        $stmt->bindParam(':usuario_id', $usuarioId, PDO::PARAM_INT);
        $stmt->execute();

        $assinaturas = $stmt->fetchAll();

        Response::success(['assinaturas' => $assinaturas]);
    }

    // PUT - Atualizar assinatura (cancelar, suspender, etc)
    elseif ($method === 'PUT') {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['id'])) {
            Response::badRequest("ID da assinatura é obrigatório");
        }

        $assinaturaId = intval($data['id']);

        // Verificar se a assinatura pertence ao usuário
        $queryCheck = "SELECT id, status FROM assinaturas WHERE id = :id AND usuario_id = :usuario_id";
        $stmtCheck = $db->prepare($queryCheck);
        $stmtCheck->bindParam(':id', $assinaturaId, PDO::PARAM_INT);
        $stmtCheck->bindParam(':usuario_id', $usuarioId, PDO::PARAM_INT);
        $stmtCheck->execute();

        if ($stmtCheck->rowCount() === 0) {
            Response::notFound("Assinatura não encontrada");
        }

        $assinatura = $stmtCheck->fetch();

        // Validar status
        $statusValidos = ['ativa', 'suspensa', 'cancelada', 'pendente'];
        if (isset($data['status']) && !in_array($data['status'], $statusValidos)) {
            Response::badRequest("Status inválido");
        }

        // Atualizar status
        $novoStatus = isset($data['status']) ? $data['status'] : $assinatura['status'];

        $queryUpdate = "UPDATE assinaturas SET status = :status, atualizado_em = NOW() WHERE id = :id";
        $stmtUpdate = $db->prepare($queryUpdate);
        $stmtUpdate->bindParam(':status', $novoStatus);
        $stmtUpdate->bindParam(':id', $assinaturaId, PDO::PARAM_INT);

        if ($stmtUpdate->execute()) {
            Response::success(['message' => 'Assinatura atualizada com sucesso']);
        } else {
            Response::error('Erro ao atualizar assinatura', 500);
        }
    }

    // POST - Criar nova assinatura
    elseif ($method === 'POST') {
        $data = json_decode(file_get_contents("php://input"), true);

        // Validar campos obrigatórios
        if (!isset($data['servico_id']) || !isset($data['valor'])) {
            Response::badRequest("Serviço ID e valor são obrigatórios");
        }

        $servicoId = intval($data['servico_id']);
        $valor = floatval($data['valor']);
        $status = isset($data['status']) ? $data['status'] : 'ativa';
        $metodoPagamento = isset($data['metodo_pagamento']) ? $data['metodo_pagamento'] : null;

        // Verificar se serviço existe e está ativo
        $queryServico = "SELECT id, nome, valor, tipo_cobranca FROM servicos WHERE id = :servico_id AND ativo = 1";
        $stmtServico = $db->prepare($queryServico);
        $stmtServico->bindParam(':servico_id', $servicoId, PDO::PARAM_INT);
        $stmtServico->execute();
        $servico = $stmtServico->fetch();

        if (!$servico) {
            Response::notFound("Serviço não encontrado ou inativo");
        }

        // Verificar se já existe assinatura ativa deste serviço para o usuário
        $queryCheck = "SELECT id FROM assinaturas
                       WHERE usuario_id = :usuario_id
                       AND servico_id = :servico_id
                       AND status = 'ativa'";
        $stmtCheck = $db->prepare($queryCheck);
        $stmtCheck->bindParam(':usuario_id', $usuarioId, PDO::PARAM_INT);
        $stmtCheck->bindParam(':servico_id', $servicoId, PDO::PARAM_INT);
        $stmtCheck->execute();

        if ($stmtCheck->fetch()) {
            Response::error("Você já possui uma assinatura ativa deste serviço", 400);
        }

        // Calcular data de renovação (30 dias)
        $dataInicio = date('Y-m-d H:i:s');
        $dataRenovacao = date('Y-m-d H:i:s', strtotime('+30 days'));

        // Criar assinatura - metodo_pagamento é opcional (pode ser definido depois)
        if ($metodoPagamento !== null) {
            $query = "INSERT INTO assinaturas
                      (usuario_id, servico_id, valor, status, data_inicio, data_renovacao, metodo_pagamento)
                      VALUES
                      (:usuario_id, :servico_id, :valor, :status, :data_inicio, :data_renovacao, :metodo_pagamento)";
        } else {
            $query = "INSERT INTO assinaturas
                      (usuario_id, servico_id, valor, status, data_inicio, data_renovacao)
                      VALUES
                      (:usuario_id, :servico_id, :valor, :status, :data_inicio, :data_renovacao)";
        }

        $stmt = $db->prepare($query);
        $stmt->bindParam(':usuario_id', $usuarioId, PDO::PARAM_INT);
        $stmt->bindParam(':servico_id', $servicoId, PDO::PARAM_INT);
        $stmt->bindParam(':valor', $valor);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':data_inicio', $dataInicio);
        $stmt->bindParam(':data_renovacao', $dataRenovacao);

        if ($metodoPagamento !== null) {
            $stmt->bindParam(':metodo_pagamento', $metodoPagamento);
        }

        if ($stmt->execute()) {
            $assinaturaId = $db->lastInsertId();

            // Buscar assinatura criada
            $queryAssinatura = "SELECT a.*, s.nome as servico_nome
                                FROM assinaturas a
                                JOIN servicos s ON a.servico_id = s.id
                                WHERE a.id = :id";
            $stmtAssinatura = $db->prepare($queryAssinatura);
            $stmtAssinatura->bindParam(':id', $assinaturaId, PDO::PARAM_INT);
            $stmtAssinatura->execute();

            $assinatura = $stmtAssinatura->fetch(PDO::FETCH_ASSOC);

            Response::success([
                'message' => 'Assinatura criada com sucesso',
                'assinatura_id' => $assinaturaId,
                'assinatura' => $assinatura
            ], 201);
        } else {
            Response::error('Erro ao criar assinatura', 500);
        }
    }

    else {
        Response::error("Método não permitido", 405);
    }

} catch(PDOException $e) {
    Response::error("Erro ao processar assinatura: " . $e->getMessage(), 500);
}
?>
