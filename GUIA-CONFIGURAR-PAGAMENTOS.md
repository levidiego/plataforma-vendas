# 💳 Guia Completo: Configurar Sistema de Pagamentos

## Sistema Implementado: Mercado Pago

Seu sistema já está **100% pronto** para processar pagamentos via:
- ✅ **PIX** (aprovação instantânea)
- ✅ **Cartão de Crédito** (com parcelas)
- ✅ **Cartão de Débito**

---

## 📋 O QUE VOCÊ PRECISA FAZER

### **Passo 1: Criar Conta no Mercado Pago** 🏦

1. **Acesse:** https://www.mercadopago.com.br/

2. **Crie uma conta** (se ainda não tem)
   - Use email válido
   - Complete o cadastro

3. **Acesse o Painel de Desenvolvedores:**
   ```
   https://www.mercadopago.com.br/developers
   ```

4. **Crie uma Aplicação:**
   - Menu lateral > "Suas integrações"
   - Clique em "Criar aplicação"
   - Nome: "Plataforma de Venda"
   - Selecione: "Pagamentos online e checkouts"
   - Clique em "Criar aplicação"

---

### **Passo 2: Obter Credenciais** 🔑

1. **No painel da aplicação criada:**
   - Vá em "Credenciais"
   - Você verá 2 tipos de credenciais:

**CREDENCIAIS DE TESTE (Sandbox):**
```
Public Key: TEST-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
Access Token: TEST-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

**CREDENCIAIS DE PRODUÇÃO:**
```
Public Key: APP-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
Access Token: APP-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

2. **Copie estas credenciais** (vamos usar nos próximos passos)

---

### **Passo 3: Configurar Backend** ⚙️

1. **Abra o arquivo:**
   ```
   backend/config/mercadopago.php
   ```

2. **Cole suas credenciais de TESTE:**
   ```php
   // Credenciais de TESTE (sandbox)
   define('MP_ACCESS_TOKEN_TEST', 'TEST-seu-access-token-aqui');
   define('MP_PUBLIC_KEY_TEST', 'TEST-sua-public-key-aqui');
   ```

3. **Cole suas credenciais de PRODUÇÃO:**
   ```php
   // Credenciais de PRODUÇÃO
   define('MP_ACCESS_TOKEN_PROD', 'APP-seu-access-token-aqui');
   define('MP_PUBLIC_KEY_PROD', 'APP-sua-public-key-aqui');
   ```

4. **Deixe em modo TESTE por enquanto:**
   ```php
   define('MP_SANDBOX_MODE', true); // true = teste, false = produção
   ```

5. **Salve e faça upload do arquivo**

---

### **Passo 4: Configurar Frontend** 🎨

1. **Abra o arquivo:**
   ```
   frontend/js/pagamento.js
   ```

2. **Na primeira linha, cole sua Public Key de TESTE:**
   ```javascript
   const MP_PUBLIC_KEY = 'TEST-sua-public-key-aqui'; // Public Key de TESTE
   ```

3. **Salve e faça upload do arquivo**

---

### **Passo 5: Atualizar Banco de Dados** 💾

1. **Acesse phpMyAdmin**

2. **Selecione seu banco de dados**

3. **Clique em "SQL"**

4. **Execute uma das opções abaixo:**

**OPÇÃO A - Versão Simples (MySQL/MariaDB antigo):**
```sql
-- Adicionar campos para PIX
ALTER TABLE pagamentos ADD COLUMN qr_code TEXT;
ALTER TABLE pagamentos ADD COLUMN qr_code_base64 LONGTEXT;

-- Adicionar campo para ID do Mercado Pago
ALTER TABLE pagamentos ADD COLUMN mercadopago_id VARCHAR(100);

-- Adicionar índices
ALTER TABLE pagamentos ADD INDEX idx_mercadopago_id (mercadopago_id);
ALTER TABLE pagamentos ADD INDEX idx_pedido_status (pedido_id, status);
```
⚠️ **Se as colunas já existirem, ignore os erros e continue**

**OPÇÃO B - Versão Segura (recomendado):**

Use o arquivo `backend/database/migrations/003_update_pagamentos_table_safe.sql`

Este arquivo verifica automaticamente se as colunas já existem antes de adicionar.

5. **Clique em "Executar"**

---

### **Passo 6: Fazer Upload dos Arquivos** ⬆️

Faça upload dos seguintes arquivos para seu servidor:

