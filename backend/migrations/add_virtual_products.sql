-- ============================================
-- Adicionar suporte para Produtos Virtuais (Downloads Digitais)
-- Execute este SQL no banco de dados
-- ============================================

SET @dbname = DATABASE();

-- 1. Adicionar coluna virtual (se não existir)
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = 'produtos' AND COLUMN_NAME = 'virtual') > 0,
  'SELECT 1',
  'ALTER TABLE `produtos` ADD COLUMN `virtual` TINYINT(1) DEFAULT 0 AFTER `estoque`'
));
PREPARE alterStatement FROM @preparedStatement;
EXECUTE alterStatement;
DEALLOCATE PREPARE alterStatement;

-- 2. Adicionar coluna arquivo (se não existir)
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = 'produtos' AND COLUMN_NAME = 'arquivo') > 0,
  'SELECT 1',
  'ALTER TABLE `produtos` ADD COLUMN `arquivo` VARCHAR(255) NULL AFTER `virtual`'
));
PREPARE alterStatement FROM @preparedStatement;
EXECUTE alterStatement;
DEALLOCATE PREPARE alterStatement;

-- 3. Adicionar coluna arquivo_tamanho (se não existir)
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = 'produtos' AND COLUMN_NAME = 'arquivo_tamanho') > 0,
  'SELECT 1',
  'ALTER TABLE `produtos` ADD COLUMN `arquivo_tamanho` INT NULL COMMENT "Tamanho em bytes" AFTER `arquivo`'
));
PREPARE alterStatement FROM @preparedStatement;
EXECUTE alterStatement;
DEALLOCATE PREPARE alterStatement;

-- 4. Adicionar coluna arquivo_nome_original (se não existir)
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = 'produtos' AND COLUMN_NAME = 'arquivo_nome_original') > 0,
  'SELECT 1',
  'ALTER TABLE `produtos` ADD COLUMN `arquivo_nome_original` VARCHAR(255) NULL AFTER `arquivo_tamanho`'
));
PREPARE alterStatement FROM @preparedStatement;
EXECUTE alterStatement;
DEALLOCATE PREPARE alterStatement;

-- 5. Criar índice para produtos virtuais (se não existir)
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = 'produtos' AND INDEX_NAME = 'idx_produtos_virtual') > 0,
  'SELECT 1',
  'CREATE INDEX `idx_produtos_virtual` ON `produtos`(`virtual`, `ativo`)'
));
PREPARE alterStatement FROM @preparedStatement;
EXECUTE alterStatement;
DEALLOCATE PREPARE alterStatement;

-- 6. Criar tabela de log de downloads (se não existir)
CREATE TABLE IF NOT EXISTS `downloads_log` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `usuario_id` INT NOT NULL,
  `produto_id` INT NOT NULL,
  `data_download` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_downloads_usuario` (`usuario_id`),
  INDEX `idx_downloads_produto` (`produto_id`),
  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`produto_id`) REFERENCES `produtos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SELECT 'Migração de produtos virtuais concluída com sucesso!' AS status,
       'Produtos agora suportam arquivos digitais para download.' AS detalhes;
