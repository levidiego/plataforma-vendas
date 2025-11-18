-- Adicionar coluna banner às tabelas produtos e servicos
-- Execute este script no MySQL para adicionar a funcionalidade de banner

-- Adicionar coluna banner na tabela produtos
ALTER TABLE produtos ADD COLUMN banner TINYINT(1) DEFAULT 0 AFTER destaque;

-- Adicionar coluna banner na tabela servicos
ALTER TABLE servicos ADD COLUMN banner TINYINT(1) DEFAULT 0 AFTER destaque;

-- Criar índices para melhorar performance das consultas
CREATE INDEX idx_produtos_banner ON produtos(banner, ativo);
CREATE INDEX idx_servicos_banner ON servicos(banner, ativo);
