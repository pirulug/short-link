<?php

require_once __DIR__ . '/core.php';

$short = trim((string) ($_GET['short'] ?? ''));

if ($short === '' || !preg_match('/^[a-zA-Z0-9]{4,50}$/', $short)) {
  http_response_code(404);
  $pageTitle     = 'Enlace no encontrado';
  $errorMessage  = 'El enlace corto proporcionado no es válido.';
  include __DIR__ . '/views/404.view.php';
  exit();
}

// Consulta para obtener el enlace original
$stmt = $connect->prepare('SELECT * FROM links WHERE short = :short LIMIT 1');
$stmt->bindValue(':short', $short, PDO::PARAM_STR);
$stmt->execute();
$link = $stmt->fetch(PDO::FETCH_OBJ);

if (!$link || !isValidHttpUrl((string) $link->link)) {
  http_response_code(404);
  $pageTitle    = 'Enlace no encontrado';
  $errorMessage = 'El enlace corto que buscas no existe o fue eliminado.';
  include __DIR__ . '/views/404.view.php';
  exit();
}

// Registrar telemetría de forma segura antes de redirigir
try {
  $userIp     = getClientIp();
  $userAgent  = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
  $accessTime = date('Y-m-d H:i:s');
  $referer    = mb_substr((string) ($_SERVER['HTTP_REFERER'] ?? 'Direct'), 0, 512);
  $location   = getApproximateLocation($userIp);

  $device  = getDeviceType($userAgent);
  $os      = getOperatingSystem($userAgent);
  $browser = getBrowser($userAgent);

  $telemetryQuery = 'INSERT INTO telemetry (short_link, ip_address, country, city, device, operating_system, browser, access_time, referer)
                     VALUES (:short, :ip, :country, :city, :device, :os, :browser, :time, :referer)';
  $telemetryStmt  = $connect->prepare($telemetryQuery);
  $telemetryStmt->execute([
    ':short'   => $short,
    ':ip'      => mb_substr($userIp, 0, 45),
    ':country' => $location['country'],
    ':city'    => $location['city'],
    ':device'  => $device,
    ':os'      => $os,
    ':browser' => $browser,
    ':time'    => $accessTime,
    ':referer' => $referer,
  ]);
} catch (Throwable $e) {
  error_log('Telemetry error in link.php: ' . $e->getMessage());
}

header('Location: ' . $link->link, true, 302);
exit();

function getClientIp(): string {
  $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
  return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function getApproximateLocation(string $ip): array {
  if ($ip === '127.0.0.1' || $ip === '::1') {
    return ['country' => 'Local', 'city' => 'Localhost'];
  }
  return ['country' => 'Unknown', 'city' => 'Unknown'];
}

function getDeviceType(string $userAgent): string {
  if (preg_match('/tablet|ipad|playbook|silk/i', $userAgent)) {
    return 'Tablet';
  }
  if (preg_match('/mobile|iphone|ipod|android.*mobile|windows phone|blackberry/i', $userAgent)) {
    return 'Mobile';
  }
  if (preg_match('/bot|crawl|spider|slurp/i', $userAgent)) {
    return 'Bot';
  }
  return 'Desktop';
}

function getOperatingSystem(string $userAgent): string {
  $osArray = [
    'Windows NT 10.0' => 'Windows 10/11',
    'Windows NT 6.3'  => 'Windows 8.1',
    'Windows NT 6.2'  => 'Windows 8',
    'Windows NT 6.1'  => 'Windows 7',
    'Android'         => 'Android',
    'iPhone'          => 'iOS',
    'iPad'            => 'iPadOS',
    'iPod'            => 'iOS',
    'Macintosh'       => 'macOS',
    'Linux'           => 'Linux',
  ];

  foreach ($osArray as $key => $value) {
    if (stripos($userAgent, $key) !== false) {
      return $value;
    }
  }
  return 'Unknown';
}

function getBrowser(string $userAgent): string {
  $browserArray = [
    'Edg/'        => 'Edge',
    'Edge'        => 'Edge',
    'OPR/'        => 'Opera',
    'Opera'       => 'Opera',
    'Firefox'     => 'Firefox',
    'Chrome'      => 'Chrome',
    'Safari'      => 'Safari',
    'MSIE'        => 'Internet Explorer',
    'Trident/7.0' => 'Internet Explorer 11',
  ];

  foreach ($browserArray as $key => $value) {
    if (stripos($userAgent, $key) !== false) {
      return $value;
    }
  }
  return 'Unknown';
}
