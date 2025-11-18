# 🎨 Guia de Ícones - Plataforma de Venda

## Biblioteca Integrada

A plataforma usa **Font Awesome 6.4.2** - a biblioteca de ícones mais popular do mundo.

- ✅ **2000+ ícones** disponíveis
- ✅ Design moderno e profissional
- ✅ Totalmente gratuito
- ✅ Compatível com todos navegadores

## Visualizar Todos os Ícones

Acesse a galeria completa:
```
http://seu-dominio.com/icones-demo.html
```

Ou visite: https://fontawesome.com/icons

## Como Usar

### 1. Adicionar nas Páginas

Em cada página HTML, adicione no `<head>`:

```html
<link rel="stylesheet" href="/css/icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
```

### 2. Usar Ícones no HTML

Sintaxe básica:
```html
<i class="fa-solid fa-house"></i>
<i class="fa-solid fa-magnifying-glass"></i>
<i class="fa-brands fa-whatsapp"></i>
```

## Ícones Principais da Plataforma

### 🧭 Navegação

| Ícone | Código | Uso |
|-------|--------|-----|
| <i class="fa-solid fa-house"></i> | `fa-house` | Página inicial |
| <i class="fa-solid fa-magnifying-glass"></i> | `fa-magnifying-glass` | Busca |
| <i class="fa-solid fa-box"></i> | `fa-box` | Pedidos |
| <i class="fa-solid fa-wrench"></i> | `fa-wrench` | Serviços |
| <i class="fa-solid fa-user"></i> | `fa-user` | Conta/Perfil |

**Exemplo:**
```html
<nav class="bottom-nav">
  <a href="/app/inicio.html" class="nav-item">
    <i class="fa-solid fa-house nav-icon"></i>
    <span>Início</span>
  </a>
</nav>
```

### 🛒 E-commerce

| Ícone | Código | Uso |
|-------|--------|-----|
| 🛒 | `fa-cart-shopping` | Carrinho de compras |
| 🛍️ | `fa-bag-shopping` | Sacola |
| 🏷️ | `fa-tag` | Etiqueta de preço |
| ⭐ | `fa-star` | Avaliação/Favorito |
| ❤️ | `fa-heart` | Curtir/Favoritar |
| 🎁 | `fa-gift` | Presente/Promoção |

**Exemplo:**
```html
<button class="btn btn-primary">
  <i class="fa-solid fa-cart-plus"></i>
  Adicionar ao Carrinho
</button>
```

### 💳 Pagamentos

| Ícone | Código | Uso |
|-------|--------|-----|
| 💳 | `fa-credit-card` | Cartão de crédito/débito |
| 🏦 | `fa-brands fa-pix` | PIX |
| 💵 | `fa-money-bill` | Dinheiro |
| 👛 | `fa-wallet` | Carteira digital |

**Exemplo:**
```html
<div class="payment-option">
  <i class="fa-brands fa-pix"></i>
  <span>Pagar com PIX</span>
</div>
```

### ✅ Status e Ações

| Ícone | Código | Uso |
|-------|--------|-----|
| ✅ | `fa-circle-check` | Sucesso/Confirmado |
| ❌ | `fa-circle-xmark` | Erro/Cancelado |
| ⚠️ | `fa-triangle-exclamation` | Atenção |
| ℹ️ | `fa-circle-info` | Informação |
| ⏳ | `fa-spinner fa-spin` | Carregando |

**Exemplo:**
```html
<div class="alert alert-success">
  <i class="fa-solid fa-circle-check"></i>
  Pedido confirmado com sucesso!
</div>
```

### 🚚 Delivery

| Ícone | Código | Uso |
|-------|--------|-----|
| 🚚 | `fa-truck-fast` | Entrega rápida |
| 🏍️ | `fa-motorcycle` | Motoboy |
| 📍 | `fa-location-dot` | Localização |
| 🕐 | `fa-clock` | Horário |

### 📱 Social & Contato

| Ícone | Código | Uso |
|-------|--------|-----|
| 📱 | `fa-brands fa-whatsapp` | WhatsApp |
| 📷 | `fa-brands fa-instagram` | Instagram |
| 👍 | `fa-brands fa-facebook` | Facebook |
| 🔍 | `fa-brands fa-google` | Google |
| 📧 | `fa-envelope` | Email |
| 📞 | `fa-phone` | Telefone |

**Exemplo:**
```html
<a href="https://wa.me/5511999999999" class="social-icon whatsapp">
  <i class="fa-brands fa-whatsapp"></i>
</a>
```

### 🍕 Comida (E-commerce de Alimentos)

| Ícone | Código | Uso |
|-------|--------|-----|
| 🍕 | `fa-pizza-slice` | Pizza |
| 🍔 | `fa-burger` | Hambúrguer |
| 🍽️ | `fa-utensils` | Restaurante |
| ☕ | `fa-mug-hot` | Bebidas quentes |
| 🍦 | `fa-ice-cream` | Sobremesa |

## Classes Especiais

### Tamanhos

