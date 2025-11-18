<?php
/**
 * API - Detalhes do Serviço
 */

require_once '../../config/config.php';
require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Obtém ID do serviço
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id === 0) {
    Response::validationError(["id" => "ID do serviço é obrigatório"]);
}

try {
    $query = "SELECT id, nome, descricao, valor, tipo_cobranca, imagem, destaque, ativo
              FROM servicos
              WHERE id = :id
              LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        Response::notFound("Serviço não encontrado");
    }

    $servico = $stmt->fetch();

    // Normalizar URL da imagem
    if (!empty($servico['imagem'])) {
        if (!str_starts_with($servico['imagem'], '/') && !str_starts_with($servico['imagem'], 'http')) {
            $servico['imagem'] = '/frontend/uploads/imagens/' . $servico['imagem'];
        }
        // Corrigir URLs antigas que usavam /uploads/ em vez de /frontend/uploads/
        elseif (str_starts_with($servico['imagem'], '/uploads/imagens/')) {
            $servico['imagem'] = str_replace('/uploads/imagens/', '/frontend/uploads/imagens/', $servico['imagem']);
        }
    }

    Response::success(['servico' => $servico]);

} catch(PDOException $e) {
    Response::error("Erro ao buscar serviço", 500);
}
?>
