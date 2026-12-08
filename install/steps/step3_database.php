<?php

$db_host       = (string) ($_SESSION['db_host'] ?? 'localhost');
$db_name       = (string) ($_SESSION['db_name'] ?? 'short_link');
$db_user       = (string) ($_SESSION['db_user'] ?? 'root');
$db_pass       = (string) ($_SESSION['db_pass'] ?? '');
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $db_host = trim((string) ($_POST['db_host'] ?? ''));
  $db_name = trim((string) ($_POST['db_name'] ?? ''));
  $db_user = trim((string) ($_POST['db_user'] ?? ''));
  $db_pass = (string) ($_POST['db_pass'] ?? '');

  if ($db_host === '' || $db_name === '' || $db_user === '') {
    $error_message = 'Completa el host, nombre de base de datos y usuario.';
  } else {
    try {
      $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
      );

      $_SESSION['db_host'] = $db_host;
      $_SESSION['db_name'] = $db_name;
      $_SESSION['db_user'] = $db_user;
      $_SESSION['db_pass'] = $db_pass;

      header('Location: index.php?step=4');
      exit;
    } catch (PDOException $e) {
      $code = (int) $e->getCode();
      if ($code === 1049) {
        $error_message = 'La base de datos indicada no existe. Créala primero en MySQL e inténtalo de nuevo.';
      } elseif ($code === 1045) {
        $error_message = 'Usuario o contraseña de MySQL incorrectos.';
      } elseif ($code === 2002) {
        $error_message = 'No se pudo conectar al servidor MySQL. Verifica el host y que el servicio esté activo.';
      } else {
        $error_message = 'Error de conexión: ' . $e->getMessage();
      }
    }
  }
}

include __DIR__ . '/../includes/header.php';
?>

<h1 class="card-title">Base de datos</h1>
<p class="card-subtitle">Ingresa las credenciales de tu servidor MySQL para almacenar enlaces y analítica.</p>

<?php if ($error_message !== ''): ?>
  <div class="alert alert-danger"><?= e($error_message) ?></div>
<?php endif; ?>

<form method="post" data-install-form>
  <div class="form-row">
    <div class="form-group">
      <label class="form-label" for="db_host">Host</label>
      <input class="form-input" id="db_host" type="text" name="db_host" value="<?= e($db_host) ?>" placeholder="localhost" required>
    </div>

    <div class="form-group">
      <label class="form-label" for="db_name">Nombre de la base de datos</label>
      <input class="form-input" id="db_name" type="text" name="db_name" value="<?= e($db_name) ?>" placeholder="short_link" required>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group">
      <label class="form-label" for="db_user">Usuario</label>
      <input class="form-input" id="db_user" type="text" name="db_user" value="<?= e($db_user) ?>" placeholder="root" required>
    </div>

    <div class="form-group">
      <label class="form-label" for="db_pass">Contraseña</label>
      <div class="input-wrap">
        <input class="form-input" id="db_pass" type="password" name="db_pass" value="<?= e($db_pass) ?>" autocomplete="new-password">
        <button type="button" class="password-toggle" data-toggle-password="db_pass" aria-label="Mostrar contraseña" title="Mostrar contraseña">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        </button>
      </div>
    </div>
  </div>

  <div class="actions">
    <a href="index.php?step=2" class="btn btn-ghost">Atrás</a>
    <button type="submit" class="btn btn-primary" data-loading="Conectando...">Probar y continuar</button>
  </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
