<?php

require_once BASE_DIR . '/libs/AntiXSS.php';

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
  session_start();
}

function e($value): string {
  return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function isValidHttpUrl(string $url): bool {
  if (!filter_var($url, FILTER_VALIDATE_URL)) {
    return false;
  }
  $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
  return in_array($scheme, ['http', 'https'], true);
}

function check_access(PDO $connect) {
  if (empty($_SESSION['user_name'])) {
    return false;
  }
  $stmt = $connect->prepare('SELECT * FROM users WHERE user_name = :user_name AND user_status = 1 LIMIT 1');
  $stmt->bindValue(':user_name', (string) $_SESSION['user_name'], PDO::PARAM_STR);
  $stmt->execute();
  return $stmt->fetch(PDO::FETCH_ASSOC);
}

function cleardata($data): string {
  $antiXss = new AntiXSS();
  return $antiXss->clean($data);
}

function isUserLoggedIn(): bool {
  return isset($_SESSION['signedin']) && $_SESSION['signedin'] === true && !empty($_SESSION['user_id']);
}

function get_user_session_information(PDO $connect) {
  if (empty($_SESSION['user_id'])) {
    return false;
  }
  $stmt = $connect->prepare('SELECT * FROM users WHERE user_id = :user_id LIMIT 1');
  $stmt->bindValue(':user_id', (int) $_SESSION['user_id'], PDO::PARAM_INT);
  $stmt->execute();
  $user = $stmt->fetch(PDO::FETCH_OBJ);
  return $user ?: false;
}

/* ------------------ */
// Manejo de Block
/* ------------------ */
$blocks = [];

function blockStart(string $name): void {
  ob_start();
}

function blockEnd(string $name): void {
  global $blocks;
  $blocks[$name] = ob_get_clean();
}

function block(string $name): void {
  global $blocks;
  if (isset($blocks[$name])) {
    echo $blocks[$name];
  }
}

/* --------------- */
// Paginador
/* --------------- */

function validateSqlIdentifier(string $identifier): string {
  if (!preg_match('/^[a-zA-Z0-9_]+$/', $identifier)) {
    throw new InvalidArgumentException("Identificador SQL inválido: {$identifier}");
  }
  return $identifier;
}

function getPaginatedResults(
  string $table,
  array $searchColumns,
  string $searchTerm,
  array $additionalConditions,
  int $limit,
  int $offset,
  PDO $connect,
  string $orderColumn = 'id',
  string $orderDirection = 'DESC'
): array {
  $table          = validateSqlIdentifier($table);
  $orderColumn    = validateSqlIdentifier($orderColumn);
  $orderDirection = strtoupper($orderDirection) === 'ASC' ? 'ASC' : 'DESC';
  $limit          = max(1, $limit);
  $offset         = max(0, $offset);

  $searchLike = "%{$searchTerm}%";
  $whereParts = [];
  foreach (array_values($searchColumns) as $idx => $column) {
    $col          = validateSqlIdentifier($column);
    $whereParts[] = "{$col} LIKE :searchTerm{$idx}";
  }

  $query = "SELECT * FROM {$table} WHERE (" . implode(' OR ', $whereParts) . ')';

  foreach ($additionalConditions as $condition) {
    $query .= ' AND ' . $condition['sql'];
  }

  $query .= " ORDER BY {$orderColumn} {$orderDirection} LIMIT :limit OFFSET :offset";

  $stmt = $connect->prepare($query);
  foreach (array_values($searchColumns) as $idx => $column) {
    $stmt->bindValue(":searchTerm{$idx}", $searchLike, PDO::PARAM_STR);
  }
  $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

  foreach ($additionalConditions as $condition) {
    if (isset($condition['value'])) {
      $stmt->bindValue($condition['param'], $condition['value'], $condition['type']);
    }
  }

  $stmt->execute();
  return $stmt->fetchAll(PDO::FETCH_OBJ);
}

function getTotalResults(string $table, array $searchColumns, string $searchTerm, array $additionalConditions, PDO $connect): int {
  $table      = validateSqlIdentifier($table);
  $searchLike = "%{$searchTerm}%";
  $whereParts = [];
  foreach (array_values($searchColumns) as $idx => $column) {
    $col          = validateSqlIdentifier($column);
    $whereParts[] = "{$col} LIKE :searchTerm{$idx}";
  }

  $query = "SELECT COUNT(*) as total FROM {$table} WHERE (" . implode(' OR ', $whereParts) . ')';

  foreach ($additionalConditions as $condition) {
    $query .= ' AND ' . $condition['sql'];
  }

  $stmt = $connect->prepare($query);
  foreach (array_values($searchColumns) as $idx => $column) {
    $stmt->bindValue(":searchTerm{$idx}", $searchLike, PDO::PARAM_STR);
  }

  foreach ($additionalConditions as $condition) {
    if (isset($condition['value'])) {
      $stmt->bindValue($condition['param'], $condition['value'], $condition['type']);
    }
  }

  $stmt->execute();
  $result = $stmt->fetch(PDO::FETCH_OBJ);
  return (int) ($result->total ?? 0);
}

function renderPagination(int $offset, int $limit, int $total_results, int $page, string $search, int $total_pages): void {
  $safeSearch = urlencode($search);
  $from       = $total_results > 0 ? ($offset + 1) : 0;
  $to         = $total_results > 0 ? min($offset + $limit, $total_results) : 0;

  echo '<div class="row align-items-center mt-3">
          <div class="col-md-6">
            <p class="mb-0 text-muted">Mostrando ' . $from . ' a ' . $to . ' de ' . $total_results . ' entradas</p>
          </div>
          <div class="col-md-6">
            <ul class="pagination justify-content-end mb-0">';

  if ($total_pages > 1) {
    if ($page > 1) {
      echo '<li class="page-item">
              <a class="page-link" href="?search=' . $safeSearch . '&page=' . ($page - 1) . '">Anterior</a>
            </li>';
    }

    if ($page > 3) {
      echo '<li class="page-item">
              <a class="page-link" href="?search=' . $safeSearch . '&page=1">1</a>
            </li>';
      if ($page > 4) {
        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
      }
    }

    for ($i = max(1, $page - 2); $i <= min($page + 2, $total_pages); $i++) {
      $active = ($i === $page) ? ' active' : '';
      echo '<li class="page-item' . $active . '">
              <a class="page-link" href="?search=' . $safeSearch . '&page=' . $i . '">' . $i . '</a>
            </li>';
    }

    if ($page < $total_pages - 2) {
      if ($page < $total_pages - 3) {
        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
      }
      echo '<li class="page-item">
              <a class="page-link" href="?search=' . $safeSearch . '&page=' . $total_pages . '">' . $total_pages . '</a>
            </li>';
    }

    if ($page < $total_pages) {
      echo '<li class="page-item">
              <a class="page-link" href="?search=' . $safeSearch . '&page=' . ($page + 1) . '">Siguiente</a>
            </li>';
    }
  }

  echo '</ul>
        </div>
      </div>';
}

/* --------------- */
// Gravatar
/* --------------- */

function getGravatar(string $email, int $s = 150, string $d = 'mp', string $r = 'g', bool $img = false, array $atts = []): string {
  $url = 'https://www.gravatar.com/avatar/';
  $url .= md5(strtolower(trim($email)));
  $url .= "?s={$s}&d={$d}&r={$r}";
  if ($img) {
    $html = '<img src="' . e($url) . '"';
    foreach ($atts as $key => $val) {
      $html .= ' ' . e($key) . '="' . e($val) . '"';
    }
    $html .= ' />';
    return $html;
  }
  return $url;
}

/**
 * Cargar imágenes del sitio con validación estricta de extensión, tamaño y MIME.
 */
function uploadSiteImage(string $fieldName, string $savedValue, string $uploadsPath): string {
  if (empty($_FILES[$fieldName]['name']) || ($_FILES[$fieldName]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    return $savedValue;
  }

  $maxBytes = 2 * 1024 * 1024; // 2 MB
  if (($_FILES[$fieldName]['size'] ?? 0) > $maxBytes) {
    return $savedValue;
  }

  $allowedExt = ['png', 'jpg', 'jpeg', 'gif', 'webp', 'ico'];
  $ext        = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, $allowedExt, true)) {
    return $savedValue;
  }

  $tmpName = $_FILES[$fieldName]['tmp_name'];
  $allowedMime = [
    'image/png',
    'image/jpeg',
    'image/gif',
    'image/webp',
    'image/x-icon',
    'image/vnd.microsoft.icon',
  ];

  if (function_exists('finfo_open')) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = $finfo ? finfo_file($finfo, $tmpName) : '';
    if ($finfo) {
      finfo_close($finfo);
    }
    if (!in_array($mime, $allowedMime, true)) {
      return $savedValue;
    }
  }

  $safeFieldName = preg_replace('/[^a-zA-Z0-9_-]/', '', $fieldName);
  if (!is_dir($uploadsPath)) {
    mkdir($uploadsPath, 0755, true);
  }

  $targetFile = rtrim($uploadsPath, '/\\') . DIRECTORY_SEPARATOR . $safeFieldName . '.' . $ext;
  if (move_uploaded_file($tmpName, $targetFile)) {
    return '/uploads/site/' . $safeFieldName . '.' . $ext;
  }

  return $savedValue;
}

