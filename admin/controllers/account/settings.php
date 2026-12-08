<?php

require_once __DIR__ . '/../../core.php';

$accessControl->require_login(SITE_URL_ADMIN . '/controllers/login.php');
$accessControl->check_access([1, 2], SITE_URL . '/404.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $currentPassword = trim((string) ($_POST['current_password'] ?? ''));
  $newPassword     = trim((string) ($_POST['password'] ?? ''));
  $confirmPassword = trim((string) ($_POST['confirm_password'] ?? ''));
  $userId          = (int) $_SESSION['user_id'];

  if ($currentPassword === '') {
    $messageHandler->error("El campo 'Contraseña actual' no puede estar vacío.");
  } else {
    $stmt = $connect->prepare('SELECT user_password FROM users WHERE user_id = :user_id LIMIT 1');
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$user || !$encryption->verifyPassword($currentPassword, (string) $user->user_password)) {
      $messageHandler->error('La contraseña actual es incorrecta.');
    }
  }

  if ($newPassword === '' || $confirmPassword === '') {
    $messageHandler->error('El campo de nueva contraseña no puede estar vacío.');
  } elseif (strlen($newPassword) < 6) {
    $messageHandler->error('La nueva contraseña debe tener al menos 6 caracteres.');
  } elseif ($newPassword !== $confirmPassword) {
    $messageHandler->error('La nueva contraseña y la confirmación no coinciden.');
  }

  if (!$messageHandler->hasMessagesOfType('danger')) {
    $hashedPassword = $encryption->hashPassword($newPassword);

    $stmt = $connect->prepare('UPDATE users SET user_password = :new_password WHERE user_id = :user_id');
    $stmt->bindValue(':new_password', $hashedPassword, PDO::PARAM_STR);
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

    if ($stmt->execute()) {
      $messageHandler->success('La contraseña se ha actualizado correctamente.', 'toast');
      $log->logAction($userId, 'Actualizado', 'Cambio de contraseña realizado correctamente.');
      header('Location: settings.php');
      exit();
    }

    $messageHandler->error('Hubo un error al actualizar la contraseña.');
  }
}

/* ========== Theme config ========= */
$theme_title = 'Configuración de la cuenta';
$theme_path  = 'account-settings';
include BASE_DIR_ADMIN . '/views/account/settings.view.php';
/* ================================= */
