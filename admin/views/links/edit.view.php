<?php require BASE_DIR_ADMIN . '/views/partials/top.partial.php'; ?>
<?php require BASE_DIR_ADMIN . '/views/partials/navbar.partial.php'; ?>

<div class="card">
  <div class="card-body">
    <div class="mb-3">
      <label class="form-label text-muted">Enlace corto</label>
      <input type="text" class="form-control" value="<?= e(SITE_URL . '/' . $link->short) ?>" readonly>
    </div>

    <form action="" method="post">
      <div class="mb-3">
        <label class="form-label" for="link-title">Título</label>
        <input type="text" id="link-title" class="form-control" name="title" value="<?= e($link->title) ?>"
          placeholder="Un título" required>
      </div>
      <div class="mb-3">
        <label class="form-label" for="link-url">URL destino</label>
        <input type="url" id="link-url" class="form-control" name="link" value="<?= e($link->link) ?>"
          placeholder="https://ejemplo.com" required>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit"><i class="fa fa-save me-1"></i>Guardar cambios</button>
        <a href="list.php" class="btn btn-secondary">Cancelar</a>
      </div>
    </form>
  </div>
</div>

<?php require BASE_DIR_ADMIN . '/views/partials/footer.partial.php'; ?>
<?php require BASE_DIR_ADMIN . '/views/partials/bottom.partial.php'; ?>
