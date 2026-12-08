<?php

$errorMessages  = [];
$installed      = false;
$installedSite  = '';
$installedUrl   = '';
$installedAdmin = '';

$requiredSessionKeys = ['db_host', 'db_name', 'db_user', 'site_name', 'site_url', 'admin_email', 'admin_user', 'admin_pass'];
$hasAllSessionData   = true;
foreach ($requiredSessionKeys as $key) {
  if (!isset($_SESSION[$key]) || ($_SESSION[$key] === '' && $key !== 'db_pass')) {
    $hasAllSessionData = false;
    break;
  }
}

if (!$hasAllSessionData) {
  if (file_exists(__DIR__ . '/../../config.php')) {
    $installed = true;
  } else {
    $errorMessages[] = 'Faltan datos de configuración. Vuelve a los pasos anteriores para completar la instalación.';
  }
} else {
  $host       = (string) $_SESSION['db_host'];
  $db_name    = (string) $_SESSION['db_name'];
  $user       = (string) $_SESSION['db_user'];
  $password   = (string) ($_SESSION['db_pass'] ?? '');
  $site_name  = (string) $_SESSION['site_name'];
  $site_url   = rtrim((string) $_SESSION['site_url'], '/');
  $adminEmail = (string) $_SESSION['admin_email'];
  $adminUser  = (string) $_SESSION['admin_user'];
  $adminPass  = (string) $_SESSION['admin_pass'];

  try {
    // 1. Conectar a MySQL e importar esquema
    $pdo = new PDO(
      "mysql:host={$host};dbname={$db_name};charset=utf8mb4",
      $user,
      $password,
      [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $sqlPath = __DIR__ . '/../db.sql';
    $sql     = file_get_contents($sqlPath);
    if ($sql === false) {
      throw new RuntimeException('No se pudo leer el archivo install/db.sql.');
    }
    $pdo->exec($sql);

    // 2. Actualizar nombre del sitio en settings
    $stmtSettings = $pdo->prepare('UPDATE settings SET st_sitename = :sitename');
    $stmtSettings->execute([':sitename' => $site_name]);

    // 3. Crear usuario administrador con password_hash seguro
    $hashedPass = password_hash($adminPass, PASSWORD_DEFAULT);
    $stmtUser   = $pdo->prepare(
      'INSERT INTO users (user_name, user_email, user_password, user_role, user_status)
       VALUES (:user_name, :user_email, :user_password, 1, 1)'
    );
    $stmtUser->execute([
      ':user_name'     => $adminUser,
      ':user_email'    => $adminEmail,
      ':user_password' => $hashedPass,
    ]);

    // 4. Generar y guardar config.php solo si la BD se instaló correctamente
    $secret_key     = generarCadenaAleatoria('mixto', true, 32, true);
    $secret_iv      = generarCadenaAleatoria('numeros', false, 24);
    $configTemplate = file_get_contents(__DIR__ . '/../config.tpl');
    if ($configTemplate === false) {
      throw new RuntimeException('No se pudo leer la plantilla install/config.tpl.');
    }

    $escapePhpStr = static fn(string $v): string => addcslashes($v, "\\'\"");

    $configContent = str_replace(
      ['<DB_HOST>', '<DB_USER>', '<DB_PASSWORD>', '<DB_NAME>', '<SITE_NAME>', '<SITE_URL>', '<SECRET_KEY>', '<SECRET_IV>'],
      [
        $escapePhpStr($host),
        $escapePhpStr($user),
        $escapePhpStr($password),
        $escapePhpStr($db_name),
        $escapePhpStr($site_name),
        $escapePhpStr($site_url),
        $escapePhpStr($secret_key),
        $escapePhpStr($secret_iv),
      ],
      $configTemplate
    );

    if (file_put_contents(__DIR__ . '/../../config.php', $configContent) === false) {
      throw new RuntimeException('No se pudo escribir config.php. Verifica los permisos de la carpeta raíz.');
    }

    $installed      = true;
    $installedSite  = $site_name;
    $installedUrl   = $site_url;
    $installedAdmin = $adminUser;

    session_unset();
  } catch (Throwable $e) {
    $errorMessages[] = 'Error durante la instalación: ' . $e->getMessage();
  }
}

include __DIR__ . '/../includes/header.php';
?>

<?php if (!empty($errorMessages)): ?>
  <h1 class="card-title">No se pudo completar</h1>
  <p class="card-subtitle">Ocurrió un problema al finalizar la configuración.</p>

  <div class="alert alert-danger">
    <ul>
      <?php foreach ($errorMessages as $msg): ?>
        <li><?= e($msg) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>

  <div class="actions">
    <a href="index.php?step=3" class="btn btn-ghost">Volver a Base de datos</a>
    <a href="index.php?step=4" class="btn btn-primary">Reintentar</a>
  </div>
<?php elseif ($installed): ?>
  <h1 class="card-title">Instalación completada</h1>
  <p class="card-subtitle">short-link está listo para usarse.</p>

  <div class="alert alert-success">
    La base de datos, el archivo de configuración y la cuenta de administrador se crearon correctamente.
  </div>

  <?php if ($installedSite !== ''): ?>
    <div class="summary-box">
      <div class="summary-row">
        <span>Sitio</span>
        <strong><?= e($installedSite) ?></strong>
      </div>
      <div class="summary-row">
        <span>URL</span>
        <code><?= e($installedUrl) ?></code>
      </div>
      <div class="summary-row">
        <span>Administrador</span>
        <code><?= e($installedAdmin) ?></code>
      </div>
    </div>
  <?php endif; ?>

  <p class="form-hint">
    Por seguridad, elimina la carpeta <code>install/</code> antes de publicar en producción.
  </p>

  <div class="actions actions-end">
    <a href="../admin/" class="btn btn-primary">Ir al panel de administración</a>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
