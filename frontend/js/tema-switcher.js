/**
 * Sistema de Troca de Temas
 * Gerencia a seleção e aplicação dos 3 temas disponíveis
 */

const TemaManager = {
  temas: {
    'ifood': {
      nome: 'iFood Style',
      arquivo: '/css/tema-a-ifood.css',
      descricao: 'Design brasileiro vibrante e moderno',
      icone: '🔥'
    },
    'glass': {
      nome: 'Glassmorphism',
      arquivo: '/css/tema-b-glass.css',
      descricao: 'Efeitos de vidro com gradientes',
      icone: '💎'
    },
    'dark': {
      nome: 'Dark Minimal',
      arquivo: '/css/tema-c-dark.css',
      descricao: 'Minimalista e elegante',
      icone: '🌙'
    }
  },

  // Inicializar sistema de temas
  init() {
    this.carregarTemaAtual();
    this.criarSeletorTemas();
  },

  // Carregar tema salvo no localStorage ou usar padrão
  carregarTemaAtual() {
    const temaSalvo = localStorage.getItem('tema-selecionado') || 'ifood';
    this.aplicarTema(temaSalvo);
  },

  // Aplicar tema específico
  aplicarTema(temaId) {
    const tema = this.temas[temaId];
    if (!tema) {
      console.error('Tema não encontrado:', temaId);
      return;
    }

    // Remove tema anterior
    const linkAnterior = document.getElementById('tema-css');
    if (linkAnterior) {
      linkAnterior.remove();
    }

    // Adiciona novo tema
    const link = document.createElement('link');
    link.id = 'tema-css';
    link.rel = 'stylesheet';
    link.href = tema.arquivo;
    document.head.appendChild(link);

    // Salva preferência
    localStorage.setItem('tema-selecionado', temaId);

    // Atualiza seletor visual
    this.atualizarSeletorVisual(temaId);

    // Evento customizado para outras partes da aplicação
    document.dispatchEvent(new CustomEvent('tema-alterado', {
      detail: { temaId, tema }
    }));
  },

  // Criar interface de seleção de temas
  criarSeletorTemas() {
    // Verifica se já existe
    if (document.getElementById('tema-selector')) {
      return;
    }

    const seletor = document.createElement('div');
    seletor.id = 'tema-selector';
    seletor.innerHTML = `
      <style>
        #tema-selector {
          position: fixed;
          top: 80px;
          right: 20px;
          z-index: 1000;
          background: rgba(255, 255, 255, 0.95);
          backdrop-filter: blur(10px);
          border-radius: 12px;
          box-shadow: 0 4px 20px rgba(0,0,0,0.15);
          padding: 1rem;
          min-width: 250px;
          transform: translateX(calc(100% + 20px));
          transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #tema-selector.open {
          transform: translateX(0);
        }

        #tema-selector h3 {
          margin: 0 0 1rem 0;
          font-size: 1rem;
          color: #333;
          font-weight: 700;
        }

        .tema-option {
          display: flex;
          align-items: center;
          gap: 0.75rem;
          padding: 0.75rem;
          margin-bottom: 0.5rem;
          border: 2px solid #e5e7eb;
          border-radius: 8px;
          cursor: pointer;
          transition: all 0.3s;
          background: white;
        }

        .tema-option:hover {
          border-color: #3b82f6;
          transform: translateX(-4px);
        }

        .tema-option.active {
          border-color: #3b82f6;
          background: #eff6ff;
        }

        .tema-option .icone {
          font-size: 1.5rem;
        }

        .tema-option .info {
          flex: 1;
        }

        .tema-option .nome {
          font-weight: 600;
          color: #1f2937;
          font-size: 0.9rem;
        }

        .tema-option .descricao {
          font-size: 0.75rem;
          color: #6b7280;
        }

        #tema-toggle-btn {
          position: fixed;
          top: 80px;
          right: 20px;
          z-index: 999;
          background: rgba(59, 130, 246, 0.9);
          backdrop-filter: blur(10px);
          color: white;
          border: none;
          border-radius: 50%;
          width: 50px;
          height: 50px;
          font-size: 1.5rem;
          cursor: pointer;
          box-shadow: 0 4px 20px rgba(59, 130, 246, 0.4);
          transition: all 0.3s;
          display: flex;
          align-items: center;
          justify-content: center;
        }

        #tema-toggle-btn:hover {
          transform: scale(1.1);
          box-shadow: 0 6px 25px rgba(59, 130, 246, 0.5);
        }

        #tema-selector.open + #tema-toggle-btn {
          transform: translateX(-270px);
        }
      </style>

      <h3>🎨 Escolha o Tema</h3>
      <div id="tema-options">
        ${Object.entries(this.temas).map(([id, tema]) => `
          <div class="tema-option" data-tema="${id}">
            <span class="icone">${tema.icone}</span>
            <div class="info">
              <div class="nome">${tema.nome}</div>
              <div class="descricao">${tema.descricao}</div>
            </div>
          </div>
        `).join('')}
      </div>
    `;

    document.body.appendChild(seletor);

    // Botão de toggle
    const toggleBtn = document.createElement('button');
    toggleBtn.id = 'tema-toggle-btn';
    toggleBtn.innerHTML = '🎨';
    toggleBtn.title = 'Trocar Tema';
    document.body.appendChild(toggleBtn);

    // Event listeners
    toggleBtn.addEventListener('click', () => {
      seletor.classList.toggle('open');
    });

    // Fechar ao clicar fora
    document.addEventListener('click', (e) => {
      if (!seletor.contains(e.target) && e.target !== toggleBtn) {
        seletor.classList.remove('open');
      }
    });

    // Aplicar tema ao clicar
    seletor.querySelectorAll('.tema-option').forEach(option => {
      option.addEventListener('click', () => {
        const temaId = option.dataset.tema;
        this.aplicarTema(temaId);
        seletor.classList.remove('open');
      });
    });
  },

  // Atualizar visual do seletor
  atualizarSeletorVisual(temaId) {
    document.querySelectorAll('.tema-option').forEach(option => {
      option.classList.toggle('active', option.dataset.tema === temaId);
    });
  },

  // Obter tema atual
  getTemaAtual() {
    return localStorage.getItem('tema-selecionado') || 'ifood';
  }
};

// Inicializar quando DOM estiver pronto
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => TemaManager.init());
} else {
  TemaManager.init();
}

// Exportar para uso global
window.TemaManager = TemaManager;
