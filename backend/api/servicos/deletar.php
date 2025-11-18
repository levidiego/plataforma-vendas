<?php
/**
 * API - Deletar Serviço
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
    // Obter ID do serviço (via DELETE body ou query string)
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
        Response::validationError(['id' => 'ID do serviço é obrigatório']);
    }

    // Verificar se serviço existe
    $queryCheck = "SELECT id, nome FROM servicos WHERE id = :id";
    $stmtCheck = $db->prepare($queryCheck);
    $stmtCheck->bindParam(':id', $id, PDO::PARAM_INT);
    $stmtCheck->execute();

    if ($stmtCheck->rowCount() === 0) {
        Response::notFound('Serviço não encontrado');
    }

    $servico = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    // Verificar se serviço está em assinaturas
    $queryAssinaturas = "SELECT COUNT(*) as total FROM assinaturas WHERE servico_id = :id";
    $stmtAssinaturas = $db->prepare($queryAssinaturas);
    $stmtAssinaturas->bindParam(':id', $id, PDO::PARAM_INT);
    $stmtAssinaturas->execute();
    $assinaturasCount = $stmtAssinaturas->fetch(PDO::FETCH_ASSOC)['total'];

    if ($assinaturasCount > 0) {
        // Se tem assinaturas, apenas desativar em vez de deletar
        $queryDesativar = "UPDATE servicos SET ativo = 0 WHERE id = :id";
        $stmtDesativar = $db->prepare($queryDesativar);
        $stmtDesativar->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmtDesativar->execute()) {
            Response::success([
                'message' => "Serviço '{$servico['nome']}' desativado com sucesso (possui {$assinaturasCount} assinatura(s) vinculada(s))",
                'servico_id' => $id,
                'desativado' => true
            ]);
        } else {
            Response::error('Erro ao desativar serviço', 500);
        }
    } else {
        // Se não tem assinaturas, pode deletar permanentemente
        $queryDelete = "DELETE FROM servicos WHERE id = :id";
        $stmtDelete = $db->prepare($queryDelete);
        $stmtDelete->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmtDelete->execute()) {
            Response::success([
                'message' => "Serviço '{$servico['nome']}' deletado com sucesso",
                'servico_id' => $id,
                'deletado' => true
            ]);
        } else {
            Response::error('Erro ao deletar serviço', 500);
        }
    }

} catch(PDOException $e) {
    Response::error('Erro ao deletar serviço: ' . $e->getMessage(), 500);
}
?>
