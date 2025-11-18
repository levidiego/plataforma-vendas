# 📸 Guia: Sistema de Upload de Imagens

## Sistema Implementado

Sistema completo de upload de imagens para **Produtos** e **Serviços** no painel administrativo.

✅ **Funcionalidades Implementadas:**
- Upload direto de arquivos de imagem
- Drag & Drop (arrastar e soltar)
- Preview em tempo real
- Barra de progresso do upload
- Redimensionamento automático de imagens grandes
- Validação de tipo e tamanho
- Nomenclatura única para evitar conflitos
- Proteção de segurança no diretório de uploads

---

## 📋 Arquivos Criados

### **Backend - API:**
```
backend/api/upload/
└── imagem.php  ✅ NOVO - API de upload de imagens
```

### **Frontend - Estrutura:**
```
frontend/uploads/
├── .htaccess           ✅ NOVO - Proteção de segurança
├── index.php          ✅ NOVO - Prevenir listagem
└── imagens/
    ├── index.php      ✅ NOVO - Prevenir listagem
    └── .gitkeep       ✅ NOVO - Manter diretório no Git
```

### **Frontend - Páginas Atualizadas:**
```
frontend/admin/
├── produtos.html  ✅ ATUALIZADO - Upload integrado
└── servicos.html  ✅ ATUALIZADO - Upload integrado
```

---

## 🎯 Como Usar

### **Upload de Imagem para Produtos/Serviços:**

1. **Acesse a página de gestão:**
   - Produtos: `/admin/produtos.html`
   - Serviços: `/admin/servicos.html`

2. **Clique em "Novo Produto" ou "Novo Serviço"**

3. **Faça upload da imagem de 3 formas:**

   **Opção A - Clique para selecionar:**
   - Clique na área de upload
   - Selecione a imagem do seu computador
   - Aguarde o upload completar

   **Opção B - Drag & Drop:**
   - Arraste uma imagem do seu computador
   - Solte sobre a área de upload
   - Aguarde o upload completar

   **Opção C - URL:**
   - Insira a URL de uma imagem externa
   - No campo "Ou insira URL da imagem"

4. **Preview e confirmação:**
   - A imagem aparecerá em preview
   - Barra de progresso mostrará o andamento
   - Mensagem de sucesso será exibida

5. **Salve o produto/serviço**

---

## 🔧 Especificações Técnicas

### **Formatos Aceitos:**
- ✅ JPEG / JPG
- ✅ PNG
- ✅ GIF
- ✅ WebP

### **Tamanho Máximo:**
- ✅ **5MB** por arquivo

### **Dimensões:**
- ✅ Imagens maiores que **1200x1200** pixels são redimensionadas automaticamente
- ✅ Proporção original é mantida
- ✅ Transparência é preservada (PNG/GIF)

### **Qualidade:**
- ✅ JPEG: 85%
- ✅ PNG: Compressão nível 8
- ✅ WebP: 85%
- ✅ GIF: Sem compressão

### **Nomenclatura:**
```
img_[uniqid]_[timestamp].[ext]

Exemplo:
img_675a3b2c1d4e5_1733875500.jpg
```

---

## 🔐 Segurança

### **Validações:**

**Backend:**
- ✅ Verifica autenticação JWT
- ✅ Apenas admins podem fazer upload
- ✅ Valida tipo MIME real do arquivo
- ✅ Valida tamanho do arquivo
- ✅ Valida extensão permitida

**Frontend:**
- ✅ Valida tipo de arquivo antes do upload
- ✅ Valida tamanho antes do upload
- ✅ Preview apenas de imagens válidas

### **Proteção do Diretório:**

**`.htaccess` configurado para:**
- ✅ Permitir acesso apenas a imagens (jpg, png, gif, webp)
- ✅ Bloquear execução de scripts PHP
- ✅ Bloquear outros tipos de arquivo perigosos
- ✅ Desabilitar listagem de diretório

**`index.php` em cada diretório:**
- ✅ Previne acesso direto ao diretório
- ✅ Retorna HTTP 403 (Forbidden)

---

## 📡 Documentação da API

### **Upload de Imagem** 🔒 Admin

