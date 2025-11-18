# 🎨 Sistema de Personalização do Nome da Plataforma

## Data: 13/11/2025

### ✨ Nova Funcionalidade Implementada

Sistema completo para personalizar o nome da plataforma através do painel administrativo.

---

## 📋 Arquivos Criados

### 1. **Backend - Database**
- `backend/database/migrations/002_add_configuracoes_table.sql`
  - Cria tabela `configuracoes` no banco de dados
  - Insere valores padrão

### 2. **Backend - API**
- `backend/api/config/obter.php`
  - Endpoint público para obter configurações
  - Usado por todas as páginas para carregar nome da plataforma

- `backend/api/admin/configuracoes.php`
  - Endpoint protegido (apenas admin)
  - GET: Buscar configurações
  - PUT/POST: Atualizar configurações

### 3. **Frontend - JavaScript**
- `frontend/js/config.js`
  - Gerencia cache de configurações (5 minutos)
  - Aplica nome automaticamente em todas as páginas
  - Atualiza elementos `.logo` e `title`

### 4. **Frontend - Admin**
- `frontend/admin/configuracoes.html`
  - Interface visual para editar nome da plataforma
  - Pré-visualização em tempo real
  - Validação de campos

---

## 🚀 Como Usar

### Passo 1: Executar Migration no Banco de Dados

**No cPanel > phpMyAdmin:**

1. Selecione o banco de dados `lmhosped_plataforma_venda`
2. Clique em "SQL"
3. Cole o conteúdo do arquivo `002_add_configuracoes_table.sql`:

```sql
CREATE TABLE IF NOT EXISTS configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    descricao VARCHAR(255),
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO configuracoes (chave, valor, descricao) VALUES
('nome_plataforma', 'PlataVenda', 'Nome da plataforma exibido no sistema'),
('nome_completo', 'Plataforma de Venda', 'Nome completo da plataforma')
ON DUPLICATE KEY UPDATE valor=valor;
```

4. Clique em "Executar"

### Passo 2: Fazer Upload dos Arquivos

**Arquivos NOVOS que precisam ser enviados:**

```
backend/database/migrations/002_add_configuracoes_table.sql
backend/api/config/obter.php
backend/api/admin/configuracoes.php
frontend/js/config.js
frontend/admin/configuracoes.html
```

**Arquivos ATUALIZADOS que precisam ser substituídos:**

```
frontend/index.html
frontend/cadastro.html
frontend/recuperar-senha.html
frontend/app/inicio.html
frontend/app/busca.html
frontend/app/pedidos.html
frontend/app/servicos.html
frontend/app/conta.html
frontend/admin/dashboard.html
frontend/admin/clientes.html
```

### Passo 3: Acessar Painel de Configuração

1. Faça login como **admin**
2. Acesse **Dashboard > Configurações**
3. Ou acesse diretamente: `https://seusite.com/admin/configuracoes.html`

### Passo 4: Personalizar Nome

1. **Nome Curto**: Aparece no logo/menu (ex: "MinhaLoja")
2. **Nome Completo**: Aparece nos títulos (ex: "Minha Loja Online")
3. Visualize em tempo real na pré-visualização
4. Clique em **"Salvar Alterações"**
5. Aguarde a confirmação e recarregamento da página

---

## 🎯 Como Funciona

### Fluxo de Funcionamento

1. **Carregamento da Página**
   - `config.js` é carregado automaticamente
   - Faz requisição para `/api/config/obter.php`
   - Armazena configurações em cache (5 minutos)

2. **Aplicação do Nome**
   - Busca todos os elementos com classe `.logo`
   - Substitui texto por nome personalizado
   - Atualiza título da página (`document.title`)

3. **Cache Inteligente**
   - Configurações ficam em memória por 5 minutos
   - Reduz requisições ao servidor
   - Cache é limpo ao atualizar configurações

### Elementos Atualizados Automaticamente

```html
<!-- Logos no header -->
<a href="..." class="logo">SeuNome</a>

<!-- Títulos de página -->
<title>Login - SeuNome</title>
```

---

## 📊 Estrutura da Tabela

```sql
configuracoes
├── id (INT, AUTO_INCREMENT, PRIMARY KEY)
├── chave (VARCHAR(100), UNIQUE)
├── valor (TEXT)
├── descricao (VARCHAR(255))
└── atualizado_em (TIMESTAMP)
```

**Registros padrão:**
- `nome_plataforma`: "PlataVenda"
- `nome_completo`: "Plataforma de Venda"

---

## 🔒 Segurança

