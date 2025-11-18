/**
 * Sistema de Pagamentos - Mercado Pago
 */

// Public Key do Mercado Pago - ✅ CONFIGURADO (PRODUÇÃO)
const MP_PUBLIC_KEY = 'APP_USR-3209c6e7-5e09-4f58-bfa9-2c1d37b7f90a';

// Inicializar Mercado Pago
let mp;

// Inicializar quando página carregar
if (typeof MercadoPago !== 'undefined') {
    mp = new MercadoPago(MP_PUBLIC_KEY, {
        locale: 'pt-BR'
    });
}

const Pagamento = {
    /**
     * Processar pagamento PIX
     * @param {number|null} pedidoId - ID do pedido (se for produto)
     * @param {number} valor - Valor do pagamento
     * @param {number|null} assinaturaId - ID da assinatura (se for serviço)
     */
    async processarPIX(pedidoId, valor, assinaturaId = null) {
        try {
            utils.showLoading();

            const requestData = {
                valor: valor
            };

            if (pedidoId) {
                requestData.pedido_id = pedidoId;
            } else if (assinaturaId) {
                requestData.assinatura_id = assinaturaId;
            }

            const response = await api.post('/pagamentos/processar-pix.php', requestData);

            utils.hideLoading();

            if (response.success) {
                const data = response.data;

                // Exibir QR Code do PIX
                this.exibirQRCodePIX(data);

                // Iniciar polling para verificar pagamento
                this.iniciarVerificacaoPagamento(pedidoId, assinaturaId);

                return data;
            } else {
                throw new Error(response.message || 'Erro ao gerar PIX');
            }

        } catch (error) {
            utils.hideLoading();
            utils.showAlert(error.message || 'Erro ao processar PIX', 'error');
            throw error;
        }
    },

    /**
     * Processar pagamento com Cartão
     * @param {number|null} pedidoId - ID do pedido (se for produto)
     * @param {number} valor - Valor do pagamento
     * @param {object} dadosCartao - Dados do cartão
     * @param {number|null} assinaturaId - ID da assinatura (se for serviço)
     */
    async processarCartao(pedidoId, valor, dadosCartao, assinaturaId = null) {
        try {
            utils.showLoading();

            // Criar token do cartão via SDK do Mercado Pago
            const cardToken = await this.criarTokenCartao(dadosCartao);

            if (!cardToken) {
                throw new Error('Erro ao processar dados do cartão');
            }

            // Preparar dados do request
            const requestData = {
                valor: valor,
                token: cardToken.id,
                payment_method_id: dadosCartao.payment_method_id,
                installments: dadosCartao.installments || 1,
                payer_cpf: dadosCartao.cpf
            };

            if (pedidoId) {
                requestData.pedido_id = pedidoId;
            } else if (assinaturaId) {
                requestData.assinatura_id = assinaturaId;
            }

            // Enviar para o backend
            const response = await api.post('/pagamentos/processar-cartao.php', requestData);

            utils.hideLoading();

            if (response.success) {
                const data = response.data;

                // Verificar se foi aprovado
                if (data.approved) {
                    utils.showAlert('Pagamento aprovado com sucesso!', 'success');
                    setTimeout(() => {
                        if (pedidoId) {
                            window.location.href = '/app/pedidos.html?pedido=' + pedidoId;
                        } else {
                            window.location.href = '/app/assinaturas.html';
                        }
                    }, 2000);
                } else {
                    utils.showAlert(response.message || 'Pagamento em processamento', 'warning');
                }

                return data;
            } else {
                throw new Error(response.message || 'Erro ao processar pagamento');
            }

        } catch (error) {
            utils.hideLoading();
            utils.showAlert(error.message || 'Erro ao processar cartão', 'error');
            throw error;
        }
    },

    /**
     * Criar token do cartão via Mercado Pago SDK
     */
    async criarTokenCartao(dadosCartao) {
        if (!mp) {
            throw new Error('Mercado Pago não inicializado');
        }

        try {
            const cardData = {
                cardNumber: dadosCartao.numero.replace(/\s/g, ''),
                cardholderName: dadosCartao.titular,
                cardExpirationMonth: dadosCartao.mes_vencimento,
                cardExpirationYear: dadosCartao.ano_vencimento,
                securityCode: dadosCartao.cvv,
                identificationType: 'CPF',
                identificationNumber: dadosCartao.cpf.replace(/\D/g, '')
            };

            const token = await mp.createCardToken(cardData);
            return token;

        } catch (error) {
            console.error('Erro ao criar token do cartão:', error);
            throw new Error('Dados do cartão inválidos');
        }
    },

    /**
     * Obter métodos de pagamento disponíveis
     */
    async obterMetodosPagamento(bin) {
        if (!mp) return [];

        try {
            const paymentMethods = await mp.getPaymentMethods({ bin: bin });
            return paymentMethods.results || [];
        } catch (error) {
            console.error('Erro ao obter métodos de pagamento:', error);
            return [];
        }
    },

    /**
     * Obter parcelas disponíveis
     */
    async obterParcelas(valor, bin) {
        if (!mp) return [];

        try {
            const installments = await mp.getInstallments({
                amount: String(valor),
                bin: bin
            });

            if (installments && installments[0]) {
                return installments[0].payer_costs;
            }

            return [];
        } catch (error) {
            console.error('Erro ao obter parcelas:', error);
            return [];
        }
    },

    /**
     * Exibir QR Code do PIX
     */
    exibirQRCodePIX(dados) {
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.id = 'modalPIX';
        modal.innerHTML = `
            <div class="modal-content" style="max-width: 500px;">
                <div class="modal-header">
                    <h3>Pagar com PIX</h3>
                    <button onclick="Pagamento.fecharModalPIX()" class="btn-close">×</button>
                </div>
                <div class="modal-body" style="text-align: center;">
                    <p><strong>Valor: ${utils.formatCurrency(dados.valor || 0)}</strong></p>
                    <p>Escaneie o QR Code abaixo para pagar:</p>

                    ${dados.qr_code_base64 ? `
                        <img src="data:image/png;base64,${dados.qr_code_base64}"
                             alt="QR Code PIX"
                             style="max-width: 300px; margin: 1rem auto;">
                    ` : ''}

                    <p style="margin-top: 1rem;">Ou copie o código PIX:</p>
                    <textarea id="pixCode" readonly style="width: 100%; height: 80px; font-family: monospace; font-size: 0.75rem;">${dados.qr_code || ''}</textarea>

                    <button onclick="Pagamento.copiarCodigoPIX()" class="btn btn-secondary btn-block mt-1">
                        <i class="fa-solid fa-copy"></i> Copiar Código PIX
                    </button>

                    <div id="statusPagamento" class="mt-1" style="padding: 1rem; background: #fff3cd; border-radius: 8px;">
                        <i class="fa-solid fa-clock"></i> Aguardando pagamento...
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
    },

    /**
     * Fechar modal do PIX
     */
    fecharModalPIX() {
        const modal = document.getElementById('modalPIX');
        if (modal) {
            modal.remove();
        }

        // Parar verificação de pagamento
        if (this.verificacaoInterval) {
            clearInterval(this.verificacaoInterval);
            this.verificacaoInterval = null;
        }
    },

    /**
     * Copiar código PIX
     */
    copiarCodigoPIX() {
        const textarea = document.getElementById('pixCode');
        textarea.select();
        document.execCommand('copy');
        utils.showAlert('Código PIX copiado!', 'success');
    },

    /**
     * Iniciar verificação de pagamento (polling)
     * @param {number|null} pedidoId - ID do pedido (se for produto)
     * @param {number|null} assinaturaId - ID da assinatura (se for serviço)
     */
    iniciarVerificacaoPagamento(pedidoId, assinaturaId = null) {
        let tentativas = 0;
        const maxTentativas = 60; // 5 minutos (a cada 5 segundos)

        this.verificacaoInterval = setInterval(async () => {
            tentativas++;

            try {
                const queryParam = pedidoId ? `pedido_id=${pedidoId}` : `assinatura_id=${assinaturaId}`;
                const response = await api.get(`/pagamentos/consultar.php?${queryParam}`);

                if (response.success) {
                    const status = response.data.status;

                    // Atualizar UI do status
                    const statusDiv = document.getElementById('statusPagamento');
                    if (statusDiv) {
                        if (status === 'approved') {
                            statusDiv.innerHTML = '<i class="fa-solid fa-check-circle"></i> Pagamento aprovado!';
                            statusDiv.style.background = '#d4edda';
                            statusDiv.style.color = '#155724';

                            setTimeout(() => {
                                this.fecharModalPIX();
                                if (pedidoId) {
                                    window.location.href = `/app/pedidos.html?pedido=${pedidoId}`;
                                } else {
                                    window.location.href = '/app/assinaturas.html';
                                }
                            }, 2000);

                            clearInterval(this.verificacaoInterval);
                        } else if (status === 'rejected' || status === 'cancelled') {
                            statusDiv.innerHTML = '<i class="fa-solid fa-times-circle"></i> Pagamento não aprovado';
                            statusDiv.style.background = '#f8d7da';
                            statusDiv.style.color = '#721c24';

                            clearInterval(this.verificacaoInterval);
                        }
                    }
                }
            } catch (error) {
                console.error('Erro ao verificar pagamento:', error);
            }

            // Parar após máximo de tentativas
            if (tentativas >= maxTentativas) {
                clearInterval(this.verificacaoInterval);
            }
        }, 5000); // Verificar a cada 5 segundos
    },

    verificacaoInterval: null
};

// Helpers para formatação
function formatarNumeroCartao(numero) {
    return numero.replace(/\s/g, '').replace(/(\d{4})/g, '$1 ').trim();
}

function validarCPF(cpf) {
    cpf = cpf.replace(/\D/g, '');
    if (cpf.length !== 11) return false;

    // Validação básica de CPF
    if (/^(\d)\1{10}$/.test(cpf)) return false;

    return true;
}

function formatarCPF(cpf) {
    cpf = cpf.replace(/\D/g, '');
    return cpf.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
}
