<?php
/**
 * Teste de conexão com banco de dados
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    // Testa uma query simples
    $query = "SELECT COUNT(*) as total FROM usuarios";
    $stmt = $db->query($query);
    $result = $stmt->fetch();

    echo json_encode([
        "success" => true,
        "message" => "Conexão com banco de dados OK!",
        "total_usuarios" => $result['total']
    ], JSON_UNESCAPED_UNICODE);

} catch(Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Erro ao conectar: " . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
