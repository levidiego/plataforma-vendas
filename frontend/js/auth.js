/**
 * Funções de autenticação
 */

// Login
async function handleLogin(event) {
  event.preventDefault();

  const email = document.getElementById('email').value;
  const senha = document.getElementById('senha').value;

  try {
    utils.showLoading();

    const response = await api.post('/auth/login.php', { email, senha });

    // Salvar token e dados do usuário
    localStorage.setItem('token', response.data.token);
    localStorage.setItem('usuario', JSON.stringify(response.data.usuario));

    utils.hideLoading();
    utils.showAlert('Login realizado com sucesso!');

    // Redirecionar baseado no tipo de usuário
    setTimeout(() => {
      if (response.data.usuario.tipo === 'admin') {
        window.location.href = '/admin/dashboard.html';
      } else {
        window.location.href = '/app/inicio.html';
      }
    }, 1000);

  } catch (error) {
    utils.hideLoading();
    utils.showAlert(error.message || 'Erro ao fazer login', 'error');
  }
}

// Cadastro
async function handleCadastro(event) {
  event.preventDefault();

  const nome = document.getElementById('nome').value;
  const email = document.getElementById('email').value;
  const senha = document.getElementById('senha').value;
  const confirmarSenha = document.getElementById('confirmar-senha').value;
  const telefone = document.getElementById('telefone')?.value;

  // Validação
  if (senha !== confirmarSenha) {
    utils.showAlert('As senhas não coincidem', 'error');
    return;
  }

  try {
    utils.showLoading();

    const response = await api.post('/auth/cadastro.php', {
      nome,
      email,
      senha,
      telefone
    });

    // Salvar token e dados do usuário
    localStorage.setItem('token', response.data.token);
    localStorage.setItem('usuario', JSON.stringify(response.data.usuario));

    utils.hideLoading();
    utils.showAlert('Cadastro realizado com sucesso!');

    // Redirecionar
    setTimeout(() => {
      window.location.href = '/app/inicio.html';
    }, 1000);

  } catch (error) {
    utils.hideLoading();
    utils.showAlert(error.message || 'Erro ao fazer cadastro', 'error');
  }
}

// Recuperar senha
async function handleRecuperarSenha(event) {
  event.preventDefault();

  const email = document.getElementById('email').value;

  try {
    utils.showLoading();

    const response = await api.post('/auth/recuperar-senha.php', { email });

    utils.hideLoading();
    utils.showAlert(response.message);

  } catch (error) {
    utils.hideLoading();
    utils.showAlert(error.message || 'Erro ao processar recuperação', 'error');
  }
}

// Login com Google (OAuth)
async function handleGoogleLogin() {
  try {
    utils.showLoading();

    // Obter URL de autorização do Google
    const response = await api.get('/auth/google-login.php');

    utils.hideLoading();

    if (response.success && response.data.auth_url) {
      // Redirecionar para autorização do Google
      window.location.href = response.data.auth_url;
    } else {
      throw new Error('Erro ao obter URL de autorização do Google');
    }

  } catch (error) {
    utils.hideLoading();
    utils.showAlert(error.message || 'Erro ao iniciar login com Google', 'error');
  }
}

// Processar retorno do Google OAuth (chamado no index.html)
function processGoogleAuth() {
  const urlParams = new URLSearchParams(window.location.search);

  // Verificar se houve sucesso
  if (urlParams.get('google_auth') === 'success') {
    const token = urlParams.get('token');
    const nome = urlParams.get('nome');

    if (token) {
      // Salvar token
      localStorage.setItem('token', token);

      // Buscar dados completos do usuário
      api.get('/auth/me.php').then(response => {
        localStorage.setItem('usuario', JSON.stringify(response.data.usuario));

        utils.showAlert(`Bem-vindo(a), ${nome || 'usuário'}!`, 'success');

        // Redirecionar baseado no tipo de usuário
        setTimeout(() => {
          if (response.data.usuario.tipo === 'admin') {
            window.location.href = '/admin/dashboard.html';
          } else {
            window.location.href = '/app/inicio.html';
          }
        }, 1000);
      }).catch(err => {
        console.error('Erro ao buscar dados do usuário:', err);
        // Redirecionar para app mesmo se falhar
        setTimeout(() => {
          window.location.href = '/app/inicio.html';
        }, 1000);
      });

      // Limpar URL
      window.history.replaceState({}, document.title, window.location.pathname);
    }
  }

  // Verificar se houve erro
  if (urlParams.get('error')) {
    const error = urlParams.get('error');
    utils.showAlert(decodeURIComponent(error), 'error');

    // Limpar URL
    window.history.replaceState({}, document.title, window.location.pathname);
  }
}

// Executar ao carregar a página
const currentPath = window.location.pathname;
if (currentPath === '/' || currentPath === '/index.html' || currentPath === '/cadastro.html') {
  document.addEventListener('DOMContentLoaded', processGoogleAuth);
}
