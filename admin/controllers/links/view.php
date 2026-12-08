<?php

require_once __DIR__ . '/../../core.php';

$accessControl->require_login(SITE_URL_ADMIN . '/controllers/login.php');
$accessControl->check_access([1, 2], SITE_URL . '/404.php');

$shot = trim((string) ($_GET['shot'] ?? $_GET['short'] ?? ''));

if ($shot === '' || !preg_match('/^[a-zA-Z0-9]{4,50}$/', $shot)) {
  $messageHandler->error('Código de enlace inválido.');
  header('Location: list.php');
  exit();
}

$stmtLink = $connect->prepare('SELECT * FROM links WHERE short = :short LIMIT 1');
$stmtLink->execute([':short' => $shot]);
$linkInfo = $stmtLink->fetch(PDO::FETCH_OBJ);

if (!$linkInfo) {
  $messageHandler->error('Enlace no encontrado.');
  header('Location: list.php');
  exit();
}

$today        = new DateTime();
$currentYear  = (int) $today->format('Y');
$currentMonth = (int) $today->format('m');
$startYear    = $currentYear - 10;

// Total de clics del enlace
$stmtTotal = $connect->prepare('SELECT COUNT(*) FROM telemetry WHERE short_link = :short_link');
$stmtTotal->execute([':short_link' => $shot]);
$total_clicks = (int) $stmtTotal->fetchColumn();

// Datos por día (mes actual)
$sql_day  = 'SELECT DAY(access_time) AS day, COUNT(*) AS count
             FROM telemetry
             WHERE YEAR(access_time) = :year AND MONTH(access_time) = :month AND short_link = :short_link
             GROUP BY DAY(access_time)
             ORDER BY DAY(access_time) ASC';
$stmt_day = $connect->prepare($sql_day);
$stmt_day->execute([':year' => $currentYear, ':month' => $currentMonth, ':short_link' => $shot]);
$data_day = $stmt_day->fetchAll(PDO::FETCH_ASSOC);

// Datos por mes (año actual)
$sql_month  = 'SELECT MONTH(access_time) AS month, COUNT(*) AS count
               FROM telemetry
               WHERE YEAR(access_time) = :year AND short_link = :short_link
               GROUP BY MONTH(access_time)
               ORDER BY MONTH(access_time) ASC';
$stmt_month = $connect->prepare($sql_month);
$stmt_month->execute([':year' => $currentYear, ':short_link' => $shot]);
$data_month = $stmt_month->fetchAll(PDO::FETCH_ASSOC);

// Datos por año (últimos 10 años)
$sql_year  = 'SELECT YEAR(access_time) AS year, COUNT(*) AS count
              FROM telemetry
              WHERE YEAR(access_time) BETWEEN :start_year AND :end_year AND short_link = :short_link
              GROUP BY YEAR(access_time)
              ORDER BY YEAR(access_time) ASC';
$stmt_year = $connect->prepare($sql_year);
$stmt_year->execute([':start_year' => $startYear, ':end_year' => $currentYear, ':short_link' => $shot]);
$data_year = $stmt_year->fetchAll(PDO::FETCH_ASSOC);

/* ========== Theme config ========= */
$theme_title = 'Estadísticas del enlace';
$theme_path  = 'link-list';
include BASE_DIR_ADMIN . '/views/links/view.view.php';
/* ================================= */