```http
POST /backend/api/upload/imagem.php
Authorization: Bearer {token}
Content-Type: multipart/form-data

Body (form-data):
- imagem: [arquivo de imagem]

Response (Success):
{
  "success": true,
  "message": "Imagem enviada com sucesso",
  "data": {
    "url": "/uploads/imagens/img_675a3b2c1d4e5_1733875500.jpg",
    "nome_arquivo": "img_675a3b2c1d4e5_1733875500.jpg",
    "tamanho": 245678,
    "tipo": "image/jpeg"
  }
}

Response (Error - Tipo inválido):
{
  "success": false,
  "message": "Tipo de arquivo não permitido. Use apenas JPEG, PNG, GIF ou WebP",
  "error_code": 400
}

Response (Error - Tamanho excedido):
{
  "success": false,
  "message": "Arquivo muito grande. Tamanho máximo: 5MB",
  "error_code": 400
}

Response (Error - Sem autenticação):
{
  "success": false,
  "message": "Acesso não autorizado",
  "error_code": 401
}
```

---

## 🎨 Interface do Usuário

### **Área de Upload:**
```
┌─────────────────────────────────────┐
│     [Ícone de Cloud Upload]         │
│                                     │
│  Clique ou arraste uma imagem aqui  │
│ Formatos: JPG, PNG, GIF, WebP       │
│       (máx. 5MB)                    │
└─────────────────────────────────────┘
```

### **Preview da Imagem:**
```
┌─────────────────────────────────────┐
│                                     │
│      [Preview da Imagem]            │
│                                     │
└─────────────────────────────────────┘
```

### **Barra de Progresso:**
```
┌─────────────────────────────────────┐
│ ███████████░░░░░░░░░░░░░░░░  45%   │
└─────────────────────────────────────┘
```

### **Estados Visuais:**

**Normal:**
- Borda tracejada cinza
- Fundo branco

**Hover (mouse sobre):**
- Borda verde (cor primária)
- Fundo cinza claro

**Dragging (arrastando arquivo):**
- Borda verde (cor primária)
- Fundo verde claro

**Com imagem:**
- Preview visível
- Possível substituir

---

## 🔄 Fluxo de Upload

```
1. Usuário seleciona/arrasta imagem
   ↓
2. Validação no frontend (tipo, tamanho)
   ↓
3. Preview da imagem é exibido
   ↓
4. Upload inicia automaticamente
   ↓
5. Barra de progresso atualiza em tempo real
   ↓
6. Backend recebe e valida arquivo
   ↓
7. Imagem é salva em /uploads/imagens/
   ↓
8. Se > 1200px, redimensiona
   ↓
9. Retorna URL da imagem
   ↓
10. URL é preenchida no campo automaticamente
    ↓
11. Mensagem de sucesso exibida
    ↓
12. Usuário salva produto/serviço
```

---

## 🗂️ Estrutura de Diretórios

```
frontend/uploads/
├── .htaccess              # Proteção de segurança
├── index.php             # Prevenir listagem
└── imagens/              # Imagens de produtos/serviços
    ├── index.php         # Prevenir listagem
    ├── .gitkeep          # Manter no Git
    └── img_*.jpg         # Imagens enviadas
```

**Permissões necessárias:**
- Diretório `uploads/`: **755** (rwxr-xr-x)
- Diretório `imagens/`: **755** (rwxr-xr-x)
- Arquivos `.htaccess`: **644** (rw-r--r--)
- Arquivos `index.php`: **644** (rw-r--r--)
- Imagens: **644** (rw-r--r--)

---

## 🧪 Testes

### **Testar Upload de Imagem:**

1. **Upload válido:**
   ```
   1. Acesse /admin/produtos.html
   2. Clique em "Novo Produto"
   3. Selecione uma imagem JPG (< 5MB)
   4. ✅ Verifique preview exibido
   5. ✅ Verifique barra de progresso
   6. ✅ Verifique mensagem de sucesso
   7. ✅ Verifique URL preenchida
   ```

2. **Drag & Drop:**
   ```
   1. Abra o formulário
   2. Arraste uma imagem PNG
   3. Solte sobre a área de upload
   4. ✅ Verifique que funciona igual ao clique
   ```

3. **Arquivo muito grande:**
   ```
   1. Selecione imagem > 5MB
   2. ✅ Deve exibir erro: "Imagem muito grande"
   3. ✅ Upload não deve acontecer
   ```

4. **Tipo inválido:**
   ```
   1. Tente enviar arquivo .pdf ou .txt
   2. ✅ Deve exibir erro: "Selecione apenas arquivos de imagem"
   3. ✅ Upload não deve acontecer
   ```

5. **Redimensionamento:**
   ```
   1. Envie imagem 3000x3000px
   2. ✅ Upload deve completar
   3. ✅ Imagem salva deve ter máx 1200x1200px
   4. ✅ Proporção deve estar mantida
   ```

