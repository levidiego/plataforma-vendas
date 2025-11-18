<?php
/**
 * Teste de criação de pedido - para debug
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    // Testar estrutura da tabela pedidos
    $query = "DESCRIBE pedidos";
    $stmt = $db->query($query);
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "message" => "Estrutura da tabela pedidos",
        "columns" => $columns
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch(Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Erro: " . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>
