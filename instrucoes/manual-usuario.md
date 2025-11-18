# Manual do Usuário - Plataforma de Venda

## Índice

1. [Introdução](#introdução)
2. [Requisitos do Sistema](#requisitos-do-sistema)
3. [Primeiros Passos](#primeiros-passos)
4. [Funcionalidades do Consumidor](#funcionalidades-do-consumidor)
5. [Funcionalidades do Administrador](#funcionalidades-do-administrador)
6. [Requisitos Funcionais](#requisitos-funcionais)
7. [Requisitos Não Funcionais](#requisitos-não-funcionais)

---

## Introdução

A **Plataforma de Venda** é uma aplicação web progressiva (PWA) para dispositivos móveis que permite a compra e venda de produtos e serviços de forma simples e intuitiva.

### Principais Recursos

- Loja virtual mobile-first
- Compra de produtos e serviços
- Múltiplas formas de pagamento (PIX, Débito, Crédito)
- Painel administrativo completo
- Funciona offline (PWA)
- Instalável em Android e iOS

---

## Requisitos do Sistema

### Para Usuários (Consumidores)

- Navegador moderno (Chrome, Safari, Firefox, Edge)
- Conexão com internet
- Dispositivo móvel ou desktop

### Para Administradores

- Mesmo que consumidores
- Acesso administrativo à plataforma

---

## Primeiros Passos

### Criando uma Conta

1. Acesse a plataforma
2. Clique em **Criar Conta**
3. Preencha os dados:
   - Nome completo
   - Email
   - Telefone (opcional)
   - Senha (mínimo 6 caracteres)
4. Clique em **Criar Conta**

### Login com Google

1. Na tela de login, clique em **Continuar com Google**
2. Selecione sua conta Google
3. Autorize o acesso

### Recuperação de Senha

1. Na tela de login, clique em **Esqueceu sua senha?**
2. Digite seu email
3. Clique em **Enviar Instruções**
4. Verifique seu email e siga as instruções

---

## Funcionalidades do Consumidor

### Navegação Principal

A aplicação possui 5 telas principais:

#### 1. Início

- **Banner Rotativo:** Exibe produtos e serviços em destaque
- **Produtos em Destaque:** Principais produtos da loja
- **Serviços:** Serviços disponíveis
- **Todos os Produtos:** Lista completa de produtos

**Como usar:**
- Role para baixo para ver todos os itens
- Toque em um produto/serviço para ver detalhes
- Banners mudam automaticamente a cada 3 segundos

#### 2. Busca

- **Campo de Busca:** Digite o nome do produto ou serviço
- **Filtros:**
  - Tipo (Produtos, Serviços ou Todos)
  - Faixa de preço (mínimo e máximo)

**Como usar:**
1. Digite o que procura no campo de busca
2. Use os filtros para refinar os resultados
3. Os resultados aparecem em tempo real

#### 3. Meus Pedidos

Visualize todos os seus pedidos de produtos:

- **Status do Pedido:**
  - Pendente (aguardando confirmação)
  - Confirmado (em processamento)
  - Entregue (concluído)
  - Cancelado

- **Informações Exibidas:**
  - Número do pedido
  - Data da compra
  - Valor total
  - Método de pagamento
  - Status atual

#### 4. Meus Serviços

Visualize seus serviços/assinaturas contratados:

- **Status da Assinatura:**
  - Ativa (em funcionamento)
  - Suspensa (temporariamente pausada)
  - Cancelada (encerrada)

- **Informações Exibidas:**
  - Nome do serviço
  - Data de início
  - Data de renovação (se mensal)
  - Valor
  - Status

#### 5. Conta

Gerencie seu perfil e configurações:

- **Perfil:**
  - Avatar com inicial do nome
  - Nome completo
  - Email
  - Telefone

- **Ações Disponíveis:**
  - Atualizar dados (telefone)
  - Alterar senha
  - Sair da conta

- **Estatísticas:**
  - Total de pedidos
  - Total de serviços contratados

### Realizando uma Compra

1. Navegue até o produto/serviço desejado
2. Clique no item para ver detalhes
3. Escolha o método de pagamento:
   - **PIX:** Pagamento instantâneo
   - **Débito:** Cartão de débito
   - **Crédito:** Cartão de crédito
4. Confirme a compra
5. Acompanhe o status em "Meus Pedidos" ou "Meus Serviços"

---

## Funcionalidades do Administrador

### Acesso ao Painel Admin

1. Faça login com uma conta de administrador
2. Você será redirecionado automaticamente para o Dashboard

### Dashboard

Visão geral do negócio:

- **Saldo Total:** Total de vendas aprovadas
- **Vendas do Mês:** Vendas do mês atual
- **Total de Clientes:** Clientes cadastrados
- **Pedidos Pendentes:** Pedidos aguardando confirmação
- **Gráfico de Projeção de Lucro:** Visualização mensal

### Gerenciar Clientes

- Visualizar lista de todos os clientes
- Ver dados de contato
- Acessar histórico de compras
- Ver total gasto por cliente

**Como usar:**
1. No Dashboard, clique em **Clientes**
2. Navegue pela lista de clientes
3. Clique em **Ver Histórico** para detalhes

### Gerenciar Produtos

- Cadastrar novos produtos
- Editar produtos existentes
- Marcar produtos como destaque (banner)
- Controlar estoque
- Ativar/desativar produtos

**Campos do Produto:**
- Nome
- Descrição
- Preço
- Imagem
- Estoque
- Destaque (sim/não)

### Gerenciar Serviços

- Cadastrar novos serviços
- Editar serviços existentes
- Marcar serviços como destaque (banner)
- Definir tipo de cobrança (único ou mensal)

**Campos do Serviço:**
- Nome
- Descrição
- Valor
- Tipo de cobrança
- Imagem
- Destaque (sim/não)

### Gerenciar Pedidos

- Visualizar todos os pedidos
- Alterar status dos pedidos
- Ver detalhes de pagamento
- Filtrar por status

---

## Requisitos Funcionais

### RF01 - Autenticação

- O sistema deve permitir login com email e senha
- O sistema deve permitir login com conta Google
- O sistema deve permitir cadastro de novos usuários
- O sistema deve permitir recuperação de senha por email

### RF02 - Gestão de Produtos

- O sistema deve permitir listar produtos
- O sistema deve permitir filtrar produtos por preço
- O sistema deve permitir buscar produtos por nome
- O sistema deve permitir marcar produtos como destaque

### RF03 - Gestão de Serviços

- O sistema deve permitir listar serviços
- O sistema deve permitir filtrar serviços por tipo
- O sistema deve permitir buscar serviços por nome
- O sistema deve permitir marcar serviços como destaque

### RF04 - Compras

- O sistema deve permitir comprar produtos
- O sistema deve permitir contratar serviços
- O sistema deve suportar pagamento via PIX
- O sistema deve suportar pagamento via Cartão de Débito
- O sistema deve suportar pagamento via Cartão de Crédito

### RF05 - Pedidos

- O sistema deve registrar todos os pedidos
- O sistema deve permitir visualizar histórico de pedidos
- O sistema deve permitir acompanhar status dos pedidos
- O sistema deve calcular valor total dos pedidos

### RF06 - Painel Administrativo

- O sistema deve exibir dashboard com estatísticas
- O sistema deve permitir visualizar clientes cadastrados
- O sistema deve exibir histórico de pagamentos
- O sistema deve exibir gráfico de projeção de lucro

### RF07 - Banner Rotativo

- O sistema deve exibir banner rotativo na página inicial
- O sistema deve incluir apenas itens marcados como destaque
- O sistema deve rotacionar banners automaticamente

---

## Requisitos Não Funcionais

### RNF01 - Usabilidade

- A interface deve ser intuitiva e fácil de usar
- A aplicação deve ser responsiva (mobile-first)
- A navegação deve ser similar a apps populares (iFood, Amazon)

### RNF02 - Performance

- As páginas devem carregar em menos de 3 segundos
- A busca deve retornar resultados em tempo real
- O sistema deve suportar paginação para grandes volumes

### RNF03 - Segurança

- Senhas devem ser armazenadas com hash bcrypt
- A comunicação deve usar HTTPS
- Autenticação deve usar tokens JWT
- O sistema deve validar todas as entradas
- O sistema deve prevenir SQL Injection e XSS

### RNF04 - Disponibilidade

- A aplicação deve funcionar 24/7
- O sistema deve ter funcionalidade offline (PWA)
- O service worker deve cachear recursos estáticos

### RNF05 - Compatibilidade

- Deve funcionar em navegadores modernos
- Deve ser instalável em Android
- Deve ser instalável em iOS
- Deve funcionar em diferentes tamanhos de tela

### RNF06 - Manutenibilidade

- Código deve ser organizado e documentado
- Deve usar padrões de codificação consistentes
- Deve separar frontend e backend

### RNF07 - Escalabilidade

- Banco de dados deve suportar crescimento
- API deve suportar múltiplas requisições simultâneas
- Sistema deve usar paginação para grandes datasets

---

## Suporte e Ajuda

Para dúvidas ou problemas:

1. Consulte este manual
2. Verifique o wizard de instalação
3. Entre em contato com o suporte técnico

**Boas vendas!** 🎉
