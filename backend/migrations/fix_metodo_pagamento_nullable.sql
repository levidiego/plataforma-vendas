-- ============================================
-- Corrigir metodo_pagamento para ser NULL e adicionar status pendente
-- Permitir que o método de pagamento seja definido posteriormente na tela de pagamento
-- Execute este SQL no banco de dados
-- ============================================

-- Modificar coluna metodo_pagamento na tabela pedidos para aceitar NULL
ALTER TABLE `pedidos`
MODIFY COLUMN `metodo_pagamento` ENUM('pix', 'debito', 'credito') NULL DEFAULT NULL;

-- Modificar coluna metodo_pagamento na tabela assinaturas para aceitar NULL
-- E adicionar status 'pendente' ao ENUM
ALTER TABLE `assinaturas`
MODIFY COLUMN `metodo_pagamento` ENUM('pix', 'debito', 'credito') NULL DEFAULT NULL;

ALTER TABLE `assinaturas`
MODIFY COLUMN `status` ENUM('ativa', 'cancelada', 'suspensa', 'pendente') DEFAULT 'pendente';

-- Modificar coluna metodo na tabela pagamentos para aceitar NULL (caso precise)
ALTER TABLE `pagamentos`
MODIFY COLUMN `metodo` ENUM('pix', 'debito', 'credito') NULL DEFAULT NULL;

SELECT 'Migração concluída com sucesso! As colunas metodo_pagamento agora aceitam valores NULL e status pendente foi adicionado às assinaturas.' AS status;
