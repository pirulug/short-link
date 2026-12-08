(function () {
  'use strict';

  // Tema claro / oscuro
  const root = document.documentElement;
  const themeBtn = document.getElementById('themeToggle');

  function applyTheme(theme) {
    root.setAttribute('data-theme', theme);
    if (themeBtn) {
      themeBtn.setAttribute('aria-label', theme === 'dark' ? 'Cambiar a tema claro' : 'Cambiar a tema oscuro');
    }
  }

  if (themeBtn) {
    themeBtn.addEventListener('click', function () {
      const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      localStorage.setItem('shortlink_install_theme', next);
      applyTheme(next);
    });
  }

  // Mostrar / ocultar contraseñas
  document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
    button.addEventListener('click', function () {
      const targetId = button.getAttribute('data-toggle-password');
      const input = document.getElementById(targetId);
      if (!input) return;

      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      button.setAttribute('aria-pressed', String(isPassword));
      button.title = isPassword ? 'Ocultar contraseña' : 'Mostrar contraseña';
    });
  });

  // Limpiar barra final en URL del sitio
  const siteUrlInput = document.getElementById('site_url');
  if (siteUrlInput) {
    siteUrlInput.addEventListener('blur', function () {
      siteUrlInput.value = siteUrlInput.value.trim().replace(/\/+$/, '');
    });
  }

  // Evitar doble envío y mostrar estado de carga
  document.querySelectorAll('form[data-install-form]').forEach(function (form) {
    form.addEventListener('submit', function () {
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn && !submitBtn.disabled) {
        submitBtn.disabled = true;
        const loadingText = submitBtn.getAttribute('data-loading') || 'Procesando...';
        submitBtn.textContent = loadingText;
      }
    });
  });
})();
