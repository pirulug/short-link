<?php require __DIR__ . '/partials/top.partial.php'; ?>

<div class="container d-flex flex-column">
  <div class="row vh-100">
    <div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 mx-auto d-table h-100">
      <div class="d-table-cell align-middle">
        <div class="text-center mt-4">
          <h1 class="h2"><?= e(SITE_NAME) ?></h1>
          <p class="lead">Iniciar sesión en el panel</p>
        </div>
        <div class="card">
          <div class="card-body">
            <?php $messageHandler->displayMessages(); ?>
            <div class="m-sm-3">
              <form method="POST" autocomplete="on">
                <div class="mb-3">
                  <label class="form-label" for="user-name">Usuario</label>
                  <input class="form-control" id="user-name" type="text" name="user-name" placeholder="Ingresa tu usuario"
                    autocomplete="username" required />
                </div>
                <div class="mb-3">
                  <label class="form-label" for="user-password">Contraseña</label>
                  <input class="form-control" id="user-password" type="password" name="user-password"
                    placeholder="Ingresa tu contraseña" autocomplete="current-password" required />
                </div>
                <div>
                  <div class="form-check align-items-center">
                    <input class="form-check-input" id="remember-me" type="checkbox" name="remember-me" value="1" />
                    <label class="form-check-label text-small" for="remember-me">
                      Recordar sesión
                    </label>
                  </div>
                </div>
                <div class="d-grid gap-2 mt-3">
                  <button class="btn btn-primary" type="submit">Iniciar sesión</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/partials/dark-ligth.partial.php'; ?>
<?php require __DIR__ . '/partials/bottom.partial.php'; ?>
