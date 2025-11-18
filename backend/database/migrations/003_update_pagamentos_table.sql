-- ============================================
-- Atualizar tabela de pagamentos para Mercado Pago
-- Execute este SQL no banco de dados
-- ============================================

-- IMPORTANTE: Se alguma coluna já existir, ignore o erro e continue

-- Adicionar campos para PIX
ALTER TABLE pagamentos ADD COLUMN qr_code TEXT;
ALTER TABLE pagamentos ADD COLUMN qr_code_base64 LONGTEXT;

-- Adicionar campo para ID do Mercado Pago
ALTER TABLE pagamentos ADD COLUMN mercadopago_id VARCHAR(100);

-- Adicionar índices para busca rápida
ALTER TABLE pagamentos ADD INDEX idx_mercadopago_id (mercadopago_id);
ALTER TABLE pagamentos ADD INDEX idx_pedido_status (pedido_id, status);
