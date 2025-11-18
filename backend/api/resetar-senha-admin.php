<?php
/**
 * Script para resetar senha do administrador
 * Acesse: http://seu-dominio.com/backend/api/resetar-senha-admin.php
 */

header("Content-Type: text/html; charset=UTF-8");

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Nova senha para o admin
$novaSenha = 'admin123';
$senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);

try {
    // Atualizar senha do admin
    $query = "UPDATE usuarios SET senha = :senha WHERE email = 'admin@plataforma.com'";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':senha', $senhaHash);

    if ($stmt->execute()) {
        echo "<h2>✅ Senha do Admin Resetada com Sucesso!</h2>";
        echo "<p><strong>Email:</strong> admin@plataforma.com</p>";
        echo "<p><strong>Senha:</strong> admin123</p>";
        echo "<p><strong>Hash gerado:</strong> $senhaHash</p>";
        echo "<p><strong>Versão PHP:</strong> " . phpversion() . "</p>";
        echo "<hr>";
        echo "<p>⚠️ <strong>IMPORTANTE:</strong> Delete este arquivo após resetar a senha!</p>";
        echo "<p><a href='/diagnostico.html'>← Voltar para Diagnóstico</a></p>";
    } else {
        echo "<h2>❌ Erro ao resetar senha</h2>";
        echo "<p>Verifique se o usuário admin existe no banco.</p>";
    }

} catch(PDOException $e) {
    echo "<h2>❌ Erro no banco de dados</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
