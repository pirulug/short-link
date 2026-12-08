<?php

$requiredPHPVersion = '7.4.0';
$phpVersionOk       = version_compare(PHP_VERSION, $requiredPHPVersion, '>=');

$requiredExtensions = [
  'pdo'       => 'Conexión a bases de datos (PDO)',
  'pdo_mysql' => 'Driver MySQL para PDO',
  'openssl'   => 'Cifrado OpenSSL',
  'mbstring'  => 'Soporte multibyte (UTF-8)',
  'fileinfo'  => 'Validación segura de archivos',
];

$extensionResults = [];
foreach (array_keys($requiredExtensions) as $ext) {
  $extensionResults[$ext] = extension_loaded($ext);
}

$rootWritable = is_writable(dirname(__DIR__, 2));
$allOk        = $phpVersionOk && !in_array(false, $extensionResults, true) && $rootWritable;
$error        = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($allOk) {
    header('Location: index.php?step=3');
    exit;
  }
  $error = 'Corrige los requisitos marcados en rojo antes de continuar.';
}

include __DIR__ . '/../includes/header.php';
?>

<h1 class="card-title">Requisitos del sistema</h1>
<p class="card-subtitle">Comprobamos que tu servidor cumple con lo necesario para ejecutar short-link.</p>

<?php if ($error !== ''): ?>
  <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" data-install-form>
  <ul class="req-list">
    <li class="req-item">
      <div class="req-label">
        <span>Versión de PHP</span>
        <span class="req-meta">Actual: <?= e(PHP_VERSION) ?> &middot; Mínima: <?= e($requiredPHPVersion) ?></span>
      </div>
      <?php if ($phpVersionOk): ?>
        <span class="badge badge-ok">Compatible</span>
      <?php else: ?>
        <span class="badge badge-fail">Incompatible</span>
      <?php endif; ?>
    </li>

    <?php foreach ($requiredExtensions as $ext => $desc): ?>
      <li class="req-item">
        <div class="req-label">
          <span><?= e($desc) ?></span>
          <span class="req-meta">ext-<?= e($ext) ?></span>
        </div>
        <?php if ($extensionResults[$ext]): ?>
          <span class="badge badge-ok">Activa</span>
        <?php else: ?>
          <span class="badge badge-fail">Faltante</span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>

    <li class="req-item">
      <div class="req-label">
        <span>Permisos de escritura</span>
        <span class="req-meta">Directorio raíz (para config.php)</span>
      </div>
      <?php if ($rootWritable): ?>
        <span class="badge badge-ok">Escribible</span>
      <?php else: ?>
        <span class="badge badge-fail">Sin permisos</span>
      <?php endif; ?>
    </li>
  </ul>

  <div class="actions">
    <a href="index.php?step=1" class="btn btn-ghost">Atrás</a>
    <button type="submit" class="btn btn-primary" <?= $allOk ? '' : 'disabled' ?> data-loading="Verificando...">
      Siguiente
    </button>
  </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
