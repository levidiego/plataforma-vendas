-- ============================================
-- Atualizar tabela de pagamentos para Mercado Pago
-- VERSÃO SEGURA (com verificação de colunas)
-- Execute este SQL no banco de dados
-- ============================================

DELIMITER $$

-- Procedure para adicionar coluna se não existir
CREATE PROCEDURE AddColumnIfNotExists(
    IN tableName VARCHAR(100),
    IN columnName VARCHAR(100),
    IN columnDefinition VARCHAR(255)
)
BEGIN
    IF NOT EXISTS (
        SELECT * FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = tableName
        AND COLUMN_NAME = columnName
    ) THEN
        SET @ddl = CONCAT('ALTER TABLE ', tableName, ' ADD COLUMN ', columnName, ' ', columnDefinition);
        PREPARE stmt FROM @ddl;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;
    END IF;
END$$

-- Procedure para adicionar índice se não existir
CREATE PROCEDURE AddIndexIfNotExists(
    IN tableName VARCHAR(100),
    IN indexName VARCHAR(100),
    IN indexColumns VARCHAR(255)
)
BEGIN
    IF NOT EXISTS (
        SELECT * FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = tableName
        AND INDEX_NAME = indexName
    ) THEN
        SET @ddl = CONCAT('ALTER TABLE ', tableName, ' ADD INDEX ', indexName, ' (', indexColumns, ')');
        PREPARE stmt FROM @ddl;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;
    END IF;
END$$

DELIMITER ;

-- Executar adições de colunas
CALL AddColumnIfNotExists('pagamentos', 'qr_code', 'TEXT');
CALL AddColumnIfNotExists('pagamentos', 'qr_code_base64', 'LONGTEXT');
CALL AddColumnIfNotExists('pagamentos', 'mercadopago_id', 'VARCHAR(100)');

-- Executar adições de índices
CALL AddIndexIfNotExists('pagamentos', 'idx_mercadopago_id', 'mercadopago_id');
CALL AddIndexIfNotExists('pagamentos', 'idx_pedido_status', 'pedido_id, status');

-- Remover procedures temporários
DROP PROCEDURE IF EXISTS AddColumnIfNotExists;
DROP PROCEDURE IF EXISTS AddIndexIfNotExists;

SELECT 'Migration concluída com sucesso!' AS resultado;
