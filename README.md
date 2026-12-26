# AliveCheck

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4.1+-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)
[![Live Demo](https://img.shields.io/badge/Live_Demo-Click_Here-28a745?style=flat-square&logo=firefox)](https://alivecheck.duckdns.org/)

**AliveCheck** is a lightweight, self-hosted web application designed to monitor the status of web services, APIs, and servers in real-time, **including response latency tracking**.  

*(AliveCheck es una aplicación web ligera y autohospedada diseñada para monitorizar el estado de servicios web, APIs y servidores en tiempo real, **incluyendo medición de latencia**).*

> <img src="https://cdn.jsdelivr.net/npm/lucide-static@latest/icons/user-round-key.svg" height="18" alt="user" /> **Usuario/User:** `admin` · <img src="https://cdn.jsdelivr.net/npm/lucide-static@latest/icons/key-round.svg" height="18" alt="key" /> **Contraseña/Password:** `alivecheck`   

---

## Features / Características

- **Full CRUD**: Create, read, update, and delete monitored services with strict validation.  
  *(CRUD Completo: Crea, lee, actualiza y elimina servicios monitorizados con validación estricta).*
- **Latency Tracking**: Measures HTTP response time in milliseconds (ms) and displays it with color-coded visual indicators (🟢 <500ms, 🟡 <2000ms, 🔴 Timeout).  
  *(Medición de Latencia: Mide el tiempo de respuesta HTTP en milisegundos y lo muestra con indicadores visuales de color).*
- **Automated Background Monitoring**: Built-in Artisan command (`services:check-all`) scheduled via modern Laravel Task Scheduling for hands-free, real-time background checks.  
  *(Monitoreo Automatizado: Comando de Artisan integrado programado vía Laravel Task Scheduling para comprobaciones en segundo plano sin intervención manual).*
- **Real-time Dashboard Feel**: Auto-refresh capability to display the latest service statuses without manual reloading.  
  *(Sensación de Dashboard en Tiempo Real: Capacidad de auto-refresco para mostrar los últimos estados sin recargar manualmente).*
- **Modern UI**: Responsive design built with Bootstrap 5 and Bootstrap Icons.  
  *(Interfaz Moderna: Diseño responsive construido con Bootstrap 5 e iconos).*
- **Security**: CSRF protection, strict Form Request validation, and Mass Assignment prevention.  
  *(Seguridad: Protección CSRF, validación estricta de formularios y prevención de asignación masiva).*

---

## 🛠️ Tech Stack / Tecnologías

| Technology / Tecnología | Version / Versión | Purpose / Propósito |
|-------------------------|-------------------|---------------------|
| **Laravel**             | 13.x       | Backend PHP Framework |
| **PHP**                 | 8.4+              | Programming Language |
| **MariaDB**             | 10.x+             | Relational Database |
| **Bootstrap**           | 5.3.x             | CSS Framework (UI) |
| **Nginx**               | Latest            | Web Server (Production) |
| **Cron**                | System            | Task Scheduling (Automation) |

---

## 💻 Local Installation / Instalación Local

Follow these steps to set up the project in your local development environment:  
*(Sigue estos pasos para configurar el proyecto en tu entorno de desarrollo local):*

1. **Clone the repository / Clonar el repositorio**:
   ```bash
   git clone https://github.com/ysflamine/alivecheck.git
   cd alivecheck
   ```
2. **Install dependencies / Instalar dependencias**:
   ```bash
   composer install
   ```
3. **Setup environment / Configurar el entorno**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Edit the `.env` file and configure your MariaDB/MySQL database credentials).‬*
4. **Configure Admin Login / Configurar Login de Administrador**:
   Generate a secure password hash by running:
   ```bash
   php artisan tinker
   ```
   **Inside tinker, type / Dentro de tinker,‍ escribe**:
   ```php
   echo Hash::make('your_password');
   ```
   **Copy the output (starts with `$2y$`) and paste it in `.env` / Copia la salida y pégala en `.env`**:
   ```env
   ADMIN_USER="admin"
   ADMIN_PASS="$2y$10$..."
   ```
5. **Migrate and seed / Migrar y poblar la base de datos**:
   ```bash
   php artisan migrate --seed
   ```
6. **Start development server / Arrancar el servidor**:
   ```bash
   php artisan serve
   ```
7. **(Optional) Simulate Cron locally / (Opcional) Simular el Cron localmente**:
   To test the automated background monitoring without configuring your OS cron:
   ```bash
   php artisan schedule:work
   ```

---

## 🚀 Server Deployment / Despliegue en Servidor

Basic steps to deploy on a Debian/Ubuntu server with Nginx:  
*(Pasos básicos para desplegar en un servidor Debian/Ubuntu con Nginx):*

1. Clone the repository into `/var/www/alivecheck`:
   ```bash
   git clone https://github.com/ysflamine/alivecheck.git /var/www/alivecheck
   cd /var/www/alivecheck
   ```
2. Install production dependencies:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
3. Configure the `.env` file with production credentials and cache the configuration:
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan config:cache
   ```
4. **Run database migrations / Ejecutar migraciones**:
   ```bash
   php artisan migrate --force
   ```
5. Set correct permissions:
   ```bash
   sudo chown -R www-data:www-data /var/www/alivecheck
   sudo chmod -R 775 /var/www/alivecheck/storage /var/www/alivecheck/bootstrap/cache
   ```
6. **Configure the system Cron (Crucial for automation) / Configurar el Cron del sistema (Crucial para la automatización)**:
   Open the crontab editor (`crontab -e`) and add this single line at the end:
   ```bash
   * * * * * cd /var/www/alivecheck && php artisan schedule:run >> /dev/null 2>&1
   ```
7. Configure the Nginx server block to point to the `public/` directory and enable PHP 8.︉4 FPM.​
