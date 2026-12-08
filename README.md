![short-link](bg.png)

# short-link

**short-link** es un acortador de enlaces ligero y moderno desarrollado en PHP y MySQL. Permite acortar URLs largas, gestionarlas desde un panel de administración y analizar el tráfico de cada enlace mediante estadísticas detalladas.

## Características

- **Acortamiento de enlaces** con generación automática de hashes únicos y detección de colisiones.
- **Redirección rápida (HTTP 302)** con validación estricta de URLs (`http`/`https`) y página 404 personalizada.
- **Analítica y telemetría** por enlace y global: visitas por día, mes y año, conteo de clics, dispositivo, sistema operativo, navegador y referencia.
- **Panel de administración** con gestión de enlaces (crear, buscar, copiar al portapapeles, editar, eliminar y ver estadísticas), gestión de usuarios, roles, perfil y configuración de marca.
- **Seguridad reforzada**: consultas preparadas (PDO), contraseñas hasheadas con `password_hash()` (con migración automática desde el esquema anterior), protección XSS en vistas y notificaciones, validación estricta de carga de imágenes y cookies de sesión seguras.
- **Instalador gráfico paso a paso** en `/install`.

## Requisitos

- PHP >= 7.4 (compatible con PHP 8.x)
- Extensiones PHP: `pdo_mysql`, `openssl`, `mbstring`, `fileinfo`
- Servidor web con soporte de reescritura (Apache con `mod_rewrite` o Nginx)
- Base de datos MySQL / MariaDB

## Instalación

1. Clona o copia el proyecto en tu servidor web (por ejemplo, en `www/short-link`).
2. Abre el instalador desde tu navegador:
   - Local: `http://localhost/short-link/install`
   - Producción: `https://tudominio.com/install`
3. Completa los pasos del asistente para configurar la conexión a la base de datos, crear las tablas e inicializar el sitio.
4. Una vez completada la instalación, elimina o restringe el acceso a la carpeta `install/` en producción.

También puedes configurar el proyecto manualmente copiando `config.example.php` a `config.php`, ajustando las credenciales y claves, e importando `install/db.sql`.

## Uso

1. Inicia sesión en el panel de administración (`/admin`).
2. Ve a **Enlaces → Nuevo enlace**, ingresa un título y la URL destino (`https://...`).
3. Copia el enlace corto generado desde **Lista de enlaces** con el botón de copiar.
4. Consulta las visitas y métricas en el **Dashboard** o desde el icono de estadísticas de cada enlace.

## Estructura del proyecto

```text
short-link/
├── .htaccess
├── config.example.php
├── core.php
├── functions.php
├── index.php
├── link.php
├── 404.php
├── admin/
│   ├── core.php
│   ├── functions.php
│   ├── controllers/
│   │   ├── dashboard.php
│   │   ├── login.php
│   │   ├── logout.php
│   │   ├── account/
│   │   ├── links/
│   │   ├── settings/
│   │   └── users/
│   └── views/
├── install/
│   ├── config.tpl
│   ├── db.sql
│   └── index.php
├── libs/
│   ├── AccessControl.php
│   ├── AntiXSS.php
│   ├── Database.php
│   ├── Encryption.php
│   ├── Log.php
│   └── MessageHandler.php
├── assets/
└── views/
```

## Contribuir

Las contribuciones son bienvenidas:

1. Haz un fork del repositorio.
2. Crea una rama para tu mejora (`git checkout -b feature/nueva-funcionalidad`).
3. Realiza tus cambios y haz commit (`git commit -m "Añadir nueva funcionalidad"`).
4. Sube tu rama (`git push origin feature/nueva-funcionalidad`).
5. Abre un Pull Request.

## Licencia

Este proyecto está bajo la licencia MIT. Consulta el archivo [LICENSE](LICENSE) para más detalles.

Desarrollado con ❤️ por [Pirulug](https://github.com/pirulug)
