<?php

require_once __DIR__ . '/../../core.php';

$accessControl->require_login(SITE_URL_ADMIN . '/controllers/login.php');
$accessControl->check_access([1, 2], SITE_URL . '/404.php');

$search = trim((string) ($_GET['search'] ?? ''));
$page   = max(1, (int) ($_GET['page'] ?? 1));
$limit  = 10;
$offset = ($page - 1) * $limit;

$orderColumn    = 'user_id';
$orderDirection = 'DESC';
$currentUserId  = (int) $_SESSION['user_id'];

$searchColumns        = ['user_name', 'user_email'];
$additionalConditions = [
  [
    'sql'   => 'user_role != 0',
    'param' => null,
    'value' => null,
    'type'  => null,
  ],
  [
    'sql'   => 'user_id != :currentUserId',
    'param' => ':currentUserId',
    'value' => $currentUserId,
    'type'  => PDO::PARAM_INT,
  ],
];

$total_results = getTotalResults('users', $searchColumns, $search, $additionalConditions, $connect);
$total_pages   = max(1, (int) ceil($total_results / $limit));

if ($page > $total_pages) {
  $page   = $total_pages;
  $offset = ($page - 1) * $limit;
}

$users = getPaginatedResults('users', $searchColumns, $search, $additionalConditions, $limit, $offset, $connect, $orderColumn, $orderDirection);

/* ========== Theme config ========= */
$theme_title = 'Lista de usuarios';
$theme_path  = 'user-list';
include BASE_DIR_ADMIN . '/views/users/list.view.php';
/* ================================= */
