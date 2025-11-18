# 🚀 Instruções Rápidas - Correção PHP 5.6

## ⚠️ Problema Identificado

Seu servidor usa **PHP 5.6.40** (versão antiga). O código foi atualizado para compatibilidade.

## ✅ Arquivos Corrigidos

Os seguintes arquivos foram atualizados para PHP 5.6:

1. `backend/classes/JWT.php` - Sintaxe de array corrigida
2. `backend/api/auth/login.php` - Versão compatível
3. `backend/api/auth/cadastro.php` - Versão compatível
4. `backend/config/database.php` - Credenciais configuradas

## 📋 Checklist de Instalação

### Passo 1: Upload dos Arquivos Atualizados

Faça upload dos seguintes arquivos para o servidor:

```
✅ backend/config/database.php (credenciais atualizadas)
✅ backend/classes/JWT.php (sintaxe corrigida)
✅ backend/api/auth/login.php (compatível PHP 5.6)
✅ backend/api/auth/cadastro.php (compatível PHP 5.6)
✅ backend/api/resetar-senha-admin.php (NOVO)
✅ backend/api/verificar-compatibilidade.php (NOVO)
✅ frontend/diagnostico.html (atualizado)
```

### Passo 2: Resetar Senha do Admin

1. Acesse: `http://seu-dominio.com/backend/api/resetar-senha-admin.php`
2. A senha será resetada para: **admin123**
3. **IMPORTANTE:** Delete este arquivo após usar!

### Passo 3: Testar Novamente

1. Acesse: `http://seu-dominio.com/diagnostico.html`
2. Clique em "Executar Todos os Testes"
3. Todos os 4 testes devem passar ✅

### Passo 4: Fazer Login

1. Acesse: `http://seu-dominio.com/index.html`
2. Use as credenciais:
   - **Email:** admin@plataforma.com
   - **Senha:** admin123

## 🔍 Verificações Adicionais

### Verificar Compatibilidade do PHP

Acesse: `http://seu-dominio.com/backend/api/verificar-compatibilidade.php`

Deve mostrar:
- ✅ Versão do PHP
- ✅ Extensões instaladas
- ✅ Funções disponíveis
- ⚠️ Avisos sobre versão antiga

## ❓ Se Ainda Não Funcionar

### 1. Erro "Email ou senha incorretos"

**Solução:**
- Execute: `http://seu-dominio.com/backend/api/resetar-senha-admin.php`
- Isso regerará o hash da senha compatível com PHP 5.6

### 2. Erro 500 no Cadastro

**Solução:**
- Verifique se o arquivo `backend/api/auth/cadastro.php` foi substituído
- Acesse `verificar-compatibilidade.php` para ver se há erros de sintaxe

### 3. Erro de Conexão com Banco

**Solução:**
- Verifique `backend/config/database.php`:
  ```php
  private $db_name = "lmhosped_plataforma_venda";
  private $username = "lmhosped_admin_vendas";
  private $password = "Levi@Vendas25";
  ```

### 4. Tabelas não existem

**Solução:**
- Vá no phpMyAdmin
- Importe novamente o arquivo `database/schema.sql`

## 🎯 Resultado Esperado

Após seguir todos os passos, o diagnóstico deve mostrar:

```
✅ Teste 1: API Funcionando!
✅ Teste 2: Banco de Dados Conectado!
✅ Teste 3: Endpoint de cadastro funcionando!
✅ Teste 4: Login funcionando!
```

## ⚡ Recomendação Importante

**PHP 5.6 foi descontinuado em 2018!** É altamente recomendado:

1. Contatar a hospedagem Homehost
2. Solicitar atualização para PHP 7.4 ou 8.0+
3. Isso melhorará:
   - Segurança
   - Performance
   - Compatibilidade futura

### Como Solicitar Atualização no cPanel

1. Acesse o cPanel
2. Procure por "Select PHP Version" ou "MultiPHP Manager"
3. Selecione PHP 7.4 ou superior
4. Clique em "Apply"

## 📞 Suporte

Se após todos os testes ainda houver problemas:

1. Tire screenshot do `diagnostico.html`
2. Tire screenshot do `verificar-compatibilidade.php`
3. Verifique os logs de erro no cPanel
4. Entre em contato com o desenvolvedor

---

**Última atualização:** 09/11/2025 - Compatibilidade PHP 5.6
