<?php
/**
 * API - Editar Produto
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
        $errors['id'] = 'ID do produto é obrigatório';
    }

    if (empty($data['nome'])) {
        $errors['nome'] = 'Nome é obrigatório';
    }

    if (!isset($data['preco']) || $data['preco'] < 0) {
        $errors['preco'] = 'Preço é obrigatório e deve ser maior ou igual a 0';
    }

    if (!empty($errors)) {
        Response::validationError($errors);
    }

    $id = intval($data['id']);

    // Verificar se produto existe
    $queryCheck = "SELECT id FROM produtos WHERE id = :id";
    $stmtCheck = $db->prepare($queryCheck);
    $stmtCheck->bindParam(':id', $id, PDO::PARAM_INT);
    $stmtCheck->execute();

    if ($stmtCheck->rowCount() === 0) {
        Response::notFound('Produto não encontrado');
    }

    // Preparar dados
    $nome = trim($data['nome']);
    $descricao = isset($data['descricao']) ? trim($data['descricao']) : null;
    $preco = floatval($data['preco']);
    $imagem = isset($data['imagem']) ? trim($data['imagem']) : null;
    $destaque = isset($data['destaque']) ? filter_var($data['destaque'], FILTER_VALIDATE_BOOLEAN) : false;
    $banner = isset($data['banner']) ? filter_var($data['banner'], FILTER_VALIDATE_BOOLEAN) : false;
    $virtual = isset($data['virtual']) ? filter_var($data['virtual'], FILTER_VALIDATE_BOOLEAN) : false;
    $estoque = isset($data['estoque']) ? intval($data['estoque']) : 0;
    $ativo = isset($data['ativo']) ? filter_var($data['ativo'], FILTER_VALIDATE_BOOLEAN) : true;
    $arquivo = isset($data['arquivo']) ? trim($data['arquivo']) : null;
    $arquivo_tamanho = isset($data['arquivo_tamanho']) ? intval($data['arquivo_tamanho']) : null;
    $arquivo_nome_original = isset($data['arquivo_nome_original']) ? trim($data['arquivo_nome_original']) : null;

    // Se for produto virtual, estoque não é necessário
    if ($virtual) {
        $estoque = 0;
    }

    // Atualizar produto
    $query = "UPDATE produtos
              SET nome = :nome,
                  descricao = :descricao,
                  preco = :preco,
                  imagem = :imagem,
                  destaque = :destaque,
                  banner = :banner,
                  `virtual` = :virtual,
                  estoque = :estoque,
                  ativo = :ativo,
                  arquivo = :arquivo,
                  arquivo_tamanho = :arquivo_tamanho,
                  arquivo_nome_original = :arquivo_nome_original,
                  atualizado_em = CURRENT_TIMESTAMP
              WHERE id = :id";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':descricao', $descricao);
    $stmt->bindParam(':preco', $preco);
    $stmt->bindParam(':imagem', $imagem);
    $stmt->bindParam(':destaque', $destaque, PDO::PARAM_BOOL);
    $stmt->bindParam(':banner', $banner, PDO::PARAM_BOOL);
    $stmt->bindParam(':virtual', $virtual, PDO::PARAM_BOOL);
    $stmt->bindParam(':estoque', $estoque, PDO::PARAM_INT);
    $stmt->bindParam(':ativo', $ativo, PDO::PARAM_BOOL);
    $stmt->bindParam(':arquivo', $arquivo);
    $stmt->bindParam(':arquivo_tamanho', $arquivo_tamanho, PDO::PARAM_INT);
    $stmt->bindParam(':arquivo_nome_original', $arquivo_nome_original);

    if ($stmt->execute()) {
        // Buscar produto atualizado
        $queryProduto = "SELECT id, nome, descricao, preco, imagem, destaque, banner, `virtual`, estoque, ativo, arquivo, arquivo_tamanho, arquivo_nome_original, criado_em, atualizado_em
                         FROM produtos WHERE id = :id";
        $stmtProduto = $db->prepare($queryProduto);
        $stmtProduto->bindParam(':id', $id, PDO::PARAM_INT);
        $stmtProduto->execute();

        $produto = $stmtProduto->fetch(PDO::FETCH_ASSOC);

        Response::success([
            'message' => 'Produto atualizado com sucesso',
            'produto' => $produto
        ]);
    } else {
        Response::error('Erro ao atualizar produto', 500);
    }

} catch(PDOException $e) {
    Response::error('Erro ao atualizar produto: ' . $e->getMessage(), 500);
}
?>
