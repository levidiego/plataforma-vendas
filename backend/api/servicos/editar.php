<?php
/**
 * API - Editar Serviço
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
    // Obter dados do corpo da requisição
    $data = json_decode(file_get_contents("php://input"), true);

    // Validar campos obrigatórios
    $errors = [];

    if (empty($data['id'])) {
        $errors['id'] = 'ID do serviço é obrigatório';
    }

    if (empty($data['nome'])) {
        $errors['nome'] = 'Nome é obrigatório';
    }

    if (!isset($data['valor']) || $data['valor'] < 0) {
        $errors['valor'] = 'Valor é obrigatório e deve ser maior ou igual a 0';
    }

    if (isset($data['tipo_cobranca']) && !in_array($data['tipo_cobranca'], ['unico', 'mensal'])) {
        $errors['tipo_cobranca'] = 'Tipo de cobrança deve ser "unico" ou "mensal"';
    }

    if (!empty($errors)) {
        Response::validationError($errors);
    }

    $id = intval($data['id']);

    // Verificar se serviço existe
    $queryCheck = "SELECT id FROM servicos WHERE id = :id";
    $stmtCheck = $db->prepare($queryCheck);
    $stmtCheck->bindParam(':id', $id, PDO::PARAM_INT);
    $stmtCheck->execute();

    if ($stmtCheck->rowCount() === 0) {
        Response::notFound('Serviço não encontrado');
    }

    // Preparar dados
    $nome = trim($data['nome']);
    $descricao = isset($data['descricao']) ? trim($data['descricao']) : null;
    $valor = floatval($data['valor']);
    $tipo_cobranca = isset($data['tipo_cobranca']) ? $data['tipo_cobranca'] : 'unico';
    $imagem = isset($data['imagem']) ? trim($data['imagem']) : null;
    $destaque = isset($data['destaque']) ? filter_var($data['destaque'], FILTER_VALIDATE_BOOLEAN) : false;
    $banner = isset($data['banner']) ? filter_var($data['banner'], FILTER_VALIDATE_BOOLEAN) : false;
    $ativo = isset($data['ativo']) ? filter_var($data['ativo'], FILTER_VALIDATE_BOOLEAN) : true;

    // Atualizar serviço
    $query = "UPDATE servicos
              SET nome = :nome,
                  descricao = :descricao,
                  valor = :valor,
                  tipo_cobranca = :tipo_cobranca,
                  imagem = :imagem,
                  destaque = :destaque,
                  banner = :banner,
                  ativo = :ativo,
                  atualizado_em = CURRENT_TIMESTAMP
              WHERE id = :id";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':descricao', $descricao);
    $stmt->bindParam(':valor', $valor);
    $stmt->bindParam(':tipo_cobranca', $tipo_cobranca);
    $stmt->bindParam(':imagem', $imagem);
    $stmt->bindParam(':destaque', $destaque, PDO::PARAM_BOOL);
    $stmt->bindParam(':banner', $banner, PDO::PARAM_BOOL);
    $stmt->bindParam(':ativo', $ativo, PDO::PARAM_BOOL);

    if ($stmt->execute()) {
        // Buscar serviço atualizado
        $queryServico = "SELECT id, nome, descricao, valor, tipo_cobranca, imagem, destaque, banner, ativo, criado_em, atualizado_em
                         FROM servicos WHERE id = :id";
        $stmtServico = $db->prepare($queryServico);
        $stmtServico->bindParam(':id', $id, PDO::PARAM_INT);
        $stmtServico->execute();

        $servico = $stmtServico->fetch(PDO::FETCH_ASSOC);

        Response::success([
            'message' => 'Serviço atualizado com sucesso',
            'servico' => $servico
        ]);
    } else {
        Response::error('Erro ao atualizar serviço', 500);
    }

} catch(PDOException $e) {
    Response::error('Erro ao atualizar serviço: ' . $e->getMessage(), 500);
}
?>
