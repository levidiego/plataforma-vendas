<?php
/**
 * API - Iniciar Login com Google
 * Retorna a URL de autorização do Google
 */

session_start();

require_once '../../config/config.php';
require_once '../../config/oauth-google.php';

try {
    // Verificar se OAuth está configurado
    if (!GoogleOAuth::isConfigured()) {
        Response::error('Google OAuth não está configurado', 503);
    }

    // Gerar URL de autorização
    $authUrl = GoogleOAuth::getAuthUrl();

    Response::success([
        'auth_url' => $authUrl
    ]);

} catch (Exception $e) {
    Response::error('Erro ao iniciar login com Google: ' . $e->getMessage(), 500);
}
?>
