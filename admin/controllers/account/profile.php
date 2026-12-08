<?php

require_once __DIR__ . '/../../core.php';

$accessControl->require_login(SITE_URL_ADMIN . '/controllers/login.php');
$accessControl->check_access([1, 2], SITE_URL . '/404.php');

$id_user = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_name  = cleardata($_POST['name'] ?? '');
  $user_email = cleardata($_POST['email'] ?? '');
  $update     = false;

  $stmt = $connect->prepare('SELECT user_name, user_email FROM users WHERE user_id = :user_id LIMIT 1');
  $stmt->bindValue(':user_id', $id_user, PDO::PARAM_INT);
  $stmt->execute();
  $current_user = $stmt->fetch(PDO::FETCH_OBJ);

  if (!$current_user) {
    $messageHandler->error('Usuario no encontrado.');
    header('Location: profile.php');
    exit();
  }

  if (strlen($user_name) < 4) {
    $messageHandler->error('El nombre de usuario debe tener al menos 4 caracteres.');
  } elseif ($current_user->user_name !== $user_name) {
    $stmt = $connect->prepare('SELECT COUNT(*) AS count FROM users WHERE user_name = :user_name AND user_id != :user_id');
    $stmt->execute([':user_name' => $user_name, ':user_id' => $id_user]);
    $result = $stmt->fetch(PDO::FETCH_OBJ);

    if ((int) $result->count > 0) {
      $messageHandler->error('El nombre de usuario ya está en uso.');
    } else {
      $log->logAction($id_user, 'Actualizado', "Usuario cambió nombre de {$current_user->user_name} a {$user_name}.");
      $update = true;
    }
  }

  if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
    $messageHandler->error('El email ingresado no es válido.');
  } elseif ($current_user->user_email !== $user_email) {
    $stmt = $connect->prepare('SELECT COUNT(*) AS count FROM users WHERE user_email = :user_email AND user_id != :user_id');
    $stmt->execute([':user_email' => $user_email, ':user_id' => $id_user]);
    $result = $stmt->fetch(PDO::FETCH_OBJ);

    if ((int) $result->count > 0) {
      $messageHandler->error('El email ya está registrado.');
    } else {
      $log->logAction($id_user, 'Actualizado', "Usuario cambió email de {$current_user->user_email} a {$user_email}.");
      $update = true;
    }
  }

  if (!$messageHandler->hasMessagesOfType('danger') && $update) {
    $stmt = $connect->prepare('UPDATE users SET user_name = :user_name, user_email = :user_email WHERE user_id = :user_id');
    $stmt->execute([
      ':user_name'  => $user_name,
      ':user_email' => $user_email,
      ':user_id'    => $id_user,
    ]);

    $_SESSION['user_name'] = $user_name;

    $messageHandler->success('Perfil actualizado correctamente.', 'toast');
    header('Location: profile.php');
    exit();
  }
}

$stmt = $connect->prepare('SELECT * FROM users WHERE user_id = :user_id LIMIT 1');
$stmt->bindValue(':user_id', $id_user, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_OBJ);

/* ========== Theme config ========= */
$theme_title = 'Perfil de usuario';
$theme_path  = 'profile-new';
include BASE_DIR_ADMIN . '/views/account/profile.view.php';
/* ================================= */
