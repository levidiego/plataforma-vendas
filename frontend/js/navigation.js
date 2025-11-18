/**
 * Componente de Navegação com Ícones Modernos
 * Template reutilizável para todas as páginas
 */

const NavigationTemplate = {
  // Template HTML da navegação
  getHTML(activePage) {
    return `
      <nav class="bottom-nav">
        <a href="/app/inicio.html" class="nav-item ${activePage === 'inicio' ? 'active' : ''}">
          <i class="fa-solid fa-house nav-icon"></i>
          <span>Início</span>
        </a>
        <a href="/app/busca.html" class="nav-item ${activePage === 'busca' ? 'active' : ''}">
          <i class="fa-solid fa-magnifying-glass nav-icon"></i>
          <span>Busca</span>
        </a>
        <a href="/app/pedidos.html" class="nav-item ${activePage === 'pedidos' ? 'active' : ''}">
          <i class="fa-solid fa-box nav-icon"></i>
          <span>Pedidos</span>
        </a>
        <a href="/app/servicos.html" class="nav-item ${activePage === 'servicos' ? 'active' : ''}">
          <i class="fa-solid fa-wrench nav-icon"></i>
          <span>Serviços</span>
        </a>
        <a href="/app/conta.html" class="nav-item ${activePage === 'conta' ? 'active' : ''}">
          <i class="fa-solid fa-user nav-icon"></i>
          <span>Conta</span>
        </a>
      </nav>
    `;
  },

  // Renderizar navegação
  render(activePage = 'inicio') {
    const existingNav = document.querySelector('.bottom-nav');
    if (existingNav) {
      existingNav.outerHTML = this.getHTML(activePage);
    }
  }
};

// Ícones disponíveis para uso na plataforma
const Icons = {
  // Navegação
  home: '<i class="fa-solid fa-house"></i>',
  search: '<i class="fa-solid fa-magnifying-glass"></i>',
  orders: '<i class="fa-solid fa-box"></i>',
  services: '<i class="fa-solid fa-wrench"></i>',
  user: '<i class="fa-solid fa-user"></i>',

  // Ações
  add: '<i class="fa-solid fa-plus"></i>',
  edit: '<i class="fa-solid fa-pen"></i>',
  delete: '<i class="fa-solid fa-trash"></i>',
  save: '<i class="fa-solid fa-floppy-disk"></i>',
  cancel: '<i class="fa-solid fa-xmark"></i>',
  check: '<i class="fa-solid fa-check"></i>',

  // E-commerce
  cart: '<i class="fa-solid fa-cart-shopping"></i>',
  bag: '<i class="fa-solid fa-bag-shopping"></i>',
  tag: '<i class="fa-solid fa-tag"></i>',
  star: '<i class="fa-solid fa-star"></i>',
  heart: '<i class="fa-solid fa-heart"></i>',

  // Pagamentos
  pix: '<i class="fa-brands fa-pix"></i>',
  creditCard: '<i class="fa-solid fa-credit-card"></i>',
  money: '<i class="fa-solid fa-money-bill"></i>',

  // Status
  loading: '<i class="fa-solid fa-spinner fa-spin"></i>',
  success: '<i class="fa-solid fa-circle-check"></i>',
  error: '<i class="fa-solid fa-circle-xmark"></i>',
  warning: '<i class="fa-solid fa-triangle-exclamation"></i>',
  info: '<i class="fa-solid fa-circle-info"></i>',

  // Social
  whatsapp: '<i class="fa-brands fa-whatsapp"></i>',
  instagram: '<i class="fa-brands fa-instagram"></i>',
  facebook: '<i class="fa-brands fa-facebook"></i>',
  google: '<i class="fa-brands fa-google"></i>',

  // Outros
  phone: '<i class="fa-solid fa-phone"></i>',
  email: '<i class="fa-solid fa-envelope"></i>',
  location: '<i class="fa-solid fa-location-dot"></i>',
  clock: '<i class="fa-solid fa-clock"></i>',
  calendar: '<i class="fa-solid fa-calendar"></i>',
  bell: '<i class="fa-solid fa-bell"></i>',
  settings: '<i class="fa-solid fa-gear"></i>',
  logout: '<i class="fa-solid fa-right-from-bracket"></i>',
  menu: '<i class="fa-solid fa-bars"></i>',
  close: '<i class="fa-solid fa-xmark"></i>',
  chevronRight: '<i class="fa-solid fa-chevron-right"></i>',
  chevronLeft: '<i class="fa-solid fa-chevron-left"></i>',
  chevronDown: '<i class="fa-solid fa-chevron-down"></i>',
  chevronUp: '<i class="fa-solid fa-chevron-up"></i>',

  // Dashboard
  chart: '<i class="fa-solid fa-chart-line"></i>',
  dashboard: '<i class="fa-solid fa-chart-pie"></i>',
  users: '<i class="fa-solid fa-users"></i>',
  package: '<i class="fa-solid fa-box-open"></i>',

  // Delivery
  truck: '<i class="fa-solid fa-truck-fast"></i>',
  motorcycle: '<i class="fa-solid fa-motorcycle"></i>',

  // Comida
  pizza: '<i class="fa-solid fa-pizza-slice"></i>',
  burger: '<i class="fa-solid fa-burger"></i>',
  utensils: '<i class="fa-solid fa-utensils"></i>',

  // Obter ícone como string
  get(name) {
    return this[name] || '';
  }
};

// Helper para adicionar ícone em elemento
function addIcon(element, iconName, position = 'before') {
  const icon = Icons.get(iconName);
  if (!icon) return;

  const iconElement = document.createElement('span');
  iconElement.innerHTML = icon;

  if (position === 'before') {
    element.insertBefore(iconElement.firstChild, element.firstChild);
  } else {
    element.appendChild(iconElement.firstChild);
  }
}

// Exportar para uso global
window.NavigationTemplate = NavigationTemplate;
window.Icons = Icons;
window.addIcon = addIcon;
