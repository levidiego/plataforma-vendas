-- Tabela de Configurações do Sistema
CREATE TABLE IF NOT EXISTS configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    descricao VARCHAR(255),
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir configurações padrão
INSERT INTO configuracoes (chave, valor, descricao) VALUES
('nome_plataforma', 'PlataVenda', 'Nome da plataforma exibido no sistema'),
('nome_completo', 'Plataforma de Venda', 'Nome completo da plataforma'),
('tema', 'tema-a-ifood', 'Tema visual da plataforma (tema-a-ifood, tema-b-glass, tema-c-dark)')
ON DUPLICATE KEY UPDATE valor=valor;
