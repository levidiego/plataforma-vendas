# Wizard de Instalação - Plataforma de Venda

## Requisitos do Servidor

- **PHP:** 8.0 ou superior
- **MySQL:** 8.0 ou superior
- **Extensões PHP necessárias:**
  - mysqli
  - pdo_mysql
  - mbstring
  - curl
  - json
  - openssl

## Passo 1: Upload dos Arquivos

1. Acesse o cPanel da sua hospedagem (Homehost)
2. Abra o **Gerenciador de Arquivos**
3. Navegue até o diretório `public_html`
4. Faça upload de todos os arquivos do projeto:
   - Pasta `frontend` → raiz do public_html
   - Pasta `backend` → raiz do public_html

## Passo 2: Criar Banco de Dados

1. No cPanel, acesse **MySQL® Databases**
2. Crie um novo banco de dados:
   - Nome sugerido: `plataforma_venda`  /* lmhosped_plataforma_venda */
3. Crie um usuário MySQL:
   - Nome de usuário: escolha um nome   /* lmhosped_admin_vendas */
   - Senha: escolha uma senha forte     /* Levi@Vendas25 */
4. Adicione o usuário ao banco de dados com todos os privilégios

## Passo 3: Importar Schema do Banco

1. No cPanel, acesse **phpMyAdmin**
2. Selecione o banco de dados criado
3. Clique na aba **Importar**
4. Selecione o arquivo `database/schema.sql`
5. Clique em **Executar**

## Passo 4: Configurar Conexão com Banco de Dados

1. Abra o arquivo `backend/config/database.php`
2. Edite as seguintes linhas com suas credenciais:

```php
private $host = "localhost";
private $db_name = "SEU_BANCO_DE_DADOS";
private $username = "SEU_USUARIO";
private $password = "SUA_SENHA";
```

## Passo 5: Configurar Variáveis da Aplicação

1. Abra o arquivo `backend/config/config.php`
2. Altere as seguintes configurações:

```php
define('BASE_URL', 'https://seu-dominio.com');
define('JWT_SECRET_KEY', 'GERE_UMA_CHAVE_SECRETA_ALEATORIA_AQUI');
define('DEBUG_MODE', false); // SEMPRE false em produção
```

**Importante:** Gere uma chave JWT segura. Use um gerador online ou execute:
```bash
php -r "echo bin2hex(random_bytes(32));"
```

## Passo 6: Configurar Permissões

1. No Gerenciador de Arquivos do cPanel
2. Defina permissões adequadas:
   - Diretório `backend/uploads/`: 755
   - Arquivo `.htaccess`: 644
   - Outros arquivos PHP: 644

## Passo 7: Testar a Instalação

1. Acesse `https://seu-dominio.com/index.html`
2. Você deve ver a tela de login
3. Use as credenciais padrão do admin:
   - **Email:** admin@plataforma.com
   - **Senha:** admin123

**IMPORTANTE:** Altere a senha do admin após o primeiro login!

## Passo 8: Configurar SSL (HTTPS)

1. No cPanel, acesse **SSL/TLS Status**
2. Ative o certificado SSL gratuito (Let's Encrypt)
3. Force HTTPS criando/editando `.htaccess` no public_html:

```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

## Passo 9: Configurar Service Worker (PWA)

1. Edite `frontend/service-worker.js`
2. Atualize a lista de URLs para cache com seu domínio
3. Teste a instalação do PWA em um dispositivo móvel

## Solução de Problemas

### Erro: "Erro ao conectar com o banco de dados"
- Verifique as credenciais em `backend/config/database.php`
- Confirme que o usuário tem privilégios no banco

### Erro: "Token inválido" ou "Não autorizado"
- Limpe o cache do navegador
- Verifique se JWT_SECRET_KEY está configurado
- Verifique se o header Authorization está sendo enviado

### Erro 500 (Internal Server Error)
- Ative DEBUG_MODE temporariamente
- Verifique os logs de erro do PHP no cPanel
- Confirme que todas as extensões PHP estão instaladas

### PWA não instala no celular
- Verifique se o site está em HTTPS
- Confirme que o arquivo `manifest.json` está acessível
- Verifique se o `service-worker.js` está registrado

## Próximos Passos

Após a instalação bem-sucedida:

1. Altere a senha do administrador
2. Configure o envio de emails (SMTP)
3. Cadastre produtos e serviços
4. Configure gateway de pagamento
5. Teste todas as funcionalidades

## Suporte

Para problemas não resolvidos:
- Verifique os logs de erro no cPanel
- Consulte o manual de usuário
- Entre em contato com o suporte técnico
