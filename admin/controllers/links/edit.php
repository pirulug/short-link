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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title   = cleardata($_POST['title'] ?? '');
  $linkUrl = trim((string) ($_POST['link'] ?? ''));

  if ($title === '') {
    $messageHandler->error('El título no debe estar vacío.');
  }

  if ($linkUrl === '') {
    $messageHandler->error('El enlace no debe estar vacío.');
  } elseif (!isValidHttpUrl($linkUrl)) {
    $messageHandler->error('El enlace no es válido. Debe comenzar con http:// o https://.');
  }

  if (!$messageHandler->hasMessagesOfType('danger')) {
    $updateStmt = $connect->prepare('UPDATE links SET title = :title, link = :link WHERE id = :id');
    $updateStmt->bindValue(':title', $title, PDO::PARAM_STR);
    $updateStmt->bindValue(':link', $linkUrl, PDO::PARAM_STR);
    $updateStmt->bindValue(':id', $id, PDO::PARAM_INT);

    if ($updateStmt->execute()) {
      $log->logAction($_SESSION['user_id'], 'Editar enlace', "Enlace actualizado ID: {$id}");
      $messageHandler->success('El enlace se actualizó correctamente.', 'toast');
      header('Location: list.php');
      exit();
    }

    $messageHandler->error('Hubo un error al intentar actualizar el enlace.');
  }

  // Conservar lo ingresado por el usuario si hubo error de validación
  $link->title = $title;
  $link->link  = $linkUrl;
}

/* ========== Theme config ========= */
$theme_title = 'Editar enlace';
$theme_path  = 'link-list';
include BASE_DIR_ADMIN . '/views/links/edit.view.php';
/* ================================= */
