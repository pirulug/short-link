<?php

require_once __DIR__ . '/../../core.php';

$accessControl->require_login(SITE_URL_ADMIN . '/controllers/login.php');
$accessControl->check_access([1, 2], SITE_URL . '/404.php');

if (empty($_GET['id'])) {
  $messageHandler->error('ID de enlace no proporcionado.');
  header('Location: list.php');
  exit();
}

$decryptedId = $encryption->safeDecrypt((string) $_GET['id']);
if ($decryptedId === null || !ctype_digit($decryptedId)) {
  $messageHandler->error('ID de enlace inválido.');
  header('Location: list.php');
  exit();
}

$id   = (int) $decryptedId;
$stmt = $connect->prepare('SELECT * FROM links WHERE id = :id LIMIT 1');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$link = $stmt->fetch(PDO::FETCH_OBJ);

if (!$link) {
  $messageHandler->error('Enlace no encontrado.');
  header('Location: list.php');
  exit();
}

try {
  $connect->beginTransaction();

  $delTelemetry = $connect->prepare('DELETE FROM telemetry WHERE short_link = :short');
  $delTelemetry->execute([':short' => $link->short]);

  $delLink = $connect->prepare('DELETE FROM links WHERE id = :id');
  $delLink->execute([':id' => $id]);

  $connect->commit();

  $log->logAction($_SESSION['user_id'], 'Eliminar enlace', "Enlace eliminado: {$link->short}");
  $messageHandler->success('Enlace eliminado correctamente.', 'toast');
} catch (Throwable $e) {
  if ($connect->inTransaction()) {
    $connect->rollBack();
  }
  error_log('Error deleting link: ' . $e->getMessage());
  $messageHandler->error('No se pudo eliminar el enlace.');
}

header('Location: list.php');
exit();