6. **Editar produto com imagem:**
   ```
   1. Edite produto que já tem imagem
   2. ✅ Preview deve exibir imagem atual
   3. ✅ Pode substituir por nova imagem
   4. ✅ Ou pode manter a atual
   ```

---

## ⚠️ Problemas Comuns

### **"Erro ao criar diretório de upload"**
**Solução:**
```bash
# Criar diretório manualmente
mkdir -p frontend/uploads/imagens

# Dar permissões corretas
chmod 755 frontend/uploads
chmod 755 frontend/uploads/imagens
```

### **"Erro ao salvar arquivo"**
**Possíveis causas:**
- ✅ Permissões do diretório incorretas
- ✅ Espaço em disco insuficiente
- ✅ PHP upload_max_filesize ou post_max_size muito baixo

**Solução:**
```ini
# php.ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 60
memory_limit = 128M
```

### **"Unauthorized" ao fazer upload**
**Solução:**
- ✅ Verificar se está logado como admin
- ✅ Verificar se token JWT está válido
- ✅ Fazer logout e login novamente

### **Imagem não aparece no produto**
**Solução:**
- ✅ Verificar se upload completou 100%
- ✅ Verificar se URL está no campo
- ✅ Verificar se salvou o produto após upload
- ✅ Verificar caminho da imagem no navegador

### **"Failed to load resource: 403"**
**Solução:**
```bash
# Verificar .htaccess
cat frontend/uploads/.htaccess

# Se não existir, criar conforme documentação
# Verificar permissões
ls -la frontend/uploads/
```

---

## 📈 Melhorias Futuras

**Próximas implementações sugeridas:**

1. **Upload Múltiplo:**
   - Permitir envio de várias imagens de uma vez
   - Galeria de imagens para produtos
   - Seletor de imagem principal

2. **Edição de Imagem:**
   - Recorte (crop)
   - Rotação
   - Filtros básicos
   - Ajuste de brilho/contraste

3. **CDN/Cloud Storage:**
   - Integração com Amazon S3
   - Integração com Cloudinary
   - Integração com Google Cloud Storage

4. **Otimização:**
   - Geração de thumbnails
   - Versões responsivas (diferentes tamanhos)
   - Compressão automática avançada
   - Conversão para WebP automática

5. **Organização:**
   - Categorias de imagens
   - Tags/palavras-chave
   - Biblioteca de mídia centralizada
   - Reutilização de imagens

6. **Melhorias UX:**
   - Recorte antes do upload
   - Múltiplas imagens por produto
   - Reorganizar ordem das imagens (drag & drop)
   - Zoom na visualização

---

## 🌐 Compatibilidade

### **Navegadores Suportados:**
- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ✅ Opera 76+

### **Tecnologias Utilizadas:**

**Backend:**
- PHP 8.0+
- GD Library (para redimensionamento)
- FileInfo (para validação MIME)

**Frontend:**
- HTML5 File API
- Drag and Drop API
- FormData API
- XMLHttpRequest (para progress tracking)
- FileReader API (para preview)

---

## ✅ Checklist de Implementação

**Backend:**
- [x] API de upload criada
- [x] Validação de tipo MIME
- [x] Validação de tamanho
- [x] Redimensionamento automático
- [x] Nomenclatura única
- [x] Autenticação JWT
- [x] Apenas admin pode fazer upload

**Frontend:**
- [x] Área de upload com drag & drop
- [x] Preview de imagem
- [x] Barra de progresso
- [x] Validação client-side
- [x] Integrado em produtos.html
- [x] Integrado em servicos.html
- [x] Feedback visual (hover, dragging)

**Segurança:**
- [x] .htaccess configurado
- [x] Execução de scripts bloqueada
- [x] Listagem de diretório bloqueada
- [x] Validação server-side
- [x] Proteção contra uploads maliciosos

**Estrutura:**
- [x] Diretório uploads/ criado
- [x] Diretório imagens/ criado
- [x] index.php em cada diretório
- [x] .gitkeep para versionamento

---

## 🎉 Sistema Completo!

O sistema de upload de imagens está **100% funcional** e pronto para uso!

**Você pode agora:**
- ✅ Fazer upload de imagens para produtos
- ✅ Fazer upload de imagens para serviços
- ✅ Arrastar e soltar arquivos
- ✅ Ver preview em tempo real
- ✅ Acompanhar progresso do upload
- ✅ Usar imagens externas via URL
- ✅ Sistema seguro e validado

---

**Versão:** 1.0.0
**Data:** 13/11/2025
**Status:** ✅ Sistema completo e funcional
