<?php blockStart('script'); ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-copy-link').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const url = this.getAttribute('data-url');
        if (!url) return;
        navigator.clipboard.writeText(url).then(function () {
          if (typeof Toastify === 'function') {
            Toastify({
              text: 'Enlace copiado al portapapeles',
              close: true,
              duration: 2500,
              gravity: 'top',
              position: 'right',
              style: { background: 'linear-gradient(to right, #00b09b, #96c93d)' }
            }).showToast();
          }
        });
      });
    });
  });
</script>
<?php blockEnd('script'); ?>

<?php require BASE_DIR_ADMIN . '/views/partials/top.partial.php'; ?>
<?php require BASE_DIR_ADMIN . '/views/partials/navbar.partial.php'; ?>

<div class="card">
  <div class="card-body">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <form class="flex-grow-1" method="GET" action="">
        <div class="input-group">
          <input class="form-control" type="search" name="search" placeholder="Buscar por título, URL o código..."
            value="<?= e($search) ?>">
          <button class="btn btn-primary" type="submit"><i class="fa fa-search me-1"></i>Buscar</button>
        </div>
      </form>
      <a href="new.php" class="btn btn-success"><i class="fa fa-plus me-1"></i>Nuevo enlace</a>
    </div>

    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle">
        <thead>
          <tr>
            <th>Título</th>
            <th>Enlace corto</th>
            <th>URL destino</th>
            <th class="text-center">Clics</th>
            <th class="text-nowrap">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($links)): ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-4">No se encontraron enlaces.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($links as $link): ?>
              <?php
              $shortUrl    = SITE_URL . '/' . $link->short;
              $encryptedId = urlencode($encryption->encrypt((string) $link->id));
              $clicks      = $clicksByShort[$link->short] ?? 0;
              ?>
              <tr>
                <td><?= e($link->title) ?></td>
                <td class="text-nowrap">
                  <a href="<?= e($shortUrl) ?>" target="_blank" rel="noopener"><?= e($shortUrl) ?></a>
                  <button type="button" class="btn btn-sm btn-outline-secondary ms-1 btn-copy-link"
                    data-url="<?= e($shortUrl) ?>" data-bs-toggle="tooltip" data-bs-title="Copiar enlace">
                    <i class="fa fa-copy"></i>
                  </button>
                </td>
                <td class="text-truncate" style="max-width: 280px;" title="<?= e($link->link) ?>">
                  <small><?= e($link->link) ?></small>
                </td>
                <td class="text-center">
                  <span class="badge bg-primary"><?= $clicks ?></span>
                </td>
                <td class="text-nowrap">
                  <a href="<?= e($shortUrl) ?>" class="btn btn-sm btn-info" target="_blank" rel="noopener"
                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Abrir enlace">
                    <i class="fa fa-external-link-alt"></i>
                  </a>
                  <a href="view.php?shot=<?= urlencode($link->short) ?>" class="btn btn-sm btn-blue"
                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Estadísticas">
                    <i class="fa fa-chart-bar"></i>
                  </a>
                  <a href="edit.php?id=<?= $encryptedId ?>" class="btn btn-sm btn-success"
                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Editar">
                    <i class="fa fa-pen"></i>
                  </a>
                  <a href="delete.php?id=<?= $encryptedId ?>" class="btn btn-sm btn-danger"
                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Eliminar"
                    onclick="return confirm('¿Deseas eliminar este enlace y sus estadísticas?')">
                    <i class="fa fa-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php renderPagination($offset, $limit, $total_results, $page, $search, $total_pages); ?>
  </div>
</div>

<?php require BASE_DIR_ADMIN . '/views/partials/footer.partial.php'; ?>
<?php require BASE_DIR_ADMIN . '/views/partials/bottom.partial.php'; ?>