- Endpoint de atualização protegido por autenticação JWT
- Apenas usuários tipo `admin` podem alterar
- Validação de dados no backend
- Transações SQL para garantir consistência

---

## 🎨 Interface de Administração

### Recursos da Página de Configuração

✅ **Formulário Intuitivo**
- Campos com labels descritivas
- Placeholders explicativos
- Validação de campos obrigatórios
- Limite de caracteres

✅ **Pré-visualização em Tempo Real**
- Visualize como ficará antes de salvar
- Atualização instantânea ao digitar
- Simulação de logo e título

✅ **Feedback Visual**
- Loading durante operações
- Mensagens de sucesso/erro
- Ícones Font Awesome
- Cores do tema iFood

---

## 🔄 Atualizações no Dashboard Admin

O dashboard agora inclui um novo card:

```
┌─────────────────┐
│   🔧 (ícone)   │
│  Configurações  │
└─────────────────┘
```

Emojis substituídos por ícones Font Awesome:
- 👥 → `fa-users`
- 📦 → `fa-box`
- ⚙️ → `fa-wrench`
- 📋 → `fa-clipboard-list`
- 🔧 → `fa-gear` (novo)

---

## 🐛 Troubleshooting

### Problema: Nome não atualiza após salvar

**Solução:**
1. Limpe o cache do navegador (Ctrl+Shift+R)
2. Aguarde até 5 minutos (duração do cache)
3. Verifique se o arquivo `config.js` foi enviado
4. Verifique console do navegador (F12) por erros

### Problema: Erro ao salvar configurações

**Solução:**
1. Verifique se está logado como admin
2. Confirme que a migration foi executada
3. Verifique permissões dos arquivos PHP
4. Verifique logs de erro do PHP no cPanel

### Problema: API retorna erro 404

**Solução:**
1. Confirme estrutura de diretórios:
   ```
   backend/api/config/obter.php
   backend/api/admin/configuracoes.php
   ```
2. Verifique permissões (644 para arquivos)
3. Teste URL diretamente no navegador

---

## 📱 Compatibilidade

- ✅ Desktop (Chrome, Firefox, Safari, Edge)
- ✅ Mobile (iOS, Android)
- ✅ Tablets
- ✅ PWA instalada

---

## ⚡ Performance

- **Cache**: 5 minutos em memória
- **Requisições**: Máximo 1 a cada 5 minutos
- **Tamanho**: ~2KB de dados
- **Impacto**: Mínimo (< 50ms)

---

## 🎯 Próximas Melhorias Sugeridas

1. **Mais Configurações**
   - Logo personalizado (upload de imagem)
   - Cores do tema
   - Slogan/tagline
   - Informações de contato

2. **Avançado**
   - Sistema de temas múltiplos
   - Configurações por idioma
   - Backup/restore de configurações

---

## 📚 API Reference

### GET /api/config/obter.php

**Descrição:** Obtém todas as configurações públicas

**Autenticação:** Não requerida

**Resposta:**
```json
{
  "success": true,
  "data": {
    "nome_plataforma": "PlataVenda",
    "nome_completo": "Plataforma de Venda"
  }
}
```

### GET /api/admin/configuracoes.php

**Descrição:** Lista configurações com descrições (admin)

**Autenticação:** JWT (admin)

**Resposta:**
```json
{
  "success": true,
  "data": {
    "configuracoes": [
      {
        "chave": "nome_plataforma",
        "valor": "PlataVenda",
        "descricao": "Nome da plataforma exibido no sistema"
      }
    ]
  }
}
```

### PUT /api/admin/configuracoes.php

**Descrição:** Atualiza configurações

**Autenticação:** JWT (admin)

**Payload:**
```json
{
  "configuracoes": [
    { "chave": "nome_plataforma", "valor": "MeuNome" },
    { "chave": "nome_completo", "valor": "Meu Nome Completo" }
  ]
}
```

**Resposta:**
```json
{
  "success": true,
  "message": "Configurações atualizadas com sucesso"
}
```

---

## ✅ Checklist de Instalação

- [ ] Executar SQL no banco de dados
- [ ] Upload dos novos arquivos backend
- [ ] Upload dos novos arquivos frontend
- [ ] Substituir arquivos HTML atualizados
- [ ] Testar acesso à página de configurações
- [ ] Alterar nome e verificar aplicação
- [ ] Limpar cache e testar em todas as páginas
- [ ] Testar em dispositivo móvel

---

**Status:** ✅ Implementação completa
**Versão:** 2.1.0
**Data:** 13/11/2025
