# 🎮 Sistema de Gestión de Solicitudes y Tienda Retro

Este proyecto es una aplicación Full-Stack desarrollada en **Laravel 13** que combina una tienda pública de videojuegos retro con un robusto **Sistema de Gestión de Solicitudes (Tickets)**. 

Aunque el caso de uso es una tienda (donde los clientes compran juegos y piden soporte), el núcleo del sistema es un gestor de solicitudes que permite registrar, auditar y gestionar peticiones de clientes, cumpliendo con los más altos estándares de seguridad y arquitectura solicitados en la prueba técnica.

## 🚀 Características Principales

### 1. Parte Pública (Clientes)
*   **Catálogo de Juegos:** Visualización de stock con imágenes, precios en USD y conversión automática a Bolívares (VES) usando la tasa del BCV en tiempo real.
*   **Pasarela de Compra:** Los clientes registrados pueden iniciar la compra de un juego mediante un modal de pago seguro (simulado con datos bancarios), lo cual genera automáticamente un **Ticket de Compra**.
*   **Sistema de Solicitudes (Tickets):** Cualquier usuario puede crear una solicitud pública (ej. recuperación de cuenta) generando un código de seguimiento único (ej. `SOL2026-000001`).
*   **Chat de Soporte:** Widget flotante para comunicación directa en tiempo real entre clientes y administradores.
*   **Modo Oscuro/Claro:** Interfaz adaptativa con preferencias guardadas en el navegador.

### 2. Panel de Administración (Protegido por Rol)
*   **Login Seguro y Separado:** Acceso exclusivo para administradores mediante una ruta secreta (`/admin/login`), diferenciando los roles en la base de datos.
*   **Gestión de Solicitudes (Tickets):** Bandeja de entrada con filtros por código, usuario, correo, fecha y estado. Permite aprobar, rechazar y responder tickets, guardando auditoría.
*   **Gestión de Stock (CRUD):** Creación, edición y búsqueda de videojuegos, con subida de imágenes y cálculo dinámico de precios.
*   **Chat Interno:** Sala de mensajería para comunicación entre administradores y clientes.
*   **Tablero de Indicadores (Dashboard):** Estadísticas en tiempo real (clientes, juegos, soportes) con gráficos dinámicos generados con Chart.js.

---

## 🛡️ Seguridad Implementada (OWASP Top 10)
La seguridad fue el eje transversal del desarrollo. Se implementaron las siguientes mitigaciones:

*   **Inyección SQL:** Uso exclusivo del ORM **Eloquent**. Cero consultas SQL concatenadas.
*   **Cross-Site Scripting (XSS):** Uso estricto de la sintaxis `{{ }}` de Blade para el escape automático de HTML en todas las vistas.
*   **Cross-Site Request Forgery (CSRF):** Tokens `@csrf` implementados en el 100% de los formularios que mutan estado.
*   **Control de Acceso (IDOR y Roles):** 
    *   Middleware `auth` protegiendo todas las rutas administrativas.
    *   **Sistema de Roles:** Separación estricta entre `cliente` y `admin`. El login de administradores rechaza a los clientes y viceversa.
*   **Hashing de Credenciales:** Contraseñas almacenadas con `bcrypt` (por defecto en Laravel Breeze).
*   **Fuerza Bruta:** Protección nativa de Rate Limiting en los inicios de sesión.
*   **Gestión de Secretos:** El archivo `.env` está excluido del control de versiones; se incluye `.env.example`.
*   **Protección de Datos Sensibles:** En la pasarela de compra, los datos de la tarjeta se enmascaran (solo se guardan los últimos 4 dígitos) antes de persistirlos en la base de datos.

---

## 🛠️ Stack Tecnológico
*   **Backend:** PHP 8.6 / Laravel 13
*   **Frontend:** Laravel Blade + Alpine.js + Tailwind CSS (con Vite)
*   **Base de Datos:** SQLite (fácil despliegue, migrable a MySQL/PostgreSQL)
*   **Librerías Adicionales:** Chart.js (Gráficos), DolarApi (Tasa BCV en tiempo real).

---

## ⚙️ Instalación y Ejecución Local

1. Clonar el repositorio:
   ```bash
   git clone https://github.com/tu-usuario/tu-repositorio.git
   cd tu-repositorio

2. Instalar dependencias de PHP y Node
composer install
npm install

3. Configurar el entorno
cp .env.example .env
php artisan key:generate
# (Asegúrate de configurar DB_CONNECTION=sqlite en tu .env)

4. Crear la base de datos SQLite, migrar y enlazar almacenamiento
# (Si estás en Windows PowerShell, usa el comando New-Item; si estás en Linux/Mac, usa touch)
New-Item -ItemType File -Path database/database.sqlite -Force
php artisan migrate
php artisan storage:link

5. Compilar los assets y arrancar el servidor
npm run build
php artisan serve

🔐 Credenciales de Prueba
Para acceder al panel de administración, puedes usar las siguientes credenciales o crear una cuenta nueva y cambiarle el rol desde la base de datos:

URL de Admin: http://127.0.0.1:8000/admin/login

Email: admin@mitienda.com

Password: password

(Nota: Para crear un admin desde consola: php artisan tinker -> \App\Models\User::where('email', '...')->update(['role' => 'admin']);)

📈 Mejoras Previstas
Integración con pasarelas de pago reales (Stripe, PayPal, Mercantil).

Implementación de WebSockets (Laravel Reverb) para el chat en tiempo real sin polling.

Envío automatizado de correos electrónicos con SendGrid o Mailgun para la recuperación de cuentas.