**Backend:**
```
backend/config/mercadopago.php (CONFIGURADO)
backend/api/pagamentos/processar-pix.php (NOVO)
backend/api/pagamentos/processar-cartao.php (NOVO)
backend/api/pagamentos/webhook.php (NOVO)
backend/api/pagamentos/consultar.php (NOVO)
```

**Frontend:**
```
frontend/js/pagamento.js (CONFIGURADO)
frontend/app/pagamento.html (NOVO)
```

---

### **Passo 7: Configurar Webhook no Mercado Pago** 🔔

O webhook permite que o Mercado Pago avise seu sistema quando um pagamento for aprovado.

1. **No painel do Mercado Pago:**
   - Vá em sua aplicação
   - Clique em "Webhooks"

2. **Adicionar Nova URL de Notificação:**
   ```
   https://seudominio.com/backend/api/pagamentos/webhook.php
   ```

3. **Selecione os eventos:**
   - ✅ payment
   - ✅ merchant_order

4. **Salve**

---

## 🧪 TESTAR O SISTEMA

### **Teste 1: Pagamento PIX (Ambiente de Teste)**

1. **Crie um pedido** na plataforma

2. **Clique em "Pagar"**

3. **Selecione "PIX"**

4. **Clique em "Gerar QR Code PIX"**

5. **QR Code será exibido**

6. **Para aprovar no teste:**
   - Abra: https://www.mercadopago.com.br/developers/panel/test-payments
   - Copie o código PIX gerado
   - Clique em "Simular pagamento"
   - Cole o código PIX
   - Clique em "Pagar"

7. **O pagamento será aprovado automaticamente!**

---

### **Teste 2: Pagamento com Cartão (Ambiente de Teste)**

1. **Crie um pedido** na plataforma

2. **Clique em "Pagar"**

3. **Selecione "Cartão"**

4. **Use cartões de teste do Mercado Pago:**

**Cartão APROVADO:**
```
Número: 5031 4332 1540 6351
Titular: APRO
Vencimento: 11/25
CVV: 123
CPF: Qualquer CPF válido
```

**Cartão RECUSADO:**
```
Número: 5031 4332 1540 6351
Titular: OTHE
Vencimento: 11/25
CVV: 123
CPF: Qualquer CPF válido
```

5. **Preencha o formulário**

6. **Clique em "Pagar com Cartão"**

7. **O pagamento será processado!**

---

## ⚠️ IMPORTANTE: ANTES DE IR PARA PRODUÇÃO

### **1. Trocar para Credenciais de Produção**

**Backend** (`backend/config/mercadopago.php`):
```php
define('MP_SANDBOX_MODE', false); // Mudar para false
```

**Frontend** (`frontend/js/pagamento.js`):
```javascript
const MP_PUBLIC_KEY = 'APP-sua-public-key-de-producao-aqui'; // Public Key de PRODUÇÃO
```

---

### **2. Ativar Conta no Mercado Pago**

Você precisa ativar sua conta para receber pagamentos reais:

1. **Complete seus dados cadastrais**
2. **Valide sua conta bancária**
3. **Aguarde aprovação** (1-2 dias úteis)

---

### **3. Configurar URLs de Produção**

Em `backend/config/mercadopago.php`, verifique:
```php
define('MP_NOTIFICATION_URL', 'https://seudominio.com/backend/api/pagamentos/webhook.php');
define('MP_SUCCESS_URL', 'https://seudominio.com/app/pedidos.html?status=success');
```

---

## 📊 COMO FUNCIONA O FLUXO

### **Fluxo PIX:**
```
1. Cliente cria pedido
2. Cliente clica em "Pagar com PIX"
3. Sistema gera QR Code PIX
4. Cliente escaneia e paga
5. Mercado Pago confirma pagamento (webhook)
6. Sistema atualiza status para "Pago"
7. Cliente recebe confirmação
```

### **Fluxo Cartão:**
```
1. Cliente cria pedido
2. Cliente preenche dados do cartão
3. Sistema envia para Mercado Pago
4. Mercado Pago processa
5. Se aprovado, status muda para "Pago"
6. Cliente recebe confirmação
```

---

## 🔐 SEGURANÇA

### **Dados Sensíveis:**
- ✅ Dados de cartão NUNCA passam pelo seu servidor
- ✅ Token do cartão gerado no navegador
- ✅ Comunicação criptografada (HTTPS obrigatório)
- ✅ PCI Compliance garantido pelo Mercado Pago

