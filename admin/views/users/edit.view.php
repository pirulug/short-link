<?php require BASE_DIR_ADMIN . '/views/partials/top.partial.php'; ?>
<?php require BASE_DIR_ADMIN . '/views/partials/navbar.partial.php'; ?>

<div class="card mb-3">
  <div class="card-body">
    <form id="formEditUser" action="" method="post">
      <div class="mb-3">
        <label class="form-label" for="user_name">Usuario</label>
        <input type="text" id="user_name" name="user_name" class="form-control" value="<?= e($user->user_name) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="user_email">Email</label>
        <input type="email" id="user_email" name="user_email" class="form-control" value="<?= e($user->user_email) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="user_password">Nueva contraseña</label>
        <input class="form-control" id="user_password" type="password" name="user_password"
          placeholder="Dejar en blanco para mantener la contraseña actual" autocomplete="new-password">
      </div>

      <div class="mb-3">
        <label class="form-label" for="user_role">Rol</label>
        <select class="form-select" id="user_role" name="user_role" required>
          <option value="0">- Seleccionar -</option>
          <option value="1" <?= (int) $user->user_role === 1 ? 'selected' : '' ?>>Administrador</option>
          <option value="2" <?= (int) $user->user_role === 2 ? 'selected' : '' ?>>Suscriptor</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label" for="user_status">Estado</label>
        <select class="form-select" id="user_status" name="user_status" required>
          <option value="0">- Seleccionar -</option>
          <option value="1" <?= (int) $user->user_status === 1 ? 'selected' : '' ?>>Activo</option>
          <option value="2" <?= (int) $user->user_status === 2 ? 'selected' : '' ?>>Inactivo</option>
        </select>
      </div>

      <hr>
      <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit" name="save"><i class="fa fa-save me-1"></i>Guardar</button>
        <a href="list.php" class="btn btn-secondary">Cancelar</a>
      </div>
    </form>
  </div>
</div>

<?php require BASE_DIR_ADMIN . '/views/partials/footer.partial.php'; ?>
<?php require BASE_DIR_ADMIN . '/views/partials/bottom.partial.php'; ?>
