<?php
/**
 * Configuração OAuth Google
 */

// ============================================
// CREDENCIAIS GOOGLE OAUTH
// ============================================

// Client ID do Google Console
define('GOOGLE_CLIENT_ID', 'SEU_CLIENT_ID_AQUI.apps.googleusercontent.com'); // CONFIGURAR

// Client Secret do Google Console
define('GOOGLE_CLIENT_SECRET', 'SEU_CLIENT_SECRET_AQUI'); // CONFIGURAR

// URL de redirecionamento (callback)
define('GOOGLE_REDIRECT_URI', BASE_URL . '/backend/api/auth/google-callback.php');

// Scopes necessários
define('GOOGLE_SCOPES', 'openid email profile');

// URLs da API do Google
define('GOOGLE_AUTH_URL', 'https://accounts.google.com/o/oauth2/v2/auth');
define('GOOGLE_TOKEN_URL', 'https://oauth2.googleapis.com/token');
define('GOOGLE_USERINFO_URL', 'https://www.googleapis.com/oauth2/v2/userinfo');

// ============================================
// CLASSE OAUTH GOOGLE
// ============================================

class GoogleOAuth {

    /**
     * Obter URL de autorização do Google
     */
    public static function getAuthUrl($state = null) {
        if (!$state) {
            $state = bin2hex(random_bytes(16));
            $_SESSION['oauth_state'] = $state;
        }

        $params = [
            'client_id' => GOOGLE_CLIENT_ID,
            'redirect_uri' => GOOGLE_REDIRECT_URI,
            'response_type' => 'code',
            'scope' => GOOGLE_SCOPES,
            'access_type' => 'online',
            'state' => $state,
            'prompt' => 'select_account'
        ];

        return GOOGLE_AUTH_URL . '?' . http_build_query($params);
    }

    /**
     * Trocar código por access token
     */
    public static function getAccessToken($code) {
        $params = [
            'code' => $code,
            'client_id' => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'redirect_uri' => GOOGLE_REDIRECT_URI,
            'grant_type' => 'authorization_code'
        ];

        $ch = curl_init(GOOGLE_TOKEN_URL);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log("Google OAuth Token Error: HTTP {$httpCode}, Response: {$response}");
            return false;
        }

        $data = json_decode($response, true);

        if (!isset($data['access_token'])) {
            error_log("Google OAuth Token Error: No access_token in response");
            return false;
        }

        return $data;
    }

    /**
     * Obter informações do usuário
     */
    public static function getUserInfo($accessToken) {
        $ch = curl_init(GOOGLE_USERINFO_URL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log("Google UserInfo Error: HTTP {$httpCode}, Response: {$response}");
            return false;
        }

        $data = json_decode($response, true);

        if (!isset($data['email'])) {
            error_log("Google UserInfo Error: No email in response");
            return false;
        }

        return $data;
    }

    /**
     * Validar estado (proteção CSRF)
     */
    public static function validateState($state) {
        if (!isset($_SESSION['oauth_state'])) {
            return false;
        }

        $valid = hash_equals($_SESSION['oauth_state'], $state);
        unset($_SESSION['oauth_state']);

        return $valid;
    }

    /**
     * Verificar se credenciais estão configuradas
     */
    public static function isConfigured() {
        return GOOGLE_CLIENT_ID !== 'SEU_CLIENT_ID_AQUI.apps.googleusercontent.com'
            && GOOGLE_CLIENT_SECRET !== 'SEU_CLIENT_SECRET_AQUI';
    }
}
?>
