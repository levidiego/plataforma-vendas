# 📦 Guia: Sistema CRUD Admin (Produtos e Serviços)

## Sistema Implementado

Sistema completo de gerenciamento (CRUD) para **Produtos** e **Serviços** através do painel administrativo.

✅ **Funcionalidades Implementadas:**
- Criar novos produtos e serviços
- Editar produtos e serviços existentes
- Deletar produtos e serviços (com proteção inteligente)
- Listar todos os produtos e serviços
- Marcar como destaque
- Ativar/Desativar
- Upload de imagens via URL

---

## 📋 Arquivos Criados

### **Backend - APIs de Produtos:**
```
backend/api/produtos/
├── listar.php     ✅ (já existia)
├── detalhes.php   ✅ (já existia)
├── criar.php      ✅ NOVO
├── editar.php     ✅ NOVO
└── deletar.php    ✅ NOVO
```

### **Backend - APIs de Serviços:**
```
backend/api/servicos/
├── listar.php     ✅ (já existia)
├── detalhes.php   ✅ NOVO
├── criar.php      ✅ NOVO
├── editar.php     ✅ NOVO
└── deletar.php    ✅ NOVO
```

### **Frontend - Páginas Admin:**
```
frontend/admin/
├── produtos.html  ✅ NOVO - Interface completa de gestão de produtos
└── servicos.html  ✅ NOVO - Interface completa de gestão de serviços
```

---

## 🎯 Como Usar

### **Acessar o CRUD Admin:**

1. **Fazer login como Admin:**
   - Email: `admin@plataforma.com`
   - Senha: `admin123` (ou a senha configurada)

2. **Acessar Dashboard:**
   ```
   https://seudominio.com/admin/dashboard.html
   ```

3. **Gerenciar Produtos:**
   ```
   https://seudominio.com/admin/produtos.html
   ```

4. **Gerenciar Serviços:**
   ```
   https://seudominio.com/admin/servicos.html
   ```

---

## 🛠️ Funcionalidades Detalhadas

### **Produtos:**

**Campos disponíveis:**
- ✅ Nome (obrigatório)
- ✅ Descrição (opcional)
- ✅ Preço (obrigatório)
- ✅ Estoque (opcional, padrão: 0)
- ✅ URL da Imagem (opcional)
- ✅ Destaque (checkbox)
- ✅ Ativo (checkbox)

**Operações:**
- **Criar:** Clique em "Novo Produto", preencha o formulário e salve
- **Editar:** Clique em "Editar" em qualquer produto
- **Deletar:** Clique em "Deletar"
  - ⚠️ Se houver pedidos vinculados, o produto será **desativado** em vez de deletado
  - ✅ Se não houver pedidos, será **deletado permanentemente**

---

### **Serviços:**

**Campos disponíveis:**
- ✅ Nome (obrigatório)
- ✅ Descrição (opcional)
- ✅ Valor (obrigatório)
- ✅ Tipo de Cobrança:
  - **Único:** Pagamento uma vez
  - **Mensal:** Assinatura recorrente
- ✅ URL da Imagem (opcional)
- ✅ Destaque (checkbox)
- ✅ Ativo (checkbox)

**Operações:**
- **Criar:** Clique em "Novo Serviço", preencha o formulário e salve
- **Editar:** Clique em "Editar" em qualquer serviço
- **Deletar:** Clique em "Deletar"
  - ⚠️ Se houver assinaturas vinculadas, o serviço será **desativado** em vez de deletado
  - ✅ Se não houver assinaturas, será **deletado permanentemente**

---

## 🔐 Segurança

### **Autenticação:**
- ✅ Todas as APIs de criação/edição/deleção **exigem autenticação JWT**
- ✅ Apenas usuários do tipo `admin` podem acessar
- ✅ Tokens inválidos retornam erro 401 (Unauthorized)

### **Validação:**
- ✅ Campos obrigatórios validados no backend
- ✅ Tipos de dados validados (número, texto, boolean)
- ✅ Proteção contra SQL Injection (prepared statements)

### **Proteção de Dados:**
- ✅ Produtos com pedidos não podem ser deletados (apenas desativados)
- ✅ Serviços com assinaturas não podem ser deletados (apenas desativados)
- ✅ Logs detalhados de operações

---

## 📡 Documentação das APIs

### **Produtos:**

#### **Listar Produtos**
```http
GET /backend/api/produtos/listar.php

Query Params (opcionais):
- busca: string (busca no nome/descrição)
- preco_min: float
- preco_max: float
- destaque: boolean
- pagina: int

Response:
{
  "success": true,
  "data": {
    "produtos": [...],
    "paginacao": {...}
  }
}
```

