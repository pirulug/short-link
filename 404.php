<?php

require_once __DIR__ . '/core.php';

http_response_code(404);

$errorMessage = 'La página que buscas no existe o no tienes permisos para acceder.';
if (!empty($_SESSION['access_message'])) {
  $errorMessage = (string) $_SESSION['access_message'];
  unset($_SESSION['access_message']);
}

$pageTitle = 'Página no encontrada';
include __DIR__ . '/views/404.view.php';
