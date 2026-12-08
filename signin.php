<?php

require_once __DIR__ . '/core.php';

if ($accessControl->is_user_logged_in()) {
  header('Location: ' . SITE_URL_ADMIN . '/controllers/dashboard.php');
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_name     = cleardata(strtolower((string) ($_POST['user_name'] ?? '')));
  $user_password = (string) ($_POST['user_password'] ?? '');

  $stmt = $connect->prepare('SELECT * FROM users WHERE user_name = :user_name AND user_status = 1 LIMIT 1');
  $stmt->bindValue(':user_name', $user_name, PDO::PARAM_STR);
  $stmt->execute();
  $result_login = $stmt->fetch(PDO::FETCH_OBJ);

  if ($result_login && $encryption->verifyPassword($user_password, (string) $result_login->user_password)) {
    if ($encryption->needsPasswordRehash((string) $result_login->user_password)) {
      $newHash = $encryption->hashPassword($user_password);
      $upStmt  = $connect->prepare('UPDATE users SET user_password = :password WHERE user_id = :user_id');
      $upStmt->execute([':password' => $newHash, ':user_id' => $result_login->user_id]);
    }

    session_regenerate_id(true);
    $_SESSION['signedin']  = true;
    $_SESSION['user_id']   = (int) $result_login->user_id;
    $_SESSION['user_role'] = (int) $result_login->user_role;
    $_SESSION['user_name'] = $result_login->user_name;

    $messageHandler->success('Inicio de sesión correcto.');
    header('Location: ' . SITE_URL_ADMIN . '/controllers/dashboard.php');
    exit();
  } else {
    $messageHandler->error('Credenciales incorrectas o acceso denegado.');
  }
}

$pageTitle = 'Iniciar sesión';
include __DIR__ . '/views/signin.view.php';