#### **Detalhes do Produto**
```http
GET /backend/api/produtos/detalhes.php?id=1

Response:
{
  "success": true,
  "data": {
    "produto": {...}
  }
}
```

#### **Criar Produto** 🔒 Admin
```http
POST /backend/api/produtos/criar.php
Authorization: Bearer {token}

Body:
{
  "nome": "Produto Teste",
  "descricao": "Descrição do produto",
  "preco": 99.90,
  "estoque": 10,
  "imagem": "https://...",
  "destaque": true,
  "ativo": true
}

Response:
{
  "success": true,
  "message": "Produto criado com sucesso",
  "data": {
    "produto": {...}
  }
}
```

#### **Editar Produto** 🔒 Admin
```http
POST /backend/api/produtos/editar.php
Authorization: Bearer {token}

Body:
{
  "id": 1,
  "nome": "Produto Atualizado",
  "preco": 89.90,
  ...
}

Response:
{
  "success": true,
  "message": "Produto atualizado com sucesso",
  "data": {
    "produto": {...}
  }
}
```

#### **Deletar Produto** 🔒 Admin
```http
DELETE /backend/api/produtos/deletar.php?id=1
Authorization: Bearer {token}

Response (sem pedidos):
{
  "success": true,
  "message": "Produto 'Nome' deletado com sucesso",
  "data": {
    "produto_id": 1,
    "deletado": true
  }
}

Response (com pedidos):
{
  "success": true,
  "message": "Produto 'Nome' desativado com sucesso (possui X pedido(s) vinculado(s))",
  "data": {
    "produto_id": 1,
    "desativado": true
  }
}
```

---

### **Serviços:**

As APIs de serviços seguem o mesmo padrão das APIs de produtos:

- `GET /backend/api/servicos/listar.php`
- `GET /backend/api/servicos/detalhes.php?id=1`
- `POST /backend/api/servicos/criar.php` 🔒
- `POST /backend/api/servicos/editar.php` 🔒
- `DELETE /backend/api/servicos/deletar.php?id=1` 🔒

**Diferenças nos campos:**
- Serviços usam `valor` em vez de `preco`
- Serviços têm campo `tipo_cobranca` ('unico' ou 'mensal')
- Serviços não têm campo `estoque`

---

## 🎨 Interface Admin

### **Design Responsivo:**
- ✅ Grid adaptável para mobile, tablet e desktop
- ✅ Cards com layout limpo e profissional
- ✅ Modal para criar/editar (evita navegação excessiva)

### **Componentes:**
- ✅ Botões de ação (Editar, Deletar)
- ✅ Badges visuais (Destaque, Inativo, Estoque)
- ✅ Imagens com fallback para placeholder
- ✅ Formatação automática de valores monetários

### **Feedback Visual:**
- ✅ Loading durante operações
- ✅ Alertas de sucesso/erro
- ✅ Confirmação antes de deletar
- ✅ Estados visuais (ativo/inativo, destaque)

---

## 🔄 Fluxo de Trabalho

### **Criar Produto:**
```
1. Admin acessa /admin/produtos.html
2. Clica em "Novo Produto"
3. Preenche formulário no modal
4. Clica em "Salvar"
5. API valida dados
6. Produto é criado no banco
7. Lista é atualizada automaticamente
8. Mensagem de sucesso exibida
```

### **Editar Produto:**
```
1. Admin clica em "Editar" em um produto
2. Modal abre com dados preenchidos
3. Admin modifica campos desejados
4. Clica em "Salvar"
5. API atualiza produto
6. Lista é atualizada
7. Mensagem de sucesso
```

### **Deletar Produto:**
```
1. Admin clica em "Deletar"
2. Confirmação é solicitada
3. Se confirmar:
   a) API verifica pedidos vinculados
   b) Se houver: apenas desativa
   c) Se não houver: deleta permanentemente
4. Lista é atualizada
5. Mensagem informativa
```

---

## 📊 Banco de Dados

### **Estrutura da Tabela Produtos:**
```sql
produtos (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nome VARCHAR(150) NOT NULL,
  descricao TEXT,
  preco DECIMAL(10,2) NOT NULL,
  imagem VARCHAR(255),
  destaque BOOLEAN DEFAULT FALSE,
  estoque INT DEFAULT 0,
  ativo BOOLEAN DEFAULT TRUE,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
```

