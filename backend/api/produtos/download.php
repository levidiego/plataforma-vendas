<?php
/**
 * API - Download Seguro de Produto Virtual
 * Permite que cliente baixe produto virtual que comprou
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
    $produtoId = $_GET['produto_id'] ?? null;

    if (!$produtoId) {
        Response::error('ID do produto é obrigatório', 400);
    }

    $usuarioId = $payload['id'];
    $isAdmin = $payload['tipo'] === 'admin';

    // Buscar informações do produto
    $queryProduto = "SELECT id, nome, `virtual`, arquivo, arquivo_nome_original, arquivo_tamanho
                     FROM produtos
                     WHERE id = :produto_id AND ativo = 1";
    $stmtProduto = $db->prepare($queryProduto);
    $stmtProduto->bindParam(':produto_id', $produtoId, PDO::PARAM_INT);
    $stmtProduto->execute();

    if ($stmtProduto->rowCount() === 0) {
        Response::notFound('Produto não encontrado');
    }

    $produto = $stmtProduto->fetch(PDO::FETCH_ASSOC);

    // Verificar se é produto virtual
    if (!$produto['virtual']) {
        Response::error('Este produto não é virtual', 400);
    }

    // Verificar se tem arquivo
    if (empty($produto['arquivo'])) {
        Response::error('Este produto não possui arquivo disponível para download', 404);
    }

    // Admin pode baixar qualquer arquivo
    if (!$isAdmin) {
        // Cliente precisa ter comprado o produto
        $queryPedido = "SELECT p.id
                        FROM pedidos p
                        JOIN pagamentos pag ON p.id = pag.pedido_id
                        WHERE p.usuario_id = :usuario_id
                        AND p.produto_id = :produto_id
                        AND pag.status IN ('approved', 'aprovado')
                        LIMIT 1";
        $stmtPedido = $db->prepare($queryPedido);
        $stmtPedido->bindParam(':usuario_id', $usuarioId, PDO::PARAM_INT);
        $stmtPedido->bindParam(':produto_id', $produtoId, PDO::PARAM_INT);
        $stmtPedido->execute();

        if ($stmtPedido->rowCount() === 0) {
            Response::unauthorized('Você não possui este produto. É necessário comprá-lo antes de fazer o download.');
        }
    }

    // Caminho do arquivo
    $uploadDir = dirname(__DIR__, 2) . '/uploads/arquivos/';
    $caminhoArquivo = $uploadDir . $produto['arquivo'];

    // Verificar se arquivo existe
    if (!file_exists($caminhoArquivo)) {
        Response::error('Arquivo não encontrado no servidor', 404);
    }

    // Registrar download (para estatísticas - opcional)
    try {
        $queryLog = "INSERT INTO downloads_log (usuario_id, produto_id, data_download) VALUES (:usuario_id, :produto_id, NOW())";
        $stmtLog = $db->prepare($queryLog);
        $stmtLog->bindParam(':usuario_id', $usuarioId, PDO::PARAM_INT);
        $stmtLog->bindParam(':produto_id', $produtoId, PDO::PARAM_INT);
        $stmtLog->execute();
    } catch(Exception $e) {
        // Ignorar erro de log, não é crítico
    }

    // Configurar headers para download
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $produto['arquivo_nome_original'] . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($caminhoArquivo));

    // Limpar buffer de saída
    ob_clean();
    flush();

    // Ler e enviar arquivo
    readfile($caminhoArquivo);
    exit;

} catch(Exception $e) {
    Response::error('Erro ao fazer download: ' . $e->getMessage(), 500);
}
?>
