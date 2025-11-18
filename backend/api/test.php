<?php
/**
 * Arquivo de teste da API
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Teste 1: PHP está funcionando
echo json_encode([
    "success" => true,
    "message" => "API está funcionando!",
    "php_version" => phpversion(),
    "timestamp" => date('Y-m-d H:i:s')
], JSON_UNESCAPED_UNICODE);
?>
