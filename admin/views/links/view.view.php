<?php blockStart('script'); ?>
<script src="<?= SITE_URL ?>/admin/assets/js/chartjs.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const dataDay = <?= json_encode($data_day, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const ctxDay = document.getElementById('chartDay').getContext('2d');
    new Chart(ctxDay, {
      type: 'line',
      data: {
        labels: dataDay.map(d => d.day),
        datasets: [{
          label: 'Visitas por Día (Mes Actual)',
          data: dataDay.map(d => d.count),
          borderColor: 'rgba(75, 192, 192, 1)',
          borderWidth: 2,
          fill: false,
        }]
      },
      options: { scales: { x: { beginAtZero: true }, y: { beginAtZero: true } } }
    });

    const dataMonth = <?= json_encode($data_month, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const ctxMonth = document.getElementById('chartMonth').getContext('2d');
    new Chart(ctxMonth, {
      type: 'bar',
      data: {
        labels: dataMonth.map(d => d.month),
        datasets: [{
          label: 'Visitas por Mes (Año Actual)',
          data: dataMonth.map(d => d.count),
          backgroundColor: 'rgba(153, 102, 255, 0.2)',
          borderColor: 'rgba(153, 102, 255, 1)',
          borderWidth: 1,
        }]
      },
      options: { scales: { x: { beginAtZero: true }, y: { beginAtZero: true } } }
    });

    const dataYear = <?= json_encode($data_year, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const ctxYear = document.getElementById('chartYear').getContext('2d');
    new Chart(ctxYear, {
      type: 'bar',
      data: {
        labels: dataYear.map(d => d.year),
        datasets: [{
          label: 'Visitas por Año (Últimos 10 Años)',
          data: dataYear.map(d => d.count),
          backgroundColor: 'rgba(255, 159, 64, 0.2)',
          borderColor: 'rgba(255, 159, 64, 1)',
          borderWidth: 1,
        }]
      },
      options: { scales: { x: { beginAtZero: true }, y: { beginAtZero: true } } }
    });
  });
</script>
<?php blockEnd('script'); ?>

<?php require BASE_DIR_ADMIN . '/views/partials/top.partial.php'; ?>
<?php require BASE_DIR_ADMIN . '/views/partials/navbar.partial.php'; ?>

<?php $shortUrl = SITE_URL . '/' . $linkInfo->short; ?>
<div class="card mb-3">
  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1"><?= e($linkInfo->title) ?></h4>
      <div class="mb-1">
        <strong>Enlace corto:</strong>
        <a href="<?= e($shortUrl) ?>" target="_blank" rel="noopener"><?= e($shortUrl) ?></a>
      </div>
      <div class="text-muted small">
        <strong>Destino:</strong> <?= e($linkInfo->link) ?>
      </div>
    </div>
    <div class="text-end">
      <div class="h2 mb-0"><?= (int) $total_clicks ?></div>
      <div class="text-muted small">Clics totales</div>
      <a href="list.php" class="btn btn-sm btn-outline-secondary mt-2">Volver a la lista</a>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-lg-4">
    <div class="card h-100">
      <div class="card-header">
        <h2 class="card-title h5 mb-0">Gráfica por Día</h2>
      </div>
      <div class="card-body">
        <canvas id="chartDay" width="400" height="220"></canvas>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="card h-100">
      <div class="card-header">
        <h2 class="card-title h5 mb-0">Gráfica por Mes</h2>
      </div>
      <div class="card-body">
        <canvas id="chartMonth" width="400" height="220"></canvas>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="card h-100">
      <div class="card-header">
        <h2 class="card-title h5 mb-0">Gráfica por Año</h2>
      </div>
      <div class="card-body">
        <canvas id="chartYear" width="400" height="220"></canvas>
      </div>
    </div>
  </div>
</div>

<?php require BASE_DIR_ADMIN . '/views/partials/footer.partial.php'; ?>
<?php require BASE_DIR_ADMIN . '/views/partials/bottom.partial.php'; ?>
