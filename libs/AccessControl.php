<?php

class AccessControl {
  public function __construct() {
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
      session_start();
    }
  }

  /**
   * Verificar si el usuario está logeado.
   */
  public function is_user_logged_in(): bool {
    return isset($_SESSION['signedin']) && $_SESSION['signedin'] === true && !empty($_SESSION['user_id']);
  }

  /**
   * Redirige si el usuario no está logeado.
   */
  public function require_login(?string $redirect = null): void {
    if (!$this->is_user_logged_in()) {
      $target = $redirect ?? (defined('SITE_URL_ADMIN') ? SITE_URL_ADMIN . '/controllers/login.php' : '/login.php');
      header('Location: ' . $target);
      exit();
    }
  }

  /**
   * Verificar si el usuario tiene el rol necesario.
   *
   * @param array|int|string $allowedRoles
   */
  public function user_has_role($allowedRoles): bool {
    if (!$this->is_user_logged_in() || !isset($_SESSION['user_role'])) {
      return false;
    }

    $userRole = (int) $_SESSION['user_role'];
    if (is_array($allowedRoles)) {
      $normalized = array_map('intval', $allowedRoles);
      return in_array($userRole, $normalized, true);
    }

    return $userRole === (int) $allowedRoles;
  }

  /**
   * Verificar acceso a una sección específica.
   *
   * @param array|int|string $allowedRoles
   */
  public function check_access($allowedRoles, ?string $redirect = null): void {
    if (!$this->is_user_logged_in()) {
      $this->require_login();
    }

    if (!$this->user_has_role($allowedRoles)) {
      $target = $redirect ?? (defined('SITE_URL') ? SITE_URL . '/404.php' : '/404.php');
      header('Location: ' . $target);
      exit();
    }
  }

  public function get_user_role(): ?int {
    return isset($_SESSION['user_role']) ? (int) $_SESSION['user_role'] : null;
  }

  public function get_user_id(): ?int {
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
  }

  public function hasAccess(array $allowedRoles, $user_role): bool {
    if ($user_role === null) {
      return false;
    }
    $normalized = array_map('intval', $allowedRoles);
    return in_array((int) $user_role, $normalized, true);
  }

  /**
   * Genera o devuelve el token CSRF activo en la sesión.
   */
  public function getCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
  }

  /**
   * Verifica un token CSRF enviado por formulario.
   */
  public function verifyCsrfToken(?string $token): bool {
    if (empty($token) || empty($_SESSION['csrf_token'])) {
      return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
  }

  /**
   * Retorna el campo hidden HTML para formularios.
   */
  public function csrfField(): string {
    $token = htmlspecialchars($this->getCsrfToken(), ENT_QUOTES, 'UTF-8');
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
  }
}
