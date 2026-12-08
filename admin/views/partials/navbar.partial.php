<?php

$menuItems = [
  [
    'title' => 'Dashboard',
    'path'  => 'dashboard',
    'icon'  => 'sliders',
    'link'  => 'dashboard.php',
    'roles' => [1, 2]
  ],
  [
    'title'     => 'Enlaces',
    'path'      => 'link',
    'icon'      => 'link',
    'collapsed' => true,
    'roles'     => [1, 2],
    'items'     => [
      [
        'title' => 'Nuevo enlace',
        'path'  => 'link-new',
        'link'  => 'links/new.php',
        'roles' => [1, 2]
      ],
      [
        'title' => 'Lista de enlaces',
        'path'  => 'link-list',
        'link'  => 'links/list.php',
        'roles' => [1, 2]
      ],
    ]
  ],
  [
    'title'     => 'Usuarios',
    'path'      => 'users',
    'icon'      => 'users',
    'collapsed' => true,
    'roles'     => [1, 2],
    'items'     => [
      [
        'title' => 'Nuevo usuario',
        'path'  => 'user-new',
        'link'  => 'users/new.php',
        'roles' => [1, 2]
      ],
      [
        'title' => 'Lista de usuarios',
        'path'  => 'user-list',
        'link'  => 'users/list.php',
        'roles' => [1, 2]
      ],
    ]
  ],
  [
    'title'     => 'Configuración',
    'path'      => 'settings',
    'icon'      => 'settings',
    'collapsed' => true,
    'roles'     => [1],
    'items'     => [
      [
        'title' => 'General',
        'path'  => 'general',
        'link'  => 'settings/general.php',
        'roles' => [1]
      ],
      [
        'title' => 'Marca',
        'path'  => 'brand',
        'link'  => 'settings/brand.php',
        'roles' => [1]
      ],
    ]
  ],
];

$role      = $_SESSION['user_role'] ?? null;
$userEmail = $user_session->user_email ?? '';
$userName  = $user_session->user_name ?? ($_SESSION['user_name'] ?? 'Usuario');
?>

<nav class="sidebar js-sidebar" id="sidebar">
  <div class="sidebar-content js-simplebar">
    <a class="sidebar-brand" href="<?= SITE_URL_ADMIN ?>/controllers/dashboard.php">
      <span class="sidebar-brand-text align-middle"><?= e(SITE_NAME) ?></span>
    </a>
    <ul class="sidebar-nav">
      <?php foreach ($menuItems as $item): ?>
        <?php if ($accessControl->hasAccess($item['roles'], $role)): ?>
          <?php if (!empty($item['collapsed'])): ?>
            <?php $isOpen = in_array($theme_path ?? '', array_column($item['items'], 'path'), true); ?>
            <li class="sidebar-item <?= $isOpen ? 'active' : '' ?>">
              <a class="sidebar-link <?= $isOpen ? '' : 'collapsed' ?>"
                data-bs-target="#<?= e($item['path']) ?>" data-bs-toggle="collapse">
                <i class="align-middle" data-feather="<?= e($item['icon']) ?>"></i>
                <span class="align-middle"><?= e($item['title']) ?></span>
              </a>
              <ul
                class="sidebar-dropdown list-unstyled collapse <?= $isOpen ? 'show' : '' ?>"
                id="<?= e($item['path']) ?>" data-bs-parent="#sidebar">
                <?php foreach ($item['items'] as $subItem): ?>
                  <?php if ($accessControl->hasAccess($subItem['roles'], $role)): ?>
                    <li class="sidebar-item <?= ($theme_path ?? '') === $subItem['path'] ? 'active' : '' ?>">
                      <a class="sidebar-link"
                        href="<?= SITE_URL_ADMIN . '/controllers/' . $subItem['link'] ?>"><?= e($subItem['title']) ?></a>
                    </li>
                  <?php endif; ?>
                <?php endforeach; ?>
              </ul>
            </li>
          <?php else: ?>
            <li class="sidebar-item <?= ($theme_path ?? '') === $item['path'] ? 'active' : '' ?>">
              <a class="sidebar-link" href="<?= SITE_URL_ADMIN . '/controllers/' . $item['link'] ?>">
                <i class="align-middle" data-feather="<?= e($item['icon']) ?>"></i>
                <span class="align-middle"><?= e($item['title']) ?></span>
              </a>
            </li>
          <?php endif; ?>
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>
  </div>
</nav>

<div class="main">
  <!-- NavBar-->
  <nav class="navtop">
    <a class="sidebar-toggle js-sidebar-toggle">
      <i class="hamburger align-self-center"></i>
    </a>
    <div class="navbar-collapse collapse">
      <ul class="navbar-nav navbar-align">
        <li class="nav-item">
          <a class="nav-link" href="<?= SITE_URL ?>" target="_blank" rel="noopener">
            <i class="fa fa-eye"></i>
            Ver sitio
          </a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" id="bd-theme" type="button" aria-expanded="false"
            data-bs-toggle="dropdown" aria-label="Cambiar tema">
            <span class="theme-icon-active" id="bd-theme-icon">
              <i class="fa fa-sun"></i>
            </span>
            <span class="visually-hidden" id="bd-theme-text">Cambiar tema</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bd-theme-text">
            <li>
              <button class="dropdown-item d-flex align-items-center" type="button" data-bs-theme-value="light"
                aria-pressed="false">
                <i class="fa fa-sun opacity-50 me-2"></i>
                Claro
                <i class="pr-check fa fa-check ms-auto d-none"></i>
              </button>
            </li>
            <li>
              <button class="dropdown-item d-flex align-items-center" type="button" data-bs-theme-value="dark"
                aria-pressed="false">
                <i class="fa fa-moon opacity-50 me-2"></i>
                Oscuro
                <i class="pr-check fa fa-check ms-auto d-none"></i>
              </button>
            </li>
            <li>
              <button class="dropdown-item d-flex align-items-center" type="button" data-bs-theme-value="auto"
                aria-pressed="true">
                <i class="fa fa-circle-half-stroke opacity-50 me-2"></i>
                Automático
                <i class="pr-check fa fa-check ms-auto d-none"></i>
              </button>
            </li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
            <i class="align-middle" data-feather="user"></i>
          </a>
          <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
            <img class="avatar img-fluid rounded me-1" src="<?= e(getGravatar($userEmail)) ?>"
              alt="<?= e($userName) ?>" />
            <span><?= e($userName) ?></span>
          </a>
          <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="<?= SITE_URL_ADMIN ?>/controllers/account/profile.php">
              <i class="align-middle me-1" data-feather="user"></i>
              Perfil
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="<?= SITE_URL_ADMIN ?>/controllers/account/settings.php">
              <i class="align-middle me-1" data-feather="settings"></i>
              Configuración
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="<?= SITE_URL_ADMIN ?>/controllers/logout.php">
              <i class="align-middle me-1" data-feather="log-out"></i>
              Cerrar sesión
            </a>
          </div>
        </li>
      </ul>
    </div>
  </nav>
  <!-- Content-->
  <div class="content">
    <div class="mb-3">
      <h1 class="h3 d-inline align-middle"><?= e($theme_title ?? '') ?></h1>
    </div>

    <!-- Mostrar los mensajes de Bootstrap -->
    <?php $messageHandler->displayMessages(); ?>
