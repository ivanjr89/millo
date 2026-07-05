<?php
declare(strict_types=1);

define('APP_NAME', 'Millo CaffÃ¨');
define('APP_URL', 'http://localhost/millo');
define('DEFAULT_IMAGE', 'assets/img/default.jpg');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', 'assets/uploads/');
define('WHATSAPP_NUMBER', '5511999999999');

date_default_timezone_set('America/Sao_Paulo');

if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_start();
}