/**
 * Tiempo transcurrido desde una fecha.
 */
function tiempoDesdeCambio(string $fechaCambio): string {
  $cambio             = new DateTime($fechaCambio);
  $actual             = new DateTime();
  $diferencia         = $actual->diff($cambio);
  $diferenciaSegundos = max(0, $actual->getTimestamp() - $cambio->getTimestamp());

  if ($diferenciaSegundos < 60) {
    return 'Hace ' . $diferenciaSegundos . ' segundos';
  } elseif ($diferenciaSegundos < 3600) {
    return 'Hace ' . (int) floor($diferenciaSegundos / 60) . ' minutos';
  } elseif ($diferenciaSegundos < 86400) {
    return 'Hace ' . (int) floor($diferenciaSegundos / 3600) . ' horas';
  } elseif ($diferenciaSegundos < 604800) {
    return 'Hace ' . (int) floor($diferenciaSegundos / 86400) . ' días';
  } elseif ($diferencia->y > 0) {
    return 'Hace ' . $diferencia->y . ' años';
  } elseif ($diferencia->m > 0) {
    return 'Hace ' . $diferencia->m . ' meses';
  } elseif ($diferencia->d >= 7) {
    return 'Hace ' . (int) floor($diferencia->d / 7) . ' semanas';
  }
  return 'Hace ' . $diferencia->d . ' días';
}

