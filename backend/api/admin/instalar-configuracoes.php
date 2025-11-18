<?php
/**
 * Script de instalação da tabela de configurações
 * Execute este arquivo UMA VEZ para criar a tabela
 */

require_once '../../config/config.php';
require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Verificar se a tabela já existe
    $checkTable = "SHOW TABLES LIKE 'configuracoes'";
    $stmt = $db->prepare($checkTable);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        Response::success([
            'message' => 'Tabela já existe',
            'tabela_existe' => true
        ], 'A tabela de configurações já está instalada');
    }

    // Criar tabela
    $createTable = "
        CREATE TABLE IF NOT EXISTS configuracoes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            chave VARCHAR(100) UNIQUE NOT NULL,
            valor TEXT,
            descricao VARCHAR(255),
            atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";

    $db->exec($createTable);

    // Inserir configurações padrão
    $insertDefaults = "
        INSERT INTO configuracoes (chave, valor, descricao) VALUES
        ('nome_plataforma', 'PlataVenda', 'Nome da plataforma exibido no sistema'),
        ('nome_completo', 'Plataforma de Venda', 'Nome completo da plataforma'),
        ('tema', 'tema-a-ifood', 'Tema visual da plataforma (tema-a-ifood, tema-b-glass, tema-c-dark)')
        ON DUPLICATE KEY UPDATE valor=valor
    ";

    $db->exec($insertDefaults);

    Response::success([
        'message' => 'Tabela criada com sucesso',
        'tabela_criada' => true,
        'registros_inseridos' => 3
    ], 'Tabela de configurações instalada com sucesso!');

} catch (Exception $e) {
    Response::error('Erro ao instalar configurações: ' . $e->getMessage(), 500);
}
?>
