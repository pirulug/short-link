<?php require BASE_DIR_ADMIN . '/views/partials/top.partial.php'; ?>
<?php require BASE_DIR_ADMIN . '/views/partials/navbar.partial.php'; ?>

<div class="card">
  <div class="card-body">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <form class="flex-grow-1" method="GET" action="">
        <div class="input-group">
          <input class="form-control" type="search" name="search" placeholder="Buscar por usuario o email..."
            value="<?= e($search) ?>">
          <button class="btn btn-primary" type="submit"><i class="fa fa-search me-1"></i>Buscar</button>
        </div>
      </form>
      <a href="new.php" class="btn btn-success"><i class="fa fa-user-plus me-1"></i>Nuevo usuario</a>
    </div>

    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle">
        <thead>
          <tr>
            <th>Usuario</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($users)): ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-4">No se encontraron usuarios.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($users as $user): ?>
              <?php $encryptedId = urlencode($encryption->encrypt((string) $user->user_id)); ?>
              <tr>
                <td><?= e($user->user_name) ?></td>
                <td><?= e($user->user_email) ?></td>
                <td>
                  <?php if ((int) $user->user_role === 1): ?>
                    <span class="badge bg-success">Administrador</span>
                  <?php else: ?>
                    <span class="badge bg-info">Suscriptor</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ((int) $user->user_status === 1): ?>
                    <span class="badge bg-success">Activo</span>
                  <?php else: ?>
                    <span class="badge bg-danger">Inactivo</span>
                  <?php endif; ?>
                </td>
                <td class="text-nowrap">
                  <a href="edit.php?id=<?= $encryptedId ?>" class="btn btn-sm btn-success"
                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Editar">
                    <i class="fa fa-pen"></i>
                  </a>
                  <a href="delete.php?id=<?= $encryptedId ?>" class="btn btn-sm btn-danger"
                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Eliminar"
                    onclick="return confirm('¿Deseas eliminar este usuario?')">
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
