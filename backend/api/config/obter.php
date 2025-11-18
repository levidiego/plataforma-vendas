<?php
/**
 * API - Obter Configurações Públicas
 */

require_once '../../config/config.php';
require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Buscar configurações públicas
    $query = "SELECT chave, valor FROM configuracoes";
    $stmt = $db->prepare($query);
    $stmt->execute();

    $configuracoes = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $configuracoes[$row['chave']] = $row['valor'];
    }

    Response::success($configuracoes);

} catch (Exception $e) {
    Response::error('Erro ao buscar configurações: ' . $e->getMessage(), 500);
}
?>
