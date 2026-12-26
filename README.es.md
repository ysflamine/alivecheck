# AliveCheck

[English](README.md) | [Español](README.es.md)

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4.1%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Tests](https://github.com/ysflamine/alivecheck/actions/workflows/tests.yml/badge.svg)](https://github.com/ysflamine/alivecheck/actions/workflows/tests.yml)
[![Demo en vivo](https://img.shields.io/badge/Demo_en_vivo-Abrir-28a745?style=flat-square&logo=firefox)](https://alivecheck.duckdns.org/)

AliveCheck es una aplicación ligera y autoalojada para monitorizar servicios HTTP y HTTPS. Guarda el último estado y tiempo de respuesta, permite comprobaciones manuales y puede ejecutar comprobaciones programadas cada minuto.

> **Demo pública:** Las credenciales compartidas son `admin` / `alivecheck`. Esta cuenta es solo para demostración; los datos son compartidos y pueden restablecerse. No reutilices estas credenciales en tu propia instalación.
>
> Las comprobaciones se envían desde el servidor de AliveCheck, no desde el navegador del visitante. Solo se pueden monitorizar direcciones locales o privadas si el servidor donde se ejecuta AliveCheck puede acceder a ellas. No uses la demo pública para comprobar destinos de redes privadas.

## Funciones

- Crear, listar, editar y eliminar servicios monitorizados.
- Comprobar manualmente un servicio desde el panel.
- Programar comprobaciones automáticas cada minuto mediante el planificador de tareas de Laravel.
- Mostrar el último estado, la fecha de la última comprobación y la latencia.
- Mostrar la latencia con colores: verde por debajo de 500 ms, amarillo entre 500 y 1.999 ms y rojo a partir de 2.000 ms. Las conexiones fallidas se muestran como sin respuesta.
- Actualizar el panel cada 60 segundos.
- Proteger la gestión de servicios con inicio de sesión de administrador, protección CSRF, validación en el servidor y límite de intentos de inicio de sesión.

Actualmente, AliveCheck guarda solo el último resultado de cada servicio; no ofrece gráficos históricos de disponibilidad ni notificaciones.

## Tecnologías

| Tecnología | Versión / notas |
|---|---|
| PHP | 8.4.1 o posterior |
| Laravel | 13.x |
| Base de datos | SQLite por defecto; se puede configurar MySQL/MariaDB |
| Bootstrap | 5.3.3 |
| Bootstrap Icons | 1.11.3 |
| Servidor web | Nginx (ejemplo de despliegue) |

## Requisitos

- PHP 8.4.1 o posterior
- Composer
- Extensión PDO de SQLite para la base de datos predeterminada y la configuración de tests
- Node.js no es necesario para la interfaz actual

## Instalación local

1. Clona el repositorio e instala las dependencias de PHP:

   ```bash
   git clone https://github.com/ysflamine/alivecheck.git
   cd alivecheck
   composer install
   ```

2. Crea el archivo de entorno y la clave de la aplicación:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Configura la cuenta de administrador en `.env`:

   ```env
   ADMIN_USER=admin
   ADMIN_PASS='$2y$12$reemplaza-esto-por-tu-hash-bcrypt'
   ```

   `ADMIN_PASS` debe contener un hash bcrypt, no una contraseña en texto plano. Para generarlo, ejecuta:

   ```bash
   php artisan tinker
   ```

   Después, en Tinker:

   ```php
   Hash::make('tu-contraseña-segura');
   ```

   Copia el hash generado en `ADMIN_PASS`.

4. Configura la base de datos. El entorno de ejemplo usa SQLite por defecto. Para usar MySQL o MariaDB, configura los valores `DB_*` correspondientes en `.env`.

5. Ejecuta las migraciones y, opcionalmente, crea servicios de ejemplo:

   ```bash
   php artisan migrate --seed
   ```

   El seeder crea diez servicios de ejemplo.

6. Inicia el servidor local:

   ```bash
   php artisan serve
   ```

   Abre `http://127.0.0.1:8000` e inicia sesión con las credenciales de administrador configuradas.

## Comprobaciones programadas

El planificador comprueba todos los servicios cada minuto. Para desarrollo local, ejecuta esto en otra terminal:

```bash
php artisan schedule:work
```

En producción, configura el cron del sistema para ejecutar el planificador de Laravel una vez por minuto:

```cron
* * * * * cd /var/www/alivecheck && php artisan schedule:run >> /dev/null 2>&1
```

El panel se actualiza cada 60 segundos, pero las comprobaciones automáticas solo se ejecutan mientras el planificador está activo.

## Tests

Ejecuta la suite localmente:

```bash
php artisan test --testdox
```

GitHub Actions ejecuta los tests al hacer push y al abrir pull requests hacia `main`.

## Notas para el despliegue en producción

- Configura `APP_ENV=production` y `APP_DEBUG=false`.
- Configura una clave de aplicación única, las credenciales de administrador y la base de datos de producción en `.env`. No subas `.env` al repositorio.
- Instala las dependencias de producción y ejecuta las migraciones:

  ```bash
  composer install --no-dev --optimize-autoloader
  php artisan migrate --force
  php artisan config:cache
  ```

- Configura la raíz de documentos de Nginx para que apunte al directorio `public/` de la aplicación y conéctalo con PHP-FPM.
- Permite que el usuario del servidor web escriba en `storage/` y `bootstrap/cache/`; el código fuente no debería necesitar permisos de escritura para el servidor web.
- Configura el cron del sistema para el planificador de Laravel como se muestra arriba.
- Como las comprobaciones se originan en el servidor, aísla adecuadamente las instancias públicas y evita comprobar destinos de redes privadas desde una demo accesible públicamente.
