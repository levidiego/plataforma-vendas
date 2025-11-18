<?php
/**
 * Verificar compatibilidade do PHP
 */

header("Content-Type: text/html; charset=UTF-8");

echo "<h1>🔍 Verificação de Compatibilidade PHP</h1>";

echo "<h2>Informações do PHP</h2>";
echo "<p><strong>Versão:</strong> " . phpversion() . "</p>";

// Verificar extensões necessárias
$extensoes = array('pdo', 'pdo_mysql', 'mysqli', 'mbstring', 'json', 'openssl', 'curl');

echo "<h2>Extensões PHP</h2>";
echo "<ul>";
foreach ($extensoes as $ext) {
    $loaded = extension_loaded($ext);
    $status = $loaded ? "✅" : "❌";
    echo "<li>$status $ext " . ($loaded ? "(instalada)" : "(NÃO instalada)") . "</li>";
}
echo "</ul>";

// Verificar funções
echo "<h2>Funções Disponíveis</h2>";
echo "<ul>";
echo "<li>" . (function_exists('password_hash') ? "✅" : "❌") . " password_hash()</li>";
echo "<li>" . (function_exists('password_verify') ? "✅" : "❌") . " password_verify()</li>";
echo "<li>" . (function_exists('bin2hex') ? "✅" : "❌") . " bin2hex()</li>";
echo "<li>" . (function_exists('random_bytes') ? "✅" : "❌") . " random_bytes()</li>";
echo "</ul>";

// Testar password_hash
echo "<h2>Teste de Password Hash</h2>";
$testeSenha = "admin123";
$hash = password_hash($testeSenha, PASSWORD_DEFAULT);
$verify = password_verify($testeSenha, $hash);

echo "<p><strong>Senha teste:</strong> $testeSenha</p>";
echo "<p><strong>Hash gerado:</strong> $hash</p>";
echo "<p><strong>Verificação:</strong> " . ($verify ? "✅ OK" : "❌ FALHOU") . "</p>";

// Verificar se há problemas conhecidos
echo "<h2>Avisos</h2>";

if (version_compare(phpversion(), '7.0.0', '<')) {
    echo "<div style='background: #fff3cd; border-left: 4px solid #ffc107; padding: 1rem; margin: 1rem 0;'>";
    echo "<strong>⚠️ PHP " . phpversion() . " está DESATUALIZADO!</strong><br>";
    echo "Versão mínima recomendada: PHP 7.4<br>";
    echo "Versão ideal: PHP 8.0+<br>";
    echo "Entre em contato com a hospedagem para atualizar.";
    echo "</div>";
}

if (!function_exists('random_bytes')) {
    echo "<div style='background: #f8d7da; border-left: 4px solid #dc3545; padding: 1rem; margin: 1rem 0;'>";
    echo "<strong>❌ random_bytes() não disponível</strong><br>";
    echo "Isso afetará a geração de tokens seguros.";
    echo "</div>";
}

echo "<hr>";
echo "<p><a href='/diagnostico.html'>← Voltar para Diagnóstico</a></p>";

// Testar array syntax
echo "<h2>Teste de Sintaxe</h2>";
try {
    $teste = array('a' => 1, 'b' => 2);
    echo "<p>✅ Array syntax funcionando</p>";
} catch (Exception $e) {
    echo "<p>❌ Erro: " . $e->getMessage() . "</p>";
}
?>
