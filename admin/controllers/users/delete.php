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

$id = (int) $decryptedId;

if ($id === (int) $_SESSION['user_id']) {
  $messageHandler->error('No puedes eliminar tu propia cuenta.');
  header('Location: list.php');
  exit();
}

$stmt = $connect->prepare('SELECT user_id, user_name FROM users WHERE user_id = :user_id LIMIT 1');
$stmt->bindValue(':user_id', $id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_OBJ);

if (!$user) {
  $messageHandler->error('Usuario no encontrado.');
  header('Location: list.php');
  exit();
}

$statement = $connect->prepare('DELETE FROM users WHERE user_id = :id');
$statement->execute([':id' => $id]);

$log->logAction($_SESSION['user_id'], 'Eliminar usuario', "Usuario eliminado: {$user->user_name}");
$messageHandler->success('Usuario eliminado correctamente.', 'toast');
header('Location: list.php');
exit();
