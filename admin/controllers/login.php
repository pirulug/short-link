<?php

require_once __DIR__ . '/../core.php';

if ($accessControl->is_user_logged_in()) {
  header('Location: ' . SITE_URL_ADMIN . '/controllers/dashboard.php');
  exit();
}

$cookieOptions = [
  'expires'  => time() + (86400 * 30),
  'path'     => '/',
  'httponly' => true,
  'samesite' => 'Lax',
  'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
];

// Verificar si existe la cookie 'psloggin' y si es válida
if (!empty($_COOKIE['psloggin'])) {
  $decryptedId = $encryption->safeDecrypt((string) $_COOKIE['psloggin']);

  if ($decryptedId !== null && ctype_digit($decryptedId)) {
    $stmt = $connect->prepare('SELECT * FROM users WHERE user_id = :user_id AND user_status = 1 AND user_role IN (1, 2) LIMIT 1');
    $stmt->bindValue(':user_id', (int) $decryptedId, PDO::PARAM_INT);
    $stmt->execute();
    $result_cookie = $stmt->fetch(PDO::FETCH_OBJ);

    if ($result_cookie !== false) {
      session_regenerate_id(true);
      $_SESSION['signedin']  = true;
      $_SESSION['user_id']   = (int) $result_cookie->user_id;
      $_SESSION['user_role'] = (int) $result_cookie->user_role;
      $_SESSION['user_name'] = $result_cookie->user_name;

      $log->logAction($_SESSION['user_id'], 'Ingreso', $_SESSION['user_name'] . ' ingresó automáticamente con cookie.');
      header('Location: ' . SITE_URL_ADMIN . '/controllers/dashboard.php');
      exit();
    }
  }

  // Cookie inválida o usuario inactivo: eliminarla correctamente
  setcookie('psloggin', '', [
    'expires'  => time() - 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
  ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_name     = cleardata($_POST['user-name'] ?? '');
  $user_password = (string) ($_POST['user-password'] ?? '');
  $remember_me   = !empty($_POST['remember-me']);

  $stmt = $connect->prepare('SELECT * FROM users WHERE user_name = :user_name AND user_status = 1 AND user_role IN (1, 2) LIMIT 1');
  $stmt->bindValue(':user_name', $user_name, PDO::PARAM_STR);
  $stmt->execute();
  $result_login = $stmt->fetch(PDO::FETCH_OBJ);

  if ($result_login !== false && $encryption->verifyPassword($user_password, (string) $result_login->user_password)) {
    // Actualizar hash heredado a password_hash automáticamente
    if ($encryption->needsPasswordRehash((string) $result_login->user_password)) {
      $newHash = $encryption->hashPassword($user_password);
      $upStmt  = $connect->prepare('UPDATE users SET user_password = :password WHERE user_id = :user_id');
      $upStmt->execute([
        ':password' => $newHash,
        ':user_id'  => $result_login->user_id,
      ]);
    }

    session_regenerate_id(true);
    $_SESSION['signedin']  = true;
    $_SESSION['user_id']   = (int) $result_login->user_id;
    $_SESSION['user_role'] = (int) $result_login->user_role;
    $_SESSION['user_name'] = $result_login->user_name;

    if ($remember_me) {
      setcookie('psloggin', $encryption->encrypt((string) $result_login->user_id), $cookieOptions);
    }

    $log->logAction($_SESSION['user_id'], 'Ingreso', $_SESSION['user_name'] . ' inició sesión.');
    $messageHandler->success('Bienvenido, ' . $result_login->user_name . '.', 'toast');
    header('Location: ' . SITE_URL_ADMIN . '/controllers/dashboard.php');
    exit();
  } else {
    $messageHandler->error('Credenciales incorrectas o acceso denegado.');
  }
}

/* ========== Theme config ========= */
$theme_title = 'Iniciar sesión';
$theme_path  = 'login';
include BASE_DIR_ADMIN . '/views/login.view.php';
/* ================================= */
