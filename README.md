# API de Tutorías UAS

API Laravel con Sanctum para autenticación, verificación de correo UAS, solicitudes de tutoría, disponibilidad, calificaciones y administración.

## Ejecución integrada con Docker

El Compose soportado para el entregable está en el repositorio hermano `web/docker-compose.yml`. Mantén ambos repositorios en directorios hermanos y sigue [las instrucciones del frontend](../web/README.md). No levantes ambos Compose de forma simultánea: el del frontend ya construye y orquesta esta API junto con sus dependencias.

El stack utiliza PostgreSQL como fuente de datos, Redis para cola/caché, MongoDB para imágenes de perfil y Mailpit para los correos locales. Las migraciones y el catálogo inicial se preparan durante el primer arranque. La cuenta administrativa inicial se crea si `ADMIN_EMAIL` y `ADMIN_PASSWORD` están configurados antes de sembrar la base.

## Pruebas

```powershell
php artisan test --compact
php artisan route:list --path=api
```

La suite usa SQLite en memoria. Para un entorno local sin Docker, configura las variables de `.env.example`, instala Composer y ejecuta `php artisan migrate --seed`.

Las credenciales SMTP, claves y otros valores privados van únicamente en `.env`, que no debe versionarse.
