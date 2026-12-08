<?php
$steps = [
  1 => 'Inicio',
  2 => 'Requisitos',
  3 => 'Base de datos',
  4 => 'Sitio',
  5 => 'Finalizar',
];
$progressPercent = (int) round(($currentStep / count($steps)) * 100);
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instalación — short-link</title>
  <script>
    (function () {
      const saved = localStorage.getItem('shortlink_install_theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      document.documentElement.setAttribute('data-theme', saved || (prefersDark ? 'dark' : 'light'));
    })();
  </script>
  <link rel="stylesheet" href="assets/css/installer.css">
</head>

<body>
  <div class="installer-shell">
    <div class="installer-container">

      <header class="installer-header">
        <a href="index.php?step=1" class="brand">
          <span class="brand-mark" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
              <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
            </svg>
          </span>
          <span>short-link</span>
          <span class="brand-tag">Instalador</span>
        </a>

        <button type="button" id="themeToggle" class="theme-toggle" aria-label="Cambiar tema" title="Cambiar tema">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
          </svg>
        </button>
      </header>

      <nav class="stepper" aria-label="Progreso de instalación">
        <div class="stepper-track">
          <div class="stepper-fill" style="width: <?= $progressPercent ?>%;"></div>
        </div>
        <ol class="stepper-list">
          <?php foreach ($steps as $num => $label): ?>
            <?php
            $stateClass = '';
            if ($num === $currentStep) {
              $stateClass = 'is-active';
            } elseif ($num < $currentStep) {
              $stateClass = 'is-done';
            }
            ?>
            <li class="stepper-item <?= $stateClass ?>">
              <?php if ($num < $currentStep && $currentStep < 5): ?>
                <a href="index.php?step=<?= $num ?>"><?= e($label) ?></a>
              <?php else: ?>
                <span><?= e($label) ?></span>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ol>
      </nav>

      <main class="card">