/* --------------- */
// HASH UNICO
/* --------------- */

function getUniqueHash(PDO $connect): string {
  $length   = defined('LENGTH_HASH') ? max(4, (int) LENGTH_HASH) : 6;
  $attempts = 0;

  do {
    $short = getRandomString($length);
    $attempts++;
    logMessage("Intento {$attempts}: Hash generado '{$short}' con longitud {$length}");

    if (hashExists($short, $connect)) {
      logMessage('Colisión detectada. Aumentando longitud del hash...');
      $length++;
      $exists = true;
    } else {
      $exists = false;
    }
  } while ($exists);

  logMessage("Hash único generado: '{$short}' con longitud final {$length}");
  return $short;
}

function hashExists(string $short, PDO $connect): bool {
  $statement = $connect->prepare('SELECT 1 FROM links WHERE short = :short LIMIT 1');
  $statement->execute([':short' => $short]);
  return (bool) $statement->fetchColumn();
}

function getRandomString(int $length): string {
  $source       = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
  $sourceLength = strlen($source);
  $randomString = '';

  for ($i = 0; $i < $length; $i++) {
    $randomString .= $source[random_int(0, $sourceLength - 1)];
  }

  return $randomString;
}

function logMessage(string $message): void {
  $logDir  = BASE_DIR . '/log';
  $logFile = $logDir . '/hash_generation.log';
  if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
  }
  @file_put_contents($logFile, date('Y-m-d H:i:s') . ' - ' . $message . PHP_EOL, FILE_APPEND | LOCK_EX);
}
