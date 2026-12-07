# 🛒 Delivery Trinidad — Sistema de Pedidos Local

Aplicación web completa para que comercios locales ofrezcan sus productos y los clientes armen pedidos con seguimiento. Incluye roles, gestión de catálogo, asignación de repartidores y panel administrativo.

> Proyecto final — DPW-302 Diseño y Programación Web III, Instituto Tecnológico INCOS, Trinidad (Beni), Bolivia.

![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)

![Pantalla de login](docs/screenshots/login.png)

## ✨ Funcionalidades

### Lado cliente

- Registro e inicio de sesión con validación.
- Exploración de comercios y productos por categoría.
- Armado de pedido con productos, cantidades, dirección y método de pago (efectivo / QR / transferencia).
- Seguimiento del estado: `pendiente → confirmado → en_camino → entregado`.
- Historial de pedidos.

### Lado administrador

- Panel con estadísticas generales.
- CRUD completo de comercios, productos y repartidores.
- Asignación de repartidores y actualización del estado de cada pedido.
- Middleware de autenticación y autorización por roles (`admin` / `cliente`).

## 🖼️ Capturas

| Login | Panel de administración | Catálogo de comercios |
|---|---|---|
| ![Login](docs/screenshots/login.png) | ![Dashboard](docs/screenshots/dashboard.png) | ![Comercios](docs/screenshots/comercios.png) |

## 🧱 Stack

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.2 + Laravel 11 |
| Frontend | Blade + Bootstrap 5.3 + JavaScript |
| Base de datos | MySQL 8 (Eloquent ORM) |
| Autenticación | Sesiones, bcrypt y reglas de contraseña de Laravel |
| Arquitectura | MVC + middleware por roles |

## 🗄️ Base de datos

7 tablas con relaciones bien definidas:

```text
Pedido ────< Detalle_Pedido >──── Producto ────< Comercio
   │                                               │
   ├──< Pago (1:1)                                 │
   └──────────── Comercio (recibe) ────────────────┘
   └──────────── Repartidor (entrega)
```

| Tabla | Propósito |
|---|---|
| `users` | Clientes y administradores |
| `comercios` | Negocios afiliados |
| `productos` | Catálogo de cada comercio |
| `repartidores` | Encargados de entrega |
| `pedidos` | Pedidos realizados |
| `detalle_pedidos` | Productos y cantidades (N:M) |
| `pagos` | Pago asociado a cada pedido (1:1) |

El diseño completo y el diccionario de datos están en [`docs/diseno-base-datos.md`](docs/diseno-base-datos.md).

## 🚀 Instalación local

Requisitos: PHP ≥ 8.2, Composer y MySQL 8.

```bash
composer install
cp .env.example .env
php artisan key:generate

# Crear la base de datos
mysql -u root -p -e "CREATE DATABASE delivery_trinidad CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Configurar credenciales en .env y ejecutar migraciones
php artisan migrate --seed
php artisan serve
```

Abrir: **http://127.0.0.1:8000**

### Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@deliverytrinidad.com` | `admin1234` |
| Cliente | `cliente@deliverytrinidad.com` | `cliente1234` |

El seeder también crea 2 comercios, 5 productos, 2 repartidores y 3 pedidos de
ejemplo (pendiente, en camino y entregado) con sus pagos, para que el panel y
los reportes tengan datos desde el primer arranque.

## 📁 Estructura del proyecto

```text
app/
├── Http/
│   ├── Controllers/    # Auth, Comercio, Producto, Pedido, Repartidor, Dashboard
│   └── Middleware/     # EsAdmin
├── Models/             # User, Comercio, Producto, Pedido, DetallePedido, Pago, Repartidor
└── Providers/
database/
├── migrations/         # 7 migraciones con el esquema completo
└── seeders/            # Datos de demostración
resources/views/        # Vistas Blade
routes/web.php          # Rutas con grupos de middleware
docs/                   # Diseño de la base de datos
```

## 🎯 Lo que demuestra este proyecto

- Desarrollo full stack con **Laravel 11** y el patrón MVC.
- Modelado relacional con **7 tablas** y relaciones N:M / 1:1.
- Autenticación, sesiones y **autorización por roles**.
- CRUD completo y validación del lado del servidor.
- Interfaz responsive con Blade + Bootstrap.
- Flujo de estados de un pedido de extremo a extremo.

## 🔮 Mejoras previstas

- Historial de pagos y conciliación.
- Multitenencia por comercio.
- API REST para una futura app móvil.
- Notificaciones en tiempo real.

## 👤 Autor

**Jhon Rafael Salas Ara**
Estudiante de Ingeniería de Sistemas — Instituto Tecnológico INCOS, Trinidad (Beni), Bolivia.

Proyecto final DPW-302 — 2026.
