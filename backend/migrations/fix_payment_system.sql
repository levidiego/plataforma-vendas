-- ============================================
-- Correção Completa do Sistema de Pagamentos
-- Corrige constraints e adiciona status compatíveis com Mercado Pago
-- Execute este SQL no banco de dados
-- ============================================

-- 1. Modificar coluna metodo_pagamento na tabela pedidos para aceitar NULL
ALTER TABLE `pedidos`
MODIFY COLUMN `metodo_pagamento` ENUM('pix', 'debito', 'credito') NULL DEFAULT NULL;

-- 2. Adicionar novos status ao pedidos para compatibilidade com fluxo de pagamento
ALTER TABLE `pedidos`
MODIFY COLUMN `status` ENUM(
    'pendente',
    'confirmado',
    'cancelado',
    'entregue',
    'aguardando_pagamento',
    'em_processamento',
    'pago',
    'reembolsado'
) DEFAULT 'pendente';

-- 3. Modificar coluna metodo_pagamento na tabela assinaturas para aceitar NULL
-- E adicionar status 'pendente' ao ENUM
ALTER TABLE `assinaturas`
MODIFY COLUMN `metodo_pagamento` ENUM('pix', 'debito', 'credito') NULL DEFAULT NULL;

ALTER TABLE `assinaturas`
MODIFY COLUMN `status` ENUM(
    'ativa',
    'cancelada',
    'suspensa',
    'pendente',
    'aguardando_pagamento',
    'paga'
) DEFAULT 'pendente';

-- 4. Modificar coluna metodo na tabela pagamentos para aceitar NULL
ALTER TABLE `pagamentos`
MODIFY COLUMN `metodo` ENUM('pix', 'debito', 'credito') NULL DEFAULT NULL;

-- 5. Atualizar status da tabela pagamentos para incluir todos os status do Mercado Pago
ALTER TABLE `pagamentos`
MODIFY COLUMN `status` ENUM(
    'pendente',
    'aprovado',
    'recusado',
    'pending',
    'approved',
    'authorized',
    'in_process',
    'in_mediation',
    'rejected',
    'cancelled',
    'refunded',
    'charged_back'
) DEFAULT 'pending';

-- 6. Adicionar índices para melhorar performance de consultas (versão segura)
SET @dbname = DATABASE();

-- Índice para pagamentos por pedido_id
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = 'pagamentos' AND INDEX_NAME = 'idx_pagamentos_pedido') > 0,
  'SELECT 1',
  'CREATE INDEX idx_pagamentos_pedido ON pagamentos(pedido_id, status)'
));
PREPARE alterStatement FROM @preparedStatement;
EXECUTE alterStatement;
DEALLOCATE PREPARE alterStatement;

-- Índice para pagamentos por assinatura_id
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = 'pagamentos' AND INDEX_NAME = 'idx_pagamentos_assinatura') > 0,
  'SELECT 1',
  'CREATE INDEX idx_pagamentos_assinatura ON pagamentos(assinatura_id, status)'
));
PREPARE alterStatement FROM @preparedStatement;
EXECUTE alterStatement;
DEALLOCATE PREPARE alterStatement;

-- Índice para transacao_id (Mercado Pago ID)
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = 'pagamentos' AND INDEX_NAME = 'idx_pagamentos_transacao') > 0,
  'SELECT 1',
  'CREATE INDEX idx_pagamentos_transacao ON pagamentos(transacao_id)'
));
PREPARE alterStatement FROM @preparedStatement;
EXECUTE alterStatement;
DEALLOCATE PREPARE alterStatement;

SELECT 'Migração do sistema de pagamentos concluída com sucesso!' AS status,
       'As colunas metodo_pagamento agora aceitam NULL e todos os status do Mercado Pago foram adicionados.' AS detalhes;
