<?php

require_once __DIR__ . '/../../core.php';

$accessControl->require_login(SITE_URL_ADMIN . '/controllers/login.php');
$accessControl->check_access([1, 2], SITE_URL . '/404.php');

$title = '';
$link  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = cleardata($_POST['title'] ?? '');
  $link  = trim((string) ($_POST['link'] ?? ''));

  if ($title === '') {
    $messageHandler->error('El título no debe estar vacío.');
  }

  if ($link === '') {
    $messageHandler->error('El enlace no debe estar vacío.');
  } elseif (!isValidHttpUrl($link)) {
    $messageHandler->error('El enlace no es válido. Debe comenzar con http:// o https://.');
  }

  if (!$messageHandler->hasMessagesOfType('danger')) {
    $short = getUniqueHash($connect);

    $stmt = $connect->prepare('INSERT INTO links (title, link, short) VALUES (:title, :link, :short)');
    $stmt->bindValue(':title', $title, PDO::PARAM_STR);
    $stmt->bindValue(':link', $link, PDO::PARAM_STR);
    $stmt->bindValue(':short', $short, PDO::PARAM_STR);

    if ($stmt->execute()) {
      $log->logAction($_SESSION['user_id'], 'Crear enlace', "Enlace corto creado: {$short}");
      $messageHandler->success('El nuevo enlace se creó correctamente.', 'toast');
      header('Location: list.php');
      exit();
    }

    $messageHandler->error('Hubo un error al intentar insertar el nuevo enlace.');
  }
}

/* ========== Theme config ========= */
$theme_title = 'Nuevo enlace';
$theme_path  = 'link-new';
include BASE_DIR_ADMIN . '/views/links/new.view.php';
/* ================================= */