### **Estrutura da Tabela Serviços:**
```sql
servicos (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nome VARCHAR(150) NOT NULL,
  descricao TEXT,
  valor DECIMAL(10,2) NOT NULL,
  tipo_cobranca ENUM('unico', 'mensal') DEFAULT 'unico',
  imagem VARCHAR(255),
  destaque BOOLEAN DEFAULT FALSE,
  ativo BOOLEAN DEFAULT TRUE,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
```

---

## 🧪 Testes

### **Testar CRUD de Produtos:**

1. **Criar Produto:**
   - Acesse `/admin/produtos.html`
   - Clique em "Novo Produto"
   - Preencha todos os campos
   - Salve
   - ✅ Verifique se apareceu na lista

2. **Editar Produto:**
   - Clique em "Editar" no produto criado
   - Altere o preço
   - Salve
   - ✅ Verifique se o preço foi atualizado

3. **Marcar como Destaque:**
   - Edite um produto
   - Marque "Produto em Destaque"
   - Salve
   - ✅ Verifique se aparece badge amarelo "Destaque"

4. **Desativar Produto:**
   - Edite um produto
   - Desmarque "Produto Ativo"
   - Salve
   - ✅ Verifique se aparece badge vermelho "Inativo"

5. **Deletar Produto:**
   - Clique em "Deletar"
   - Confirme
   - ✅ Verifique se foi removido da lista

---

## ⚠️ Problemas Comuns

### **"Unauthorized" ao tentar criar/editar**
- ✅ Verifique se está logado como admin
- ✅ Verifique se o token JWT está válido
- ✅ Confirme que o tipo de usuário é 'admin'

### **"Produto não deletado, apenas desativado"**
- ✅ Isso é esperado! Produtos com pedidos não podem ser deletados
- ✅ Eles são desativados para preservar histórico

### **Imagem não aparece**
- ✅ Verifique se a URL da imagem é válida
- ✅ Certifique-se que a URL é acessível publicamente
- ✅ Um placeholder será exibido se a URL for inválida

### **Campos vazios após salvar**
- ✅ Verifique validações no console do navegador
- ✅ Campos obrigatórios: nome e preço/valor
- ✅ Preço/valor deve ser maior ou igual a 0

---

## 📈 Melhorias Futuras

**Próximas implementações sugeridas:**

1. **Upload de Imagens:**
   - ✅ Item 3 do ESTADO-ATUAL-PROJETO.md
   - Permitir upload direto de arquivos
   - Redimensionamento automático
   - Armazenamento em servidor/CDN

2. **Categorias:**
   - Criar tabela de categorias
   - Vincular produtos/serviços a categorias
   - Filtros por categoria

3. **Importação em Massa:**
   - Importar produtos via CSV/Excel
   - Template de importação
   - Validação em lote

4. **Gestão de Estoque:**
   - Histórico de movimentações
   - Alertas de estoque baixo
   - Reposição automática

5. **SEO:**
   - Slug amigável para URLs
   - Meta descrição
   - Tags de busca

---

## ✅ Checklist de Implementação

**Backend:**
- [x] API listar produtos
- [x] API detalhes produto
- [x] API criar produto (admin)
- [x] API editar produto (admin)
- [x] API deletar produto (admin)
- [x] API listar serviços
- [x] API detalhes serviço
- [x] API criar serviço (admin)
- [x] API editar serviço (admin)
- [x] API deletar serviço (admin)

**Frontend:**
- [x] Página admin/produtos.html
- [x] Página admin/servicos.html
- [x] Modal de criação/edição
- [x] Formulários validados
- [x] Feedback visual (loading, alertas)
- [x] Design responsivo

**Funcionalidades:**
- [x] Criar produtos/serviços
- [x] Editar produtos/serviços
- [x] Deletar com proteção inteligente
- [x] Marcar como destaque
- [x] Ativar/desativar
- [x] Gerenciar estoque (produtos)
- [x] Tipo de cobrança (serviços)

---

## 🎉 Sistema Completo!

O CRUD Admin está **100% funcional** e pronto para uso!

**Você pode agora:**
- ✅ Gerenciar todos os produtos da plataforma
- ✅ Gerenciar todos os serviços oferecidos
- ✅ Controlar estoque de produtos
- ✅ Destacar produtos/serviços principais
- ✅ Ativar/desativar itens sem deletá-los
- ✅ Proteger dados históricos de pedidos/assinaturas

---

**Versão:** 1.0.0
**Data:** 13/11/2025
**Status:** ✅ Sistema completo e funcional
