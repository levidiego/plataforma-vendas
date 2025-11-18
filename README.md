# Plataforma de Venda

Aplicação web progressiva (PWA) para dispositivos móveis focada em vendas de produtos e serviços.

## Visão Geral

Plataforma completa de e-commerce com:

- **Frontend:** PWA com HTML5, CSS3 e JavaScript vanilla
- **Backend:** API REST em PHP 8.4
- **Banco de Dados:** MySQL 8.0
- **Hospedagem:** cPanel (Homehost)

## Características Principais

### Para Consumidores

- Autenticação (email/senha + Google OAuth)
- Navegação intuitiva (Início, Busca, Pedidos, Serviços, Conta)
- Banner rotativo com destaques
- Busca dinâmica com filtros
- Múltiplas formas de pagamento (PIX, Débito, Crédito)
- Histórico de compras e serviços
- Instalável como app mobile

### Para Administradores

- Dashboard com estatísticas
- Gestão de clientes
- Gestão de produtos e serviços
- Visualização de pedidos
- Gráfico de projeção de lucro

## Estrutura do Projeto

```
plataforma-de-venda/
├── frontend/                 # Interface do usuário (PWA)
│   ├── index.html           # Login
│   ├── cadastro.html        # Cadastro
│   ├── recuperar-senha.html # Recuperação de senha
│   ├── app/                 # Aplicação principal
│   │   ├── inicio.html      # Tela inicial
│   │   ├── busca.html       # Busca de produtos/serviços
│   │   ├── pedidos.html     # Meus pedidos
│   │   ├── servicos.html    # Meus serviços
│   │   └── conta.html       # Perfil do usuário
│   ├── admin/               # Painel administrativo
│   │   ├── dashboard.html   # Dashboard
│   │   └── clientes.html    # Gestão de clientes
│   ├── css/
│   │   └── style.css        # Estilos principais
│   ├── js/
│   │   ├── app.js           # Funções globais
│   │   └── auth.js          # Autenticação
│   ├── manifest.json        # Manifesto PWA
│   └── service-worker.js    # Service Worker
│
├── backend/                  # API REST PHP
│   ├── api/
│   │   ├── auth/            # Autenticação
│   │   ├── produtos/        # Produtos
│   │   ├── servicos/        # Serviços
│   │   ├── pedidos/         # Pedidos
│   │   └── admin/           # Admin
│   ├── config/
│   │   ├── database.php     # Conexão DB
│   │   └── config.php       # Configurações
│   ├── classes/
│   │   ├── JWT.php          # Gestão de tokens
│   │   └── Response.php     # Respostas padronizadas
│   └── .htaccess            # Segurança
│
├── database/
│   └── schema.sql           # Schema do banco
│
├── instrucoes/
│   ├── wizard-instalacao.md # Guia de instalação
│   └── manual-usuario.md    # Manual completo
│
└── README.md                # Este arquivo
```

## Requisitos do Servidor

- PHP 8.0+
- MySQL 8.0+
- Extensões PHP: mysqli, pdo_mysql, mbstring, curl, json, openssl
- Servidor web: Apache com mod_rewrite
- HTTPS (SSL/TLS)

## Instalação

Consulte o arquivo [instrucoes/wizard-instalacao.md](instrucoes/wizard-instalacao.md) para instruções detalhadas.

### Resumo Rápido

1. Upload dos arquivos para o servidor
2. Criar banco de dados MySQL
3. Importar `database/schema.sql`
4. Configurar `backend/config/database.php`
5. Configurar `backend/config/config.php`
6. Acessar a aplicação

## Uso

Consulte o [instrucoes/manual-usuario.md](instrucoes/manual-usuario.md) para o manual completo.

### Credenciais Padrão (Admin)

- **Email:** admin@plataforma.com
- **Senha:** admin123

**IMPORTANTE:** Altere a senha após o primeiro acesso!

## Tecnologias Utilizadas

### Frontend

- HTML5
- CSS3 (Flexbox, Grid, Variables)
- JavaScript (ES6+)
- PWA (Progressive Web App)
- Service Worker
- Fetch API

### Backend

- PHP 8.4
- PDO (MySQL)
- JWT (JSON Web Tokens)
- RESTful API

### Banco de Dados

- MySQL 8.0
- Relacionamentos com Foreign Keys
- Índices para performance

## Segurança

- Senhas com hash bcrypt
- Autenticação JWT
- Proteção contra SQL Injection
- Proteção contra XSS
- HTTPS obrigatório
- Validação de entrada
- .htaccess com regras de segurança

## Performance

- Service Worker para cache
- Paginação de resultados
- Índices no banco de dados
- Compressão de assets
- Lazy loading de imagens

## PWA - Progressive Web App

A aplicação pode ser instalada como um app nativo:

### Android

1. Abra no Chrome
2. Menu → Adicionar à tela inicial
3. App instalado!

### iOS

1. Abra no Safari
2. Compartilhar → Adicionar à Tela de Início
3. App instalado!

## API Endpoints

### Autenticação

- `POST /backend/api/auth/login.php` - Login
- `POST /backend/api/auth/cadastro.php` - Cadastro
- `POST /backend/api/auth/recuperar-senha.php` - Recuperar senha

### Produtos

- `GET /backend/api/produtos/listar.php` - Listar produtos
- `GET /backend/api/produtos/detalhes.php?id={id}` - Detalhes do produto

### Serviços

- `GET /backend/api/servicos/listar.php` - Listar serviços

### Admin (requer autenticação admin)

- `GET /backend/api/admin/dashboard.php` - Estatísticas
- `GET /backend/api/admin/clientes.php` - Listar clientes

## Desenvolvimento Futuro

Funcionalidades planejadas para próximas versões:

- [ ] Integração completa com gateway de pagamento
- [ ] Notificações push
- [ ] Chat de suporte
- [ ] Sistema de avaliações
- [ ] Cupons de desconto
- [ ] Programa de fidelidade
- [ ] Integração com redes sociais
- [ ] Relatórios avançados
- [ ] Exportação de dados

## Suporte

Para dúvidas ou problemas:

1. Consulte o manual do usuário
2. Verifique o wizard de instalação
3. Entre em contato com o suporte técnico

## Licença

Todos os direitos reservados © 2025

---

**Desenvolvido com ❤️ para facilitar suas vendas online!**
