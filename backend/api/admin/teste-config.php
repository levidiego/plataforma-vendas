<?php
// Arquivo de diagnóstico para testar configurações
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== TESTE DE CONFIGURAÇÕES ===\n\n";

// Teste 1: Verificar se arquivo database existe
echo "1. Verificando database.php...\n";
$dbFile = __DIR__ . '/../../config/database.php';
if (file_exists($dbFile)) {
    echo "   ✓ Arquivo existe: $dbFile\n";
    require_once $dbFile;
} else {
    echo "   ✗ Arquivo NÃO existe: $dbFile\n";
    exit;
}

// Teste 2: Verificar se arquivo auth existe
echo "\n2. Verificando auth.php...\n";
$authFile = __DIR__ . '/../../config/auth.php';
if (file_exists($authFile)) {
    echo "   ✓ Arquivo existe: $authFile\n";
    require_once $authFile;
} else {
    echo "   ✗ Arquivo NÃO existe: $authFile\n";
}

// Teste 3: Testar conexão com banco
echo "\n3. Testando conexão com banco...\n";
try {
    $database = new Database();
    $db = $database->getConnection();
    echo "   ✓ Conexão estabelecida!\n";
} catch (Exception $e) {
    echo "   ✗ Erro ao conectar: " . $e->getMessage() . "\n";
    exit;
}

// Teste 4: Verificar se tabela existe
echo "\n4. Verificando tabela configuracoes...\n";
try {
    $query = "SHOW TABLES LIKE 'configuracoes'";
    $stmt = $db->prepare($query);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo "   ✓ Tabela 'configuracoes' existe!\n";
    } else {
        echo "   ✗ Tabela 'configuracoes' NÃO existe!\n";
        echo "   Execute a migration: backend/database/migrations/002_add_configuracoes_table.sql\n";
        exit;
    }
} catch (Exception $e) {
    echo "   ✗ Erro ao verificar tabela: " . $e->getMessage() . "\n";
    exit;
}

// Teste 5: Buscar configurações
echo "\n5. Buscando configurações...\n";
try {
    $query = "SELECT chave, valor, descricao FROM configuracoes";
    $stmt = $db->prepare($query);
    $stmt->execute();

    $configs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "   ✓ Encontradas " . count($configs) . " configurações:\n";
    foreach ($configs as $config) {
        echo "     - {$config['chave']}: {$config['valor']}\n";
    }
} catch (Exception $e) {
    echo "   ✗ Erro ao buscar configurações: " . $e->getMessage() . "\n";
}

// Teste 6: Testar headers
echo "\n6. Testando headers JSON...\n";
header('Content-Type: application/json; charset=UTF-8');
echo "   ✓ Headers configurados\n";

echo "\n=== TESTES CONCLUÍDOS ===\n";
