<?php

if (empty($_SESSION['db_host']) || empty($_SESSION['db_name'])) {
  header('Location: index.php?step=3');
  exit;
}

$site_name   = (string) ($_SESSION['site_name'] ?? 'short-link');
$site_url    = (string) ($_SESSION['site_url'] ?? detectBaseUrl());
$admin_email = (string) ($_SESSION['admin_email'] ?? '');
$admin_user  = (string) ($_SESSION['admin_user'] ?? 'admin');
$admin_pass  = '';
$errors      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $site_name   = trim((string) ($_POST['site_name'] ?? ''));
  $site_url    = rtrim(trim((string) ($_POST['site_url'] ?? '')), '/');
  $admin_email = trim((string) ($_POST['admin_email'] ?? ''));
  $admin_user  = trim((string) ($_POST['admin_user'] ?? ''));
  $admin_pass  = (string) ($_POST['admin_pass'] ?? '');

  if ($site_name === '') {
    $errors[] = 'El nombre del sitio es obligatorio.';
  }
  if (!filter_var($site_url, FILTER_VALIDATE_URL)) {
    $errors[] = 'La URL del sitio no es válida.';
  }
  if (!filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'El correo del administrador no es válido.';
  }
  if (strlen($admin_user) < 4) {
    $errors[] = 'El usuario del administrador debe tener al menos 4 caracteres.';
  }
  if (strlen($admin_pass) < 6) {
    $errors[] = 'La contraseña del administrador debe tener al menos 6 caracteres.';
  }

  if (empty($errors)) {
    $_SESSION['site_name']   = $site_name;
    $_SESSION['site_url']    = $site_url;
    $_SESSION['admin_email'] = $admin_email;
    $_SESSION['admin_user']  = $admin_user;
    $_SESSION['admin_pass']  = $admin_pass;

    header('Location: index.php?step=5');
    exit;
  }
}

include __DIR__ . '/../includes/header.php';
?>

<h1 class="card-title">Configuración del sitio</h1>
<p class="card-subtitle">Define la URL base y crea tu cuenta principal de administrador.</p>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul>
      <?php foreach ($errors as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" data-install-form>
  <div class="form-row">
    <div class="form-group">
      <label class="form-label" for="site_name">Nombre del sitio</label>
      <input class="form-input" id="site_name" type="text" name="site_name" value="<?= e($site_name) ?>" required>
    </div>

    <div class="form-group">
      <label class="form-label" for="site_url">URL del sitio</label>
      <input class="form-input" id="site_url" type="url" name="site_url" value="<?= e($site_url) ?>" required>
      <span class="form-hint">Sin barra "/" al final.</span>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group">
      <label class="form-label" for="admin_user">Usuario administrador</label>
      <input class="form-input" id="admin_user" type="text" name="admin_user" value="<?= e($admin_user) ?>" minlength="4" required>
    </div>

    <div class="form-group">
      <label class="form-label" for="admin_email">Correo electrónico</label>
      <input class="form-input" id="admin_email" type="email" name="admin_email" value="<?= e($admin_email) ?>" placeholder="admin@tudominio.com" required>
    </div>
  </div>

  <div class="form-group">
    <label class="form-label" for="admin_pass">Contraseña del administrador</label>
    <div class="input-wrap">
      <input class="form-input" id="admin_pass" type="password" name="admin_pass" minlength="6" placeholder="Mínimo 6 caracteres" autocomplete="new-password" required>
      <button type="button" class="password-toggle" data-toggle-password="admin_pass" aria-label="Mostrar contraseña" title="Mostrar contraseña">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      </button>
    </div>
  </div>

  <div class="actions">
    <a href="index.php?step=3" class="btn btn-ghost">Atrás</a>
    <button type="submit" class="btn btn-primary" data-loading="Instalando...">Instalar ahora</button>
  </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
