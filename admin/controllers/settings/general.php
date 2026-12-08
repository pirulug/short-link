<?php

require_once __DIR__ . '/../../core.php';

$accessControl->require_login(SITE_URL_ADMIN . '/controllers/login.php');
$accessControl->check_access([1], SITE_URL . '/404.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $st_sitename    = cleardata($_POST['st_sitename'] ?? '');
  $st_description = cleardata($_POST['st_description'] ?? '');

  $rawKeywords = (string) ($_POST['st_keywords'] ?? '');
  $decoded     = json_decode($rawKeywords, true);

  if (is_array($decoded)) {
    $st_keywords_values   = array_filter(array_map(fn($k) => cleardata($k['value'] ?? ''), $decoded));
    $st_keywords_imploded = implode(', ', $st_keywords_values);
  } else {
    $st_keywords_imploded = cleardata($rawKeywords);
  }

  $st_facebook  = cleardata($_POST['st_facebook'] ?? '');
  $st_twitter   = cleardata($_POST['st_twitter'] ?? '');
  $st_instagram = cleardata($_POST['st_instagram'] ?? '');
  $st_youtube   = cleardata($_POST['st_youtube'] ?? '');

  $query = 'UPDATE settings SET
            st_sitename = :st_sitename,
            st_description = :st_description,
            st_keywords = :st_keywords,
            st_facebook = :st_facebook,
            st_twitter = :st_twitter,
            st_instagram = :st_instagram,
            st_youtube = :st_youtube';

  $stmt = $connect->prepare($query);
  $stmt->execute([
    ':st_sitename'    => $st_sitename,
    ':st_description' => $st_description,
    ':st_keywords'    => $st_keywords_imploded,
    ':st_facebook'    => $st_facebook,
    ':st_twitter'     => $st_twitter,
    ':st_instagram'   => $st_instagram,
    ':st_youtube'     => $st_youtube,
  ]);

  $log->logAction($_SESSION['user_id'], 'Configuración', 'Configuración general actualizada.');
  $messageHandler->success('Configuración actualizada correctamente.', 'toast');
  header('Location: general.php');
  exit();
}

$settings = $connect->query('SELECT * FROM settings LIMIT 1')->fetch(PDO::FETCH_OBJ);

/* ========== Theme config ========= */
$theme_title = 'Configuración general';
$theme_path  = 'general';
include BASE_DIR_ADMIN . '/views/settings/general.view.php';
/* ================================= */
