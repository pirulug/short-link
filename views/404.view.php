<?php require __DIR__ . '/partials/top.partial.php'; ?>
<?php require __DIR__ . '/partials/navbar.partial.php'; ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-sm text-center my-4">
        <div class="card-body py-5">
          <h1 class="display-3 fw-bold text-primary mb-2">404</h1>
          <h2 class="h4 mb-3">Página no encontrada</h2>
          <p class="text-muted mb-4">
            <?= e($errorMessage ?? 'El enlace o página que buscas no existe o fue movido.') ?>
          </p>
          <a href="<?= SITE_URL ?>" class="btn btn-primary">
            <i class="fa fa-home me-1"></i>Volver al inicio
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.partial.php'; ?>
<?php require __DIR__ . '/partials/bottom.partial.php'; ?>