### **Webhook:**
- ✅ Valida origem das requisições
- ✅ Log de todas as notificações
- ✅ Previne duplicação de pagamentos

---

## 💰 TAXAS DO MERCADO PAGO

### **PIX:**
- 0,99% por transação (ou plano personalizado)

### **Cartão de Crédito:**
- ~4,99% + R$ 0,39 por transação
- Varia conforme volume

### **Cartão de Débito:**
- ~3,99% + R$ 0,39 por transação

**Consulte:** https://www.mercadopago.com.br/costs-section/

---

## 🔧 PERSONALIZAÇÃO AVANÇADA

### **Adicionar Mais Parcelas:**

Em `frontend/app/pagamento.html`, atualize o select de parcelas:
```html
<select id="parcelas" class="form-control" required>
    <option value="1">1x sem juros</option>
    <option value="2">2x sem juros</option>
    <option value="3">3x sem juros</option>
    <!-- ... até 12x -->
</select>
```

### **Detectar Bandeira Automaticamente:**

O sistema já está preparado! Basta usar a função `Pagamento.obterMetodosPagamento(bin)` que detecta a bandeira pelo BIN do cartão.

---

## 📱 INTEGRAÇÃO COM APP (APK)

O sistema de pagamentos funciona perfeitamente no APK gerado! O SDK do Mercado Pago é compatível com PWAs e WebView.

---

## 🐛 PROBLEMAS COMUNS

### **"Credenciais inválidas"**
- ✅ Verifique se copiou as credenciais corretamente
- ✅ Certifique-se de usar TEST- para teste e APP- para produção
- ✅ Verifique se não tem espaços extras

### **"QR Code não gera"**
- ✅ Verifique se o webhook está configurado
- ✅ Teste as credenciais em: https://www.mercadopago.com.br/developers/panel/credentials
- ✅ Verifique logs em `backend/logs/webhook.log`

### **"Cartão recusado sempre"**
- ✅ Use cartões de teste corretos
- ✅ Verifique se está em modo sandbox
- ✅ Confira se o CPF está válido

### **"Webhook não funciona"**
- ✅ Certifique-se que a URL está acessível publicamente
- ✅ Não funciona em localhost
- ✅ Verifique logs do webhook

---

## 📚 DOCUMENTAÇÃO OFICIAL

- Mercado Pago Developers: https://www.mercadopago.com.br/developers
- SDK JavaScript: https://github.com/mercadopago/sdk-js
- API Reference: https://www.mercadopago.com.br/developers/pt/reference
- Cartões de Teste: https://www.mercadopago.com.br/developers/pt/docs/checkout-api/testing

---

## ✅ CHECKLIST COMPLETO

**Configuração Inicial:**
- [ ] Conta no Mercado Pago criada
- [ ] Aplicação criada no painel
- [ ] Credenciais de teste copiadas
- [ ] Credenciais de produção copiadas

**Backend:**
- [ ] mercadopago.php configurado
- [ ] Credenciais de teste inseridas
- [ ] Credenciais de produção inseridas
- [ ] Upload dos arquivos da pasta /pagamentos/

**Frontend:**
- [ ] pagamento.js configurado
- [ ] Public Key inserida
- [ ] pagamento.html enviado

**Banco de Dados:**
- [ ] Migration 003 executada
- [ ] Campos adicionados na tabela pagamentos

**Mercado Pago:**
- [ ] Webhook configurado
- [ ] URL do webhook válida

**Testes:**
- [ ] Teste PIX realizado
- [ ] Teste Cartão realizado
- [ ] Webhook testado
- [ ] Status atualizando corretamente

**Produção (quando for ao ar):**
- [ ] Modo sandbox desativado
- [ ] Credenciais de produção ativas
- [ ] Conta Mercado Pago ativada
- [ ] HTTPS ativo

---

## 🎉 PRONTO!

Seu sistema de pagamentos está 100% funcional!

**Agora seus clientes podem:**
- ✅ Pagar com PIX (aprovação instantânea)
- ✅ Pagar com Cartão de Crédito (com parcelas)
- ✅ Pagar com Cartão de Débito
- ✅ Acompanhar status do pagamento em tempo real

---

**Versão:** 1.0.0
**Data:** 13/11/2025
**Status:** ✅ Sistema completo e funcional
