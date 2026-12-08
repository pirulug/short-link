<?php

require_once __DIR__ . '/../../core.php';

$accessControl->require_login(SITE_URL_ADMIN . '/controllers/login.php');
$accessControl->check_access([1, 2], SITE_URL . '/404.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_name   = cleardata($_POST['user_name'] ?? '');
  $user_email  = cleardata($_POST['user_email'] ?? '');
  $user_role   = (int) ($_POST['user_role'] ?? 0);
  $user_status = (int) ($_POST['user_status'] ?? 0);
  $password    = (string) ($_POST['user_password'] ?? '');

  if (strlen($user_name) < 4) {
    $messageHandler->error('El nombre de usuario debe tener al menos 4 caracteres.');
  } else {
    $statement = $connect->prepare('SELECT COUNT(*) AS count FROM users WHERE user_name = :user_name');
    $statement->execute([':user_name' => $user_name]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    if ((int) $result['count'] > 0) {
      $messageHandler->error('El nombre de usuario ya está en uso.');
    }
  }

  if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
    $messageHandler->error('El email ingresado no es válido.');
  } else {
    $statement = $connect->prepare('SELECT COUNT(*) AS count FROM users WHERE user_email = :user_email');
    $statement->execute([':user_email' => $user_email]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    if ((int) $result['count'] > 0) {
      $messageHandler->error('El email ya está registrado.');
    }
  }

  if (strlen($password) < 6) {
    $messageHandler->error('La contraseña debe tener al menos 6 caracteres.');
  }

  if (!in_array($user_role, [1, 2], true)) {
    $messageHandler->error('Debes seleccionar un rol válido.');
  }

  if (!in_array($user_status, [1, 2], true)) {
    $messageHandler->error('Debes seleccionar un estado válido.');
  }

  if (!$messageHandler->hasMessagesOfType('danger')) {
    $hashed_password = $encryption->hashPassword($password);

    $query     = 'INSERT INTO users (user_name, user_email, user_role, user_status, user_password, user_updated)
                  VALUES (:user_name, :user_email, :user_role, :user_status, :user_password, NOW())';
    $statement = $connect->prepare($query);
    $ok        = $statement->execute([
      ':user_name'     => $user_name,
      ':user_email'    => $user_email,
      ':user_role'     => $user_role,
      ':user_status'   => $user_status,
      ':user_password' => $hashed_password,
    ]);

    if ($ok) {
      $log->logAction($_SESSION['user_id'], 'Crear usuario', "Usuario creado: {$user_name}");
      $messageHandler->success('El nuevo usuario se creó correctamente.', 'toast');
      header('Location: list.php');
      exit();
    }

    $messageHandler->error('Hubo un error al intentar insertar el nuevo usuario.');
  }
}

/* ========== Theme config ========= */
$theme_title = 'Usuario nuevo';
$theme_path  = 'user-new';
include BASE_DIR_ADMIN . '/views/users/new.view.php';
/* ================================= */
