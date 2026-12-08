<?php

if (!file_exists(__DIR__ . '/../config.php')) {
  header('Location: ../install/');
  exit();
}

if (!headers_sent()) {
  header('X-Content-Type-Options: nosniff');
  header('X-Frame-Options: SAMEORIGIN');
  header('Referrer-Policy: strict-origin-when-cross-origin');
}

if (session_status() === PHP_SESSION_NONE) {
  session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
  ]);
  session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';

// Libs
require_once BASE_DIR . '/libs/Database.php';
require_once BASE_DIR . '/libs/AccessControl.php';
require_once BASE_DIR . '/libs/Encryption.php';
require_once BASE_DIR . '/libs/MessageHandler.php';
require_once BASE_DIR . '/libs/Log.php';

// Conectar BD
$db      = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
$connect = $db->getConnection();

if (!$connect) {
  http_response_code(503);
  exit('No se pudo conectar a la base de datos. Verifica tu configuración.');
}

// Obtener información de usuario
$user_session = null;
if (!empty($_SESSION['user_id'])) {
  $user_session = get_user_session_information($connect);
}

// Access Control
$accessControl = new AccessControl();

// Encryption
$encryption = new Encryption(ENCRYPT_METHOD, SECRET_KEY, SECRET_IV);

// Mensajes
$messageHandler = new MessageHandler();

// User log
$log = new Log($connect, BASE_DIR . '/log/actions.log');
