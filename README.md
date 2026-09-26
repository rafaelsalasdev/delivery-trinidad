# Delivery Trinidad — Sistema de Pedidos Local

Aplicación web completa para que comercios locales ofrezcan sus productos y
los clientes armen pedidos con seguimiento en tiempo real por el
administrador. Incluye roles, gestión de catálogo y asignación de
repartidores.

![Laravel](https://img.shields.io/badge/Laravel-11-red)
![MySQL](https://img.shields.io/badge/MySQL-8-blue)
![PHP](https://img.shields.io/badge/PHP-8.2-purple)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-violet)

## Funcionalidades

**Lado cliente**
- Registro e inicio de sesión con validación.
- Explorar comercios y sus productos por categoría.
- Armar pedido eligiendo productos, cantidades, dirección de entrega y método de pago (efectivo / QR / transferencia).
- Seguimiento del estado del pedido: `pendiente → confirmado → en_camino → entregado`.

**Lado administrador**
- Panel con estadísticas generales.
- CRUD completo de comercios, productos y repartidores.
- Asignación de repartidores y actualización del estado de cada pedido.
- Middleware de autenticación y autorización por roles (`admin` / `cliente`).

## Stack

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.2 + Laravel 11 |
| Frontend | Blade + Bootstrap 5.3 (HTML/CSS/JS) |
| Base de datos | MySQL 8 (Eloquent ORM) |
| Autenticación | Sesiones, bcrypt, reglas de contraseña de Laravel |

## Arquitectura de la base de datos

7 tablas con relaciones bien definidas (cliente, comercio, producto,
repartidor, pedido, detalle_pedido N:M, pago 1:1). Diagrama y diccionario
de datos en [`docs/diseno-base-datos.md`](docs/diseno-base-datos.md).

```
Pedido ────< Detalle_Pedido >──── Producto ────< Comercio
   │                                               ▲
   │──< Pago (1:1)                                  │
   │                                               │
Comercio (recibe) ───── Pedido ───── Repartidor (entrega)
```

## Estructura del proyecto

```
app/
├── Http/
│   ├── Controllers/    # Auth, Comercio, Producto, Pedido, Repartidor, Dashboard
│   └── Middleware/     # EsAdmin
├── Models/             # User, Comercio, Producto, Pedido, DetallePedido, Pago, Repartidor
├── Providers/          # AppServiceProvider
database/
├── migrations/         # 7 migraciones con esquema completo
└── seeders/            # Datos de demostración
resources/views/        # 21 vistas Blade
routes/web.php          # Rutas web con grupos de middleware
```

## Instalación local

Requisitos: PHP ≥ 8.2, Composer, MySQL 8.

```bash
composer create-project laravel/laravel delivery-trinidad
# copiar los archivos de este repositorio sobre el proyecto
composer install
cp .env.example .env         # configurar credenciales de MySQL
php artisan key:generate
php artisan migrate --seed
php artisan serve            # http://localhost:8000
```

### Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Admin | `admin@deliverytrinidad.com` | `admin1234` |
| Cliente | `cliente@deliverytrinidad.com` | `cliente1234` |

## Estado

Proyecto funcional y en producción local. Tareas de mejora previstas:
historial de pagos, multitenancy por comercio y API REST para una app móvil.

Autor: Jhon Rafael Salas Ara.