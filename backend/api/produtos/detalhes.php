<?php
/**
 * API - Detalhes do Produto
 */

require_once '../../config/config.php';
require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Obtém ID do produto
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id === 0) {
    Response::validationError(["id" => "ID do produto é obrigatório"]);
}

try {
    $query = "SELECT id, nome, descricao, preco, imagem, destaque, estoque, ativo FROM produtos WHERE id = :id LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        Response::notFound("Produto não encontrado");
    }

    $produto = $stmt->fetch();

    // Normalizar URL da imagem
    if (!empty($produto['imagem'])) {
        if (!str_starts_with($produto['imagem'], '/') && !str_starts_with($produto['imagem'], 'http')) {
            $produto['imagem'] = '/frontend/uploads/imagens/' . $produto['imagem'];
        }
        // Corrigir URLs antigas que usavam /uploads/ em vez de /frontend/uploads/
        elseif (str_starts_with($produto['imagem'], '/uploads/imagens/')) {
            $produto['imagem'] = str_replace('/uploads/imagens/', '/frontend/uploads/imagens/', $produto['imagem']);
        }
    }

    Response::success(['produto' => $produto]);

} catch(PDOException $e) {
    Response::error("Erro ao buscar produto", 500);
}
?>
