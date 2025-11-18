<?php
/**
 * Teste - Verificar imagens no banco
 */

require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json');

try {
    $database = new Database();
    $db = $database->getConnection();

    // Buscar produtos com imagens
    $query = "SELECT id, nome, imagem FROM produtos LIMIT 10";
    $stmt = $db->query($query);
    $produtos = $stmt->fetchAll();

    // Buscar serviços com imagens
    $query2 = "SELECT id, nome, imagem FROM servicos LIMIT 10";
    $stmt2 = $db->query($query2);
    $servicos = $stmt2->fetchAll();

    echo json_encode([
        'success' => true,
        'produtos' => $produtos,
        'servicos' => $servicos,
        'upload_dir' => dirname(dirname(__DIR__)) . '/frontend/uploads/imagens',
        'dir_exists' => is_dir(dirname(dirname(__DIR__)) . '/frontend/uploads/imagens'),
        'dir_writable' => is_writable(dirname(dirname(__DIR__)) . '/frontend/uploads/imagens')
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
?>
