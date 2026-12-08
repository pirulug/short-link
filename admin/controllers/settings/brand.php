<?php

require_once __DIR__ . '/../../core.php';

$accessControl->require_login(SITE_URL_ADMIN . '/controllers/login.php');
$accessControl->check_access([1], SITE_URL . '/404.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $uploadsPath = BASE_DIR . '/uploads/site/';

  $st_favicon   = uploadSiteImage('st_favicon', (string) ($_POST['st_favicon_save'] ?? ''), $uploadsPath);
  $st_whitelogo = uploadSiteImage('st_whitelogo', (string) ($_POST['st_whitelogo_save'] ?? ''), $uploadsPath);
  $st_darklogo  = uploadSiteImage('st_darklogo', (string) ($_POST['st_darklogo_save'] ?? ''), $uploadsPath);

  $query = 'UPDATE brand SET
            st_favicon = :st_favicon,
            st_whitelogo = :st_whitelogo,
            st_darklogo = :st_darklogo';

  $statement = $connect->prepare($query);
  $statement->execute([
    ':st_favicon'   => $st_favicon,
    ':st_whitelogo' => $st_whitelogo,
    ':st_darklogo'  => $st_darklogo,
  ]);

  $log->logAction($_SESSION['user_id'], 'Brand', 'Imágenes de marca actualizadas.');
  $messageHandler->success('Se actualizaron las imágenes correctamente.', 'toast');
  header('Location: brand.php');
  exit();
}

$brand = $connect->query('SELECT * FROM brand LIMIT 1')->fetch(PDO::FETCH_OBJ);

/* ========== Theme config ========= */
$theme_title = 'Marca y logotipos';
$theme_path  = 'brand';
include BASE_DIR_ADMIN . '/views/settings/brand.view.php';
/* ================================= */