```html
<i class="fa-solid fa-house fa-xs"></i>    <!-- Extra pequeno -->
<i class="fa-solid fa-house fa-sm"></i>    <!-- Pequeno -->
<i class="fa-solid fa-house"></i>          <!-- Normal -->
<i class="fa-solid fa-house fa-lg"></i>    <!-- Grande -->
<i class="fa-solid fa-house fa-2x"></i>    <!-- 2x maior -->
<i class="fa-solid fa-house fa-3x"></i>    <!-- 3x maior -->
```

### Animações

```html
<!-- Girar -->
<i class="fa-solid fa-spinner fa-spin"></i>

<!-- Pulsar -->
<i class="fa-solid fa-heart fa-beat"></i>

<!-- Pular -->
<i class="fa-solid fa-bell fa-shake"></i>
```

### Rotação

```html
<i class="fa-solid fa-shield fa-rotate-90"></i>
<i class="fa-solid fa-shield fa-rotate-180"></i>
<i class="fa-solid fa-shield fa-rotate-270"></i>
<i class="fa-solid fa-shield fa-flip-horizontal"></i>
<i class="fa-solid fa-shield fa-flip-vertical"></i>
```

## Componentes Prontos

### 1. Botão com Ícone

```html
<button class="btn btn-primary">
  <i class="fa-solid fa-cart-plus"></i>
  Adicionar ao Carrinho
</button>
```

### 2. Botão Somente Ícone

```html
<button class="btn btn-primary btn-icon-only">
  <i class="fa-solid fa-plus"></i>
</button>
```

### 3. Status Icon

```html
<div class="status-icon success">
  <i class="fa-solid fa-check"></i>
</div>
```

### 4. Badge com Notificação

```html
<span class="icon-badge" data-badge="3">
  <i class="fa-solid fa-bell"></i>
</span>
```

### 5. Card Icon

```html
<div class="card-icon">
  <i class="fa-solid fa-box"></i>
</div>
```

### 6. Feature Icon

```html
<div class="feature-icon">
  <i class="fa-solid fa-truck-fast"></i>
</div>
```

## JavaScript Helper

Use o helper JavaScript para adicionar ícones dinamicamente:

```javascript
// Obter ícone como HTML
const cartIcon = Icons.get('cart');

// Adicionar ícone em elemento
const button = document.querySelector('.my-button');
addIcon(button, 'cart', 'before');

// Usar em template
document.body.innerHTML = `
  <button>
    ${Icons.cart}
    Carrinho
  </button>
`;
```

## Ícones Disponíveis no JavaScript

Acesse via `Icons.nomeDoIcone`:

```javascript
Icons.home          // Casa
Icons.search        // Busca
Icons.cart          // Carrinho
Icons.user          // Usuário
Icons.add           // Adicionar
Icons.edit          // Editar
Icons.delete        // Excluir
Icons.save          // Salvar
Icons.check         // Confirmar
Icons.pix           // PIX
Icons.creditCard    // Cartão
Icons.loading       // Carregando
Icons.success       // Sucesso
Icons.error         // Erro
Icons.whatsapp      // WhatsApp
// ... e muitos outros
```

Veja lista completa em `/js/navigation.js`

## Customização de Cores

```html
<!-- Inline style -->
<i class="fa-solid fa-heart" style="color: var(--primary-color);"></i>

<!-- Com classes CSS -->
<i class="fa-solid fa-check" style="color: var(--success-color);"></i>
<i class="fa-solid fa-exclamation" style="color: --warning-color);"></i>
```

## Exemplos Práticos

### Loading Button

```html
<button class="btn btn-primary" id="submitBtn">
  <i class="fa-solid fa-spinner fa-spin hidden"></i>
  <span>Enviar</span>
</button>

<script>
document.getElementById('submitBtn').addEventListener('click', function() {
  this.querySelector('i').classList.remove('hidden');
  this.querySelector('span').textContent = 'Enviando...';
});
</script>
```

### Notification Badge

```html
<div class="icon-badge" data-badge="12">
  <i class="fa-solid fa-bell"></i>
</div>
```

### Social Share Buttons

```html
<div style="display: flex; gap: 0.5rem;">
  <a href="#" class="social-icon whatsapp">
    <i class="fa-brands fa-whatsapp"></i>
  </a>
  <a href="#" class="social-icon facebook">
    <i class="fa-brands fa-facebook"></i>
  </a>
  <a href="#" class="social-icon instagram">
    <i class="fa-brands fa-instagram"></i>
  </a>
</div>
```

## Performance

### CDN vs Local

Atualmente usando CDN (recomendado):
```html
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
```

**Vantagens:**
- ✅ Cache compartilhado entre sites
- ✅ Entrega rápida via CDN global
- ✅ Sem necessidade de download

**Para usar local:**
1. Baixe Font Awesome
2. Coloque em `/css/fontawesome/`
3. Atualize o link

## Buscar Mais Ícones

**Pesquisar na biblioteca oficial:**
https://fontawesome.com/search

**Categorias úteis:**
- E-commerce: https://fontawesome.com/search?c=ecommerce
- Food: https://fontawesome.com/search?q=food
- Social: https://fontawesome.com/search?c=social

## Suporte

Font Awesome é compatível com:
- ✅ Todos navegadores modernos
- ✅ iOS Safari
- ✅ Android Chrome
- ✅ Edge, Firefox, Chrome

---

**Explore todos os ícones em:** `/icones-demo.html`

**Última atualização:** 09/11/2025
