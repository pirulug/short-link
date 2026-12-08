<?php

require_once __DIR__ . '/../../core.php';

$accessControl->require_login(SITE_URL_ADMIN . '/controllers/login.php');
$accessControl->check_access([1, 2], SITE_URL . '/404.php');

if (empty($_GET['id'])) {
  $messageHandler->error('ID de usuario no proporcionado.');
  header('Location: list.php');
  exit();
}

$decryptedId = $encryption->safeDecrypt((string) $_GET['id']);
if ($decryptedId === null || !ctype_digit($decryptedId)) {
  $messageHandler->error('ID de usuario inválido.');
  header('Location: list.php');
  exit();
}

$id   = (int) $decryptedId;
$stmt = $connect->prepare('SELECT * FROM users WHERE user_id = :user_id LIMIT 1');
$stmt->bindValue(':user_id', $id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_OBJ);

if (!$user) {
  $messageHandler->error('Usuario no encontrado.');
  header('Location: list.php');
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_name     = cleardata($_POST['user_name'] ?? '');
  $user_email    = cleardata($_POST['user_email'] ?? '');
  $user_role     = (int) ($_POST['user_role'] ?? 0);
  $user_status   = (int) ($_POST['user_status'] ?? 0);
  $user_password = trim((string) ($_POST['user_password'] ?? ''));

  if (strlen($user_name) < 4) {
    $messageHandler->error('El nombre de usuario debe tener al menos 4 caracteres.');
  } else {
    $statement = $connect->prepare('SELECT 1 FROM users WHERE user_name = :user_name AND user_id != :user_id LIMIT 1');
    $statement->execute([':user_name' => $user_name, ':user_id' => $id]);
    if ($statement->fetchColumn()) {
      $messageHandler->error('El nombre de usuario ya está en uso.');
    }
  }

  if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
    $messageHandler->error('El email ingresado no es válido.');
  } else {
    $statement = $connect->prepare('SELECT 1 FROM users WHERE user_email = :user_email AND user_id != :user_id LIMIT 1');
    $statement->execute([':user_email' => $user_email, ':user_id' => $id]);
    if ($statement->fetchColumn()) {
      $messageHandler->error('El correo electrónico ya está registrado.');
    }
  }

  $passwordToSave = $user->user_password;
  if ($user_password !== '') {
    if (strlen($user_password) < 6) {
      $messageHandler->error('La contraseña debe tener al menos 6 caracteres.');
    } else {
      $passwordToSave = $encryption->hashPassword($user_password);
    }
  }

  if (!in_array($user_role, [1, 2], true)) {
    $messageHandler->error('Debes seleccionar un rol válido.');
  }

  if (!in_array($user_status, [1, 2], true)) {
    $messageHandler->error('Debes seleccionar un estado válido.');
  }

  if (!$messageHandler->hasMessagesOfType('danger')) {
    $query = 'UPDATE users
              SET user_name = :user_name,
                  user_email = :user_email,
                  user_role = :user_role,
                  user_status = :user_status,
                  user_password = :user_password,
                  user_updated = NOW()
              WHERE user_id = :user_id';
    $stmt  = $connect->prepare($query);
    $stmt->execute([
      ':user_name'     => $user_name,
      ':user_email'    => $user_email,
      ':user_role'     => $user_role,
      ':user_status'   => $user_status,
      ':user_password' => $passwordToSave,
      ':user_id'       => $id,
    ]);

    $log->logAction($_SESSION['user_id'], 'Editar usuario', "Usuario actualizado ID: {$id}");
    $messageHandler->success('Usuario actualizado correctamente.', 'toast');
    header('Location: list.php');
    exit();
  }
}

/* ========== Theme config ========= */
$theme_title = 'Editar usuario';
$theme_path  = 'user-list';
include BASE_DIR_ADMIN . '/views/users/edit.view.php';
/* ================================= */
