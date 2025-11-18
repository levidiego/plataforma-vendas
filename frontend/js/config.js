// Gerenciamento de Configurações da Plataforma

const PlataformaConfig = {
    // Cache das configurações
    _cache: null,
    _cacheTime: null,
    _cacheDuration: 5 * 60 * 1000, // 5 minutos

    // Carregar configurações
    async carregar() {
        // Verificar cache
        const agora = Date.now();
        if (this._cache && this._cacheTime && (agora - this._cacheTime) < this._cacheDuration) {
            return this._cache;
        }

        try {
            const response = await fetch(API_BASE_URL + '/config/obter.php');
            const result = await response.json();

            if (result.success && result.data) {
                this._cache = result.data;
                this._cacheTime = agora;
                return result.data;
            }
        } catch (error) {
            console.warn('Configurações não carregadas, usando valores padrão:', error.message);
        }

        // Retornar valores padrão em caso de erro ou tabela não existir
        return {
            nome_plataforma: 'PlataVenda',
            nome_completo: 'Plataforma de Venda',
            tema: 'tema-a-ifood'
        };
    },

    // Obter configuração específica
    async get(chave, valorPadrao = null) {
        const config = await this.carregar();
        return config[chave] || valorPadrao;
    },

    // Limpar cache (útil após atualizar configurações)
    limparCache() {
        this._cache = null;
        this._cacheTime = null;
    },

    // Aplicar nome da plataforma nos elementos da página
    async aplicarNome() {
        const nomePlataforma = await this.get('nome_plataforma', 'PlataVenda');
        const nomeCompleto = await this.get('nome_completo', 'Plataforma de Venda');

        // Atualizar logos (classe .logo) - nome curto
        document.querySelectorAll('.logo').forEach(el => {
            // Preservar conteúdo que não seja texto (como ícones ou links)
            const isLink = el.tagName === 'A';
            if (isLink) {
                // Se for link, verificar se tem apenas texto ou tem conteúdo HTML
                const hasOnlyText = el.childNodes.length === 1 && el.childNodes[0].nodeType === 3;
                if (hasOnlyText || el.textContent.includes('PlataVenda') || el.textContent.includes('←')) {
                    // Preservar seta se existir
                    const temSeta = el.textContent.includes('←');
                    el.textContent = temSeta ? `← ${nomePlataforma}` : nomePlataforma;
                }
            } else {
                el.textContent = nomePlataforma;
            }
        });

        // Atualizar títulos principais (classe .platform-title) - nome completo
        document.querySelectorAll('.platform-title').forEach(el => {
            el.textContent = nomeCompleto;
        });

        // Atualizar menções ao nome (classe .platform-name) - nome completo
        document.querySelectorAll('.platform-name').forEach(el => {
            el.textContent = nomeCompleto;
        });

        // Atualizar título da página se contiver o nome padrão
        if (document.title.includes('Plataforma de Venda')) {
            document.title = document.title.replace('Plataforma de Venda', nomeCompleto);
        }

        // Atualizar meta tags
        const themeColorMeta = document.querySelector('meta[name="theme-color"]');
        if (themeColorMeta) {
            // Manter cor atual
        }
    },

    // Aplicar tema da plataforma
    async aplicarTema() {
        const tema = await this.get('tema', 'tema-a-ifood');

        // Remover todos os temas anteriores
        document.querySelectorAll('link[data-tema]').forEach(link => link.remove());

        // Verificar se já não existe um link para este tema
        const existingLink = document.querySelector(`link[href="/css/${tema}.css"]`);
        if (existingLink) {
            return; // Tema já aplicado
        }

        // Adicionar o tema selecionado
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = `/css/${tema}.css`;
        link.setAttribute('data-tema', 'config');

        // Inserir antes do style.css para que o tema possa sobrescrever estilos base
        const styleLink = document.querySelector('link[href*="style.css"]');
        if (styleLink) {
            styleLink.parentNode.insertBefore(link, styleLink.nextSibling);
        } else {
            document.head.appendChild(link);
        }
    }
};

// Auto-aplicar configurações quando o DOM estiver pronto
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        PlataformaConfig.aplicarTema();
        PlataformaConfig.aplicarNome();
    });
} else {
    PlataformaConfig.aplicarTema();
    PlataformaConfig.aplicarNome();
}
