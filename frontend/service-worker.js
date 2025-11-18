/**
 * Service Worker para PWA
 * Gerencia cache e funcionalidade offline
 */

const CACHE_NAME = 'plataforma-venda-v2';
const urlsToCache = [
  '/',
  '/index.html',
  '/css/style.css',
  '/js/app.js',
  '/js/auth.js',
  '/app/inicio.html',
  '/app/busca.html',
  '/app/pedidos.html',
  '/app/servicos.html',
  '/app/conta.html'
];

// Instalação do Service Worker
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        console.log('Cache aberto');
        return cache.addAll(urlsToCache);
      })
  );
});

// Ativação do Service Worker
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cacheName => {
          if (cacheName !== CACHE_NAME) {
            console.log('Removendo cache antigo:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    })
  );
});

// Interceptação de requisições
self.addEventListener('fetch', event => {
  const url = new URL(event.request.url);

  // NÃO fazer cache de requisições de API
  // APIs devem sempre retornar dados frescos
  if (url.pathname.includes('/api/') || url.pathname.includes('/backend/')) {
    event.respondWith(fetch(event.request));
    return;
  }

  // Estratégia Network First para uploads e imagens de produtos
  if (url.pathname.includes('/uploads/') || url.pathname.includes('/upload/')) {
    event.respondWith(
      fetch(event.request)
        .then(response => {
          // Cachear apenas se bem-sucedido
          if (response && response.status === 200) {
            const responseToCache = response.clone();
            caches.open(CACHE_NAME).then(cache => {
              cache.put(event.request, responseToCache);
            });
          }
          return response;
        })
        .catch(() => {
          // Fallback para cache em caso de erro de rede
          return caches.match(event.request);
        })
    );
    return;
  }

  // Para outros recursos (HTML, CSS, JS), usar cache first
  event.respondWith(
    caches.match(event.request)
      .then(response => {
        // Retorna do cache se encontrado
        if (response) {
          // Atualizar cache em background (stale-while-revalidate)
          fetch(event.request).then(freshResponse => {
            if (freshResponse && freshResponse.status === 200) {
              caches.open(CACHE_NAME).then(cache => {
                cache.put(event.request, freshResponse);
              });
            }
          });
          return response;
        }

        // Se não está em cache, buscar da rede
        return fetch(event.request).then(response => {
          // Verifica se a resposta é válida
          if (!response || response.status !== 200 || response.type !== 'basic') {
            return response;
          }

          // Clone da resposta para cachear
          const responseToCache = response.clone();

          caches.open(CACHE_NAME)
            .then(cache => {
              cache.put(event.request, responseToCache);
            });

          return response;
        });
      })
  );
});
