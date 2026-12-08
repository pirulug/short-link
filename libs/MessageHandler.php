<?php

class MessageHandler {
  private const ALLOWED_TYPES = [
    'primary',
    'secondary',
    'success',
    'danger',
    'warning',
    'info',
    'light',
    'dark',
  ];

  private const TOAST_COLORS = [
    'info'      => 'linear-gradient(to right, #2193b0, #6dd5ed)',
    'success'   => 'linear-gradient(to right, #00b09b, #96c93d)',
    'danger'    => 'linear-gradient(to right, #ff5f6d, #ffc371)',
    'warning'   => 'linear-gradient(to right, #f7b733, #fc4a1a)',
    'primary'   => 'linear-gradient(to right, #3498db, #2980b9)',
    'secondary' => 'linear-gradient(to right, #95a5a6, #7f8c8d)',
    'light'     => 'linear-gradient(to right, #ecf0f1, #bdc3c7)',
    'dark'      => 'linear-gradient(to right, #34495e, #2c3e50)',
  ];

  public function __construct() {
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
      session_start();
    }
  }

  /**
   * Agrega un mensaje de alerta Bootstrap o notificación Toastify.
   */
  public function addMessage(string $message, string $type = 'success', string $method = 'bootstrap'): void {
    $safeType = $this->normalizeType($type);

    if ($method === 'toast') {
      $this->addToast($message, $safeType);
    } else {
      $this->addBootstrapMessage($message, $safeType);
    }
  }

  public function success(string $message, string $method = 'bootstrap'): void {
    $this->addMessage($message, 'success', $method);
  }

  public function error(string $message, string $method = 'bootstrap'): void {
    $this->addMessage($message, 'danger', $method);
  }

  public function warning(string $message, string $method = 'bootstrap'): void {
    $this->addMessage($message, 'warning', $method);
  }

  public function info(string $message, string $method = 'bootstrap'): void {
    $this->addMessage($message, 'info', $method);
  }

  private function normalizeType(string $type): string {
    return in_array($type, self::ALLOWED_TYPES, true) ? $type : 'info';
  }

  private function addBootstrapMessage(string $message, string $type): void {
    if (!isset($_SESSION['messages']) || !is_array($_SESSION['messages'])) {
      $_SESSION['messages'] = [];
    }
    $_SESSION['messages'][] = ['message' => $message, 'type' => $type];
  }

  private function addToast(string $message, string $type): void {
    if (!isset($_SESSION['toasts']) || !is_array($_SESSION['toasts'])) {
      $_SESSION['toasts'] = [];
    }
    $_SESSION['toasts'][] = ['message' => $message, 'type' => $type];
  }

  /**
   * Renderiza los mensajes agrupados como alertas de Bootstrap.
   */
  public function displayMessages(): void {
    if (empty($_SESSION['messages']) || !is_array($_SESSION['messages'])) {
      return;
    }

    $messageGroups = array_fill_keys(self::ALLOWED_TYPES, []);

    foreach ($_SESSION['messages'] as $msg) {
      $type = $this->normalizeType((string) ($msg['type'] ?? 'info'));
      $text = (string) ($msg['message'] ?? '');
      if ($text !== '') {
        $messageGroups[$type][] = $text;
      }
    }

    foreach ($messageGroups as $type => $msgs) {
      if (empty($msgs)) {
        continue;
      }

      $safeType = htmlspecialchars($type, ENT_QUOTES, 'UTF-8');
      echo "<div class=\"alert alert-{$safeType} alert-dismissible fade show\" role=\"alert\">";
      if (count($msgs) === 1) {
        echo htmlspecialchars($msgs[0], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
      } else {
        echo '<ul class="mb-0">';
        foreach ($msgs as $message) {
          echo '<li>' . htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</li>';
        }
        echo '</ul>';
      }
      echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
      echo '</div>';
    }

    unset($_SESSION['messages']);
  }

  /**
   * Renderiza las notificaciones Toastify escapando de forma segura para JS.
   */
  public function displayToasts(): void {
    if (empty($_SESSION['toasts']) || !is_array($_SESSION['toasts'])) {
      return;
    }

    echo "<script>\n";
    echo "document.addEventListener('DOMContentLoaded', function() {\n";
    echo "  if (typeof Toastify !== 'function') return;\n";
    foreach ($_SESSION['toasts'] as $toast) {
      $type    = $this->normalizeType((string) ($toast['type'] ?? 'info'));
      $bgColor = $this->getBackgroundColor($type);
      $payload = json_encode([
        'text'     => (string) ($toast['message'] ?? ''),
        'close'    => true,
        'duration' => 3500,
        'gravity'  => 'top',
        'position' => 'right',
        'style'    => ['background' => $bgColor],
      ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);

      if ($payload !== false) {
        echo "  Toastify({$payload}).showToast();\n";
      }
    }
    echo "});\n";
    echo "</script>\n";

    unset($_SESSION['toasts']);
  }

  public function hasMessagesOfType(string $type = 'danger'): bool {
    if (!empty($_SESSION['messages']) && is_array($_SESSION['messages'])) {
      foreach ($_SESSION['messages'] as $msg) {
        if (($msg['type'] ?? '') === $type) {
          return true;
        }
      }
    }
    return false;
  }

  public function hasMessages(): bool {
    return !empty($_SESSION['messages']);
  }

  public function hasToasts(): bool {
    return !empty($_SESSION['toasts']);
  }

  public function clear(): void {
    unset($_SESSION['messages'], $_SESSION['toasts']);
  }

  private function getBackgroundColor(string $type): string {
    return self::TOAST_COLORS[$type] ?? self::TOAST_COLORS['info'];
  }
}
