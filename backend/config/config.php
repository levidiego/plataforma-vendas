<?php
/**
 * Configurações Gerais da Aplicação
 */

// Configurações de CORS
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Tratamento para requisições OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Configurações da Aplicação
define('APP_NAME', 'LM Soluções em TI');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://lmhospedagens.com.br');

// Configurações de JWT
define('JWT_SECRET_KEY', '7385483be3a259aef8f37051cc2783753b41a6e0b38de6431162b1994c0dcad4');
define('JWT_ALGORITHM', 'HS256');
define('JWT_EXPIRATION', 86400); // 24 horas em segundos

// Configurações de Email
define('SMTP_HOST', 'h61.servidorhh.com');
define('SMTP_PORT', 465);
define('SMTP_USER', 'contato@levimiranda.com');
define('SMTP_PASS', 'LM@okq4826');
define('SMTP_FROM', 'contato@levimiranda.com');
define('SMTP_FROM_NAME', APP_NAME);
define('SMTP_SECURE', 'ssl'); // SSL para porta 465

// Configurações de Upload
define('UPLOAD_DIR', '../uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Configurações de Paginação
define('ITEMS_PER_PAGE', 20);

// Modo de Debug (desativar em produção)
define('DEBUG_MODE', false);
ini_set('display_errors', DEBUG_MODE ? 1 : 0);
error_reporting(DEBUG_MODE ? E_ALL : 0);

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Autoload de classes
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../classes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
?>
