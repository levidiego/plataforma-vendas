<?php
/**
 * API - Upload de Arquivo para Produto Virtual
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
    // Verificar se arquivo foi enviado
    if (!isset($_FILES['arquivo']) || $_FILES['arquivo']['error'] !== UPLOAD_ERR_OK) {
        Response::error('Nenhum arquivo foi enviado ou ocorreu um erro no upload', 400);
    }

    $arquivo = $_FILES['arquivo'];
    $produtoId = isset($_POST['produto_id']) ? intval($_POST['produto_id']) : null;

    if (!$produtoId) {
        Response::error('ID do produto é obrigatório', 400);
    }

    // Verificar se o produto existe
    $queryCheck = "SELECT id, `virtual` FROM produtos WHERE id = :id";
    $stmtCheck = $db->prepare($queryCheck);
    $stmtCheck->bindParam(':id', $produtoId, PDO::PARAM_INT);
    $stmtCheck->execute();

    if ($stmtCheck->rowCount() === 0) {
        Response::notFound('Produto não encontrado');
    }

    $produto = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if (!$produto['virtual']) {
        Response::error('Este produto não é virtual. Apenas produtos virtuais podem ter arquivos anexados.', 400);
    }

    // Validar tamanho do arquivo (máximo 100MB)
    $maxFileSize = 100 * 1024 * 1024; // 100MB em bytes
    if ($arquivo['size'] > $maxFileSize) {
        Response::error('Arquivo muito grande. Tamanho máximo: 100MB', 400);
    }

    // Validar tipo de arquivo (aceitar qualquer tipo, mas registrar extensão)
    $nomeOriginal = $arquivo['name'];
    $extensao = pathinfo($nomeOriginal, PATHINFO_EXTENSION);
    $tamanho = $arquivo['size'];

    // Gerar nome único para o arquivo
    $nomeArquivo = uniqid('produto_' . $produtoId . '_', true) . '.' . $extensao;

    // Diretório de upload
    $uploadDir = dirname(__DIR__, 2) . '/uploads/arquivos/';

    // Criar diretório se não existir
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $caminhoCompleto = $uploadDir . $nomeArquivo;

    // Mover arquivo para o diretório final
    if (!move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
        Response::error('Erro ao salvar arquivo no servidor', 500);
    }

    // Atualizar produto com informações do arquivo
    $queryUpdate = "UPDATE produtos
                    SET arquivo = :arquivo,
                        arquivo_tamanho = :tamanho,
                        arquivo_nome_original = :nome_original,
                        atualizado_em = CURRENT_TIMESTAMP
                    WHERE id = :id";

    $stmtUpdate = $db->prepare($queryUpdate);
    $stmtUpdate->bindParam(':arquivo', $nomeArquivo);
    $stmtUpdate->bindParam(':tamanho', $tamanho, PDO::PARAM_INT);
    $stmtUpdate->bindParam(':nome_original', $nomeOriginal);
    $stmtUpdate->bindParam(':id', $produtoId, PDO::PARAM_INT);

    if ($stmtUpdate->execute()) {
        Response::success([
            'message' => 'Arquivo enviado com sucesso',
            'arquivo' => $nomeArquivo,
            'tamanho' => $tamanho,
            'nome_original' => $nomeOriginal
        ]);
    } else {
        // Se falhou ao atualizar DB, deletar arquivo
        unlink($caminhoCompleto);
        Response::error('Erro ao salvar informações do arquivo', 500);
    }

} catch(Exception $e) {
    Response::error('Erro ao fazer upload: ' . $e->getMessage(), 500);
}
?>
