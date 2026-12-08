<?php

require_once __DIR__ . '/../core.php';

if (!empty($_SESSION['user_id'])) {
  $userName = (string) ($_SESSION['user_name'] ?? 'Usuario');
  $log->logAction($_SESSION['user_id'], 'Salir', $userName . ' cerró sesión.');
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
  $params = session_get_cookie_params();
  setcookie(session_name(), '', [
    'expires'  => time() - 42000,
    'path'     => $params['path'],
    'domain'   => $params['domain'],
    'secure'   => $params['secure'],
    'httponly' => $params['httponly'],
    'samesite' => $params['samesite'] ?? 'Lax',
  ]);
}

session_destroy();

if (isset($_COOKIE['psloggin'])) {
  setcookie('psloggin', '', [
    'expires'  => time() - 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
  ]);
}

header('Location: ./login.php');
exit();
