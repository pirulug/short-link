<?php

require_once BASE_DIR . '/libs/AntiXSS.php';

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
  session_start();
}

function connect(): ?PDO {
  try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    return new PDO($dsn, DB_USER, DB_PASS, [
      PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
      PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
  } catch (PDOException $e) {
    error_log('Database connection error: ' . $e->getMessage());
    return null;
  }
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

function get_user_session_information(PDO $connect) {
  if (empty($_SESSION['user_name'])) {
    return false;
  }
  $stmt = $connect->prepare('SELECT * FROM users WHERE user_name = :user_name LIMIT 1');
  $stmt->bindValue(':user_name', (string) $_SESSION['user_name'], PDO::PARAM_STR);
  $stmt->execute();
  $user = $stmt->fetch(PDO::FETCH_OBJ);
  return $user ?: false;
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

function getPaginatedResults(string $table, array $searchColumns, string $searchTerm, array $additionalConditions, int $limit, int $offset, PDO $connect): array {
  $table  = validateSqlIdentifier($table);
  $limit  = max(1, $limit);
  $offset = max(0, $offset);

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

  $query .= ' LIMIT :limit OFFSET :offset';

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
// Mensajes (compatibilidad con MessageHandler)
/* --------------- */

function add_message(string $message, string $type = 'success'): void {
  $handler = new MessageHandler();
  $handler->addMessage($message, $type);
}

function display_messages(): void {
  $handler = new MessageHandler();
  $handler->displayMessages();
}

function has_error_messages(): bool {
  $handler = new MessageHandler();
  return $handler->hasMessagesOfType('danger');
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
