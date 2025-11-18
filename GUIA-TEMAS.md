# 🎨 Guia dos Temas - Plataforma de Venda

## Visão Geral

Foram criados **3 temas modernos** para você escolher o visual da sua plataforma:

1. **🔥 iFood Style** - Design brasileiro vibrante e moderno
2. **💎 Glassmorphism** - Efeitos de vidro com gradientes
3. **🌙 Dark Minimal** - Minimalista, elegante e profissional

## Como Testar os Temas

### Opção 1: Página Demo (Recomendado)

Acesse a página de demonstração para ver todos os temas em ação:

```
http://seu-dominio.com/temas-demo.html
```

**Nesta página você pode:**
- ✅ Ver exemplos de todos os componentes
- ✅ Trocar entre os temas em tempo real
- ✅ Comparar visual de cards, botões, formulários
- ✅ Testar navegação e banner rotativo

### Opção 2: Testar em Qualquer Página

O sistema de temas funciona em **todas as páginas** que incluam o script `tema-switcher.js`.

Basta clicar no botão **🎨** que aparece no canto superior direito.

## Instalação dos Temas

### Passo 1: Upload dos Arquivos

Faça upload dos seguintes arquivos para o servidor:

```
frontend/css/tema-a-ifood.css
frontend/css/tema-b-glass.css
frontend/css/tema-c-dark.css
frontend/js/tema-switcher.js
frontend/temas-demo.html
```

### Passo 2: Adicionar nas Páginas Existentes

Em cada página HTML (index.html, inicio.html, etc.), adicione antes do `</body>`:

```html
<script src="/js/tema-switcher.js"></script>
```

**Remova ou comente** a linha que carrega o CSS antigo:
```html
<!-- <link rel="stylesheet" href="/css/style.css"> -->
```

O tema será carregado automaticamente pelo JavaScript!

### Passo 3: Testar

1. Acesse qualquer página da plataforma
2. Clique no botão 🎨 no canto superior direito
3. Escolha um tema
4. Navegue pelas páginas - o tema será mantido

## Detalhes dos Temas

### 🔥 Tema A - iFood Style

**Características:**
- Cores vibrantes (vermelho #EA1D2C)
- Design brasileiro moderno
- Alta legibilidade
- Animações suaves
- Inspirado em apps populares (iFood, Rappi)

**Melhor para:**
- E-commerce de comida
- Delivery
- Produtos para público jovem
- Empresas que querem visual energético

**Paleta de Cores:**
```
Primária: #EA1D2C (Vermelho vibrante)
Secundária: #FFB800 (Amarelo)
Accent: #00A8FF (Azul)
Background: #F8F8F8 (Cinza claro)
```

---

### 💎 Tema B - Glassmorphism

**Características:**
- Efeito de vidro fosco (backdrop-filter)
- Gradientes vibrantes
- Transparências elegantes
- Visual futurista
- Sombras suaves

**Melhor para:**
- Apps modernos e tech
- Produtos premium
- Serviços digitais
- Empresas inovadoras

**Paleta de Cores:**
```
Gradiente Principal: #667eea → #764ba2
Gradiente Secundário: #f093fb → #f5576c
Background: Gradiente animado
Glass: rgba(255, 255, 255, 0.15)
```

**Nota:** Requer navegadores modernos com suporte a `backdrop-filter`.

---

### 🌙 Tema C - Dark Minimal

**Características:**
- Modo escuro completo
- Design minimalista
- Tipografia clean
- Alta legibilidade
- Scrollbar customizada

**Melhor para:**
- Apps profissionais
- Plataformas B2B
- Desenvolvedores/Tech
- Uso prolongado (conforto visual)

**Paleta de Cores:**
```
Background: #0F172A (Azul escuro profundo)
Primária: #3B82F6 (Azul)
Secundária: #10B981 (Verde)
Texto: #F1F5F9 (Branco suave)
```

**Recursos:**
- Grid pattern sutil no fundo
- Glow effects nos elementos ativos
- Scrollbar customizada

## Personalização Avançada

### Trocar Tema Programaticamente

```javascript
// Aplicar tema específico
TemaManager.aplicarTema('glass');

// Obter tema atual
const temaAtual = TemaManager.getTemaAtual();

// Escutar mudanças de tema
document.addEventListener('tema-alterado', (e) => {
  console.log('Novo tema:', e.detail.temaId);
});
```

### Modificar as Cores

Cada tema usa **CSS Variables**. Para personalizar, edite o arquivo CSS do tema:

```css
/* Exemplo: tema-a-ifood.css */
:root {
  --primary-color: #EA1D2C;  /* Mude para sua cor */
  --secondary-color: #FFB800;
  /* ... */
}
```

### Criar um Novo Tema

1. Copie um dos arquivos CSS existentes
2. Renomeie para `tema-d-seuNome.css`
3. Modifique as cores e estilos
4. Adicione em `tema-switcher.js`:

```javascript
temas: {
  // ... temas existentes
  'seuTema': {
    nome: 'Meu Tema',
    arquivo: '/css/tema-d-seuNome.css',
    descricao: 'Descrição do tema',
    icone: '🎯'
  }
}
```

## Compatibilidade

### Navegadores Suportados

| Tema | Chrome | Firefox | Safari | Edge |
|------|--------|---------|--------|------|
| iFood Style | ✅ | ✅ | ✅ | ✅ |
| Glassmorphism | ✅ | ✅ | ⚠️ 15.4+ | ✅ |
| Dark Minimal | ✅ | ✅ | ✅ | ✅ |

⚠️ **Glassmorphism:** Requer suporte a `backdrop-filter`. No Safari funciona a partir da versão 15.4.

### Dispositivos Móveis

Todos os temas são **100% responsivos** e otimizados para:
- 📱 Smartphones (iOS e Android)
- 📱 Tablets
- 💻 Desktop

## Perguntas Frequentes

### O tema é salvo ao navegar entre páginas?

✅ Sim! O tema escolhido é salvo no `localStorage` e aplicado automaticamente em todas as páginas.

### Posso usar um tema diferente por página?

Não recomendado, mas é possível:
```javascript
// Forçar tema específico em uma página
TemaManager.aplicarTema('dark');
localStorage.removeItem('tema-selecionado'); // Não salvar
```

### Como definir um tema padrão?

Edite `tema-switcher.js`:
```javascript
carregarTemaAtual() {
  const temaSalvo = localStorage.getItem('tema-selecionado') || 'glass'; // Mude aqui
  this.aplicarTema(temaSalvo);
}
```

### O seletor de temas atrapalha o layout?

Não! O seletor é:
- Fixo no canto superior direito
- Retrátil (só aparece ao clicar no 🎨)
- Alto z-index (sempre visível)
- Pode ser removido removendo o script

### Como remover o seletor de temas?

Se você já escolheu um tema e não quer mais o seletor:

1. Remova `<script src="/js/tema-switcher.js"></script>`
2. Adicione direto no `<head>`:
```html
<link rel="stylesheet" href="/css/tema-escolhido.css">
```

## Suporte

Para dúvidas ou problemas com os temas:

1. Verifique o console do navegador (F12)
2. Confirme que os arquivos CSS foram carregados
3. Teste em navegador atualizado
4. Limpe o cache (`Ctrl+Shift+Del`)

---

**Última atualização:** 09/11/2025
**Versão:** 1.0.0
