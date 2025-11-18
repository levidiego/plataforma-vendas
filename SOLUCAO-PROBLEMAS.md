# Solução de Problemas - Erro de JSON

## Problema Atual

**Erro:** "Failed to execute 'json' on 'Response': Unexpected end of JSON input"

Isso significa que a API está retornando HTML (página de erro) ao invés de JSON.

## Passo a Passo para Resolver

### 1. Execute o Diagnóstico

Abra no navegador: `http://seu-dominio.com/diagnostico.html`

Clique em "Executar Todos os Testes" e veja qual teste falha.

### 2. Verifique a Estrutura de Arquivos no Servidor

Os arquivos devem estar assim no **public_html**:

```
public_html/
├── index.html
├── cadastro.html
├── recuperar-senha.html
├── diagnostico.html
├── manifest.json
├── service-worker.js
├── app/
│   ├── inicio.html
│   ├── busca.html
│   ├── pedidos.html
│   ├── servicos.html
│   └── conta.html
├── admin/
│   ├── dashboard.html
│   └── clientes.html
├── css/
│   └── style.css
├── js/
│   ├── app.js
│   └── auth.js
└── backend/
    ├── api/
    │   ├── test.php
    │   ├── test-db.php
    │   ├── auth/
    │   │   ├── login.php
    │   │   ├── cadastro.php
    │   │   └── recuperar-senha.php
    │   ├── produtos/
    │   ├── servicos/
    │   ├── pedidos/
    │   ├── usuarios/
    │   └── admin/
    ├── config/
    │   ├── database.php
    │   └── config.php
    └── classes/
        ├── JWT.php
        └── Response.php
```

### 3. Checklist de Verificação

- [ ] **Schema SQL foi importado?**
  - Vá no phpMyAdmin
  - Selecione o banco `lmhosped_plataforma_venda`
  - Verifique se existem as tabelas: usuarios, produtos, servicos, pedidos, etc.

- [ ] **Credenciais do banco estão corretas?**
  - Abra `backend/config/database.php`
  - Verifique:
    - `db_name`: lmhosped_plataforma_venda ✅
    - `username`: lmhosped_admin_vendas ✅
    - `password`: Levi@Vendas25 ✅

- [ ] **Permissões dos arquivos:**
  - Arquivos .php devem ter permissão 644
  - Pastas devem ter permissão 755

### 4. Teste Manual da API

#### Teste 1: API básica

Acesse no navegador:
```
http://seu-dominio.com/backend/api/test.php
```

**Deve retornar:**
```json
{
  "success": true,
  "message": "API está funcionando!",
  "php_version": "8.4.14",
  "timestamp": "2025-11-08 21:30:00"
}
```

Se retornar erro 404: arquivos não foram enviados corretamente
Se retornar HTML: há um erro de PHP

#### Teste 2: Conexão com Banco

Acesse:
```
http://seu-dominio.com/backend/api/test-db.php
```

**Deve retornar:**
```json
{
  "success": true,
  "message": "Conexão com banco de dados OK!",
  "total_usuarios": 1
}
```

Se retornar erro: problema nas credenciais ou schema não importado

#### Teste 3: Login

Use uma ferramenta como Postman ou curl:

```bash
curl -X POST http://seu-dominio.com/backend/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@plataforma.com","senha":"admin123"}'
```

**Deve retornar:**
```json
{
  "success": true,
  "message": "Login realizado com sucesso",
  "data": {
    "token": "...",
    "usuario": {
      "id": 1,
      "nome": "Administrador",
      "email": "admin@plataforma.com",
      "tipo": "admin"
    }
  }
}
```

### 5. Problemas Comuns e Soluções

#### Erro: "Erro ao conectar com o banco de dados"

**Solução:**
1. Verifique se o banco foi criado no cPanel
2. Verifique se o usuário foi criado
3. Verifique se o usuário foi associado ao banco com todos privilégios
4. Confirme as credenciais em `backend/config/database.php`

#### Erro: "Table 'usuarios' doesn't exist"

**Solução:**
1. Vá no phpMyAdmin
2. Selecione o banco `lmhosped_plataforma_venda`
3. Clique em "Importar"
4. Envie o arquivo `database/schema.sql`
5. Execute

#### Erro 404 nas APIs

**Solução:**
1. Verifique se a pasta `backend` está no lugar correto
2. Verifique se há arquivo `.htaccess` bloqueando acesso
3. Teste acessar diretamente: `http://dominio.com/backend/api/test.php`

#### CORS Error (navegador bloqueia requisições)

**Solução:**
O arquivo `backend/config/config.php` já tem headers CORS, mas se necessário, adicione no `.htaccess`:

```apache
Header set Access-Control-Allow-Origin "*"
Header set Access-Control-Allow-Methods "GET, POST, PUT, DELETE, OPTIONS"
Header set Access-Control-Allow-Headers "Content-Type, Authorization"
```

#### Página em branco (tela branca)

**Solução:**
1. Ative display_errors temporariamente em `backend/config/config.php`:
```php
define('DEBUG_MODE', true);
```

2. Verifique os logs de erro do PHP no cPanel
3. Procure por erros de sintaxe ou classes não encontradas

### 6. Verificar Logs de Erro

No cPanel:
1. Vá em "Metrics" → "Errors"
2. Ou acesse os logs em `/home/lmhosped/public_html/error_log`

Procure por erros recentes relacionados ao PHP.

### 7. Se nada funcionar

#### Opção A: Reimportar tudo

1. Delete todos os arquivos do public_html
2. Delete o banco de dados
3. Recrie o banco e usuário
4. Faça upload novamente de todos os arquivos
5. Importe o schema.sql
6. Configure database.php

#### Opção B: Testar localmente

1. Instale XAMPP ou similar
2. Coloque os arquivos em htdocs
3. Crie o banco local
4. Importe o schema
5. Configure para localhost
6. Teste localmente primeiro

## Informações de Contato de Suporte

Se após todos os testes ainda não funcionar, colete:

1. Screenshot dos resultados do diagnostico.html
2. Resultado do teste manual test.php
3. Resultado do teste manual test-db.php
4. Últimas linhas do error_log

E entre em contato com o suporte técnico.

---

**Última atualização:** 08/11/2025
