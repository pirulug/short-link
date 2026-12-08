<?php

require_once __DIR__ . '/../../core.php';

$accessControl->require_login(SITE_URL_ADMIN . '/controllers/login.php');
$accessControl->check_access([1, 2], SITE_URL . '/404.php');

$search = trim((string) ($_GET['search'] ?? ''));
$page   = max(1, (int) ($_GET['page'] ?? 1));
$limit  = 10;
$offset = ($page - 1) * $limit;

$searchColumns        = ['title', 'link', 'short'];
$additionalConditions = [];

$total_results = getTotalResults('links', $searchColumns, $search, $additionalConditions, $connect);
$total_pages   = max(1, (int) ceil($total_results / $limit));

if ($page > $total_pages) {
  $page   = $total_pages;
  $offset = ($page - 1) * $limit;
}

$links = getPaginatedResults('links', $searchColumns, $search, $additionalConditions, $limit, $offset, $connect);

// Obtener conteo de clics para los enlaces mostrados
$clicksByShort = [];
if (!empty($links)) {
  $shorts       = array_map(fn($l) => $l->short, $links);
  $placeholders = implode(',', array_fill(0, count($shorts), '?'));
  $stmtClicks   = $connect->prepare("SELECT short_link, COUNT(*) AS total FROM telemetry WHERE short_link IN ({$placeholders}) GROUP BY short_link");
  $stmtClicks->execute($shorts);
  foreach ($stmtClicks->fetchAll(PDO::FETCH_OBJ) as $row) {
    $clicksByShort[$row->short_link] = (int) $row->total;
  }
}

/* ========== Theme config ========= */
$theme_title = 'Lista de enlaces';
$theme_path  = 'link-list';
include BASE_DIR_ADMIN . '/views/links/list.view.php';
/* ================================= */
