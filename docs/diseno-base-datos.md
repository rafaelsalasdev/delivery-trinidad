# Diseño de base de datos — Sistema de Delivery/Pedidos Trinidad

Siguiendo la metodología de diseño conceptual (Chen, 1976 / Miguel et al.,
2000) vista en clase: identificación de entidades, relaciones, atributos,
dominios, identificadores y diagrama entidad-relación.

## 1. Entidades identificadas

| Entidad | Descripción |
|---|---|
| Cliente | Persona que se registra y realiza pedidos |
| Comercio | Negocio local afiliado a la plataforma |
| Producto | Artículo que ofrece un comercio |
| Repartidor | Persona encargada de entregar los pedidos |
| Pedido | Solicitud de compra hecha por un cliente a un comercio |
| Detalle_Pedido | Productos y cantidades que componen un pedido |
| Pago | Registro del pago asociado a un pedido |

## 2. Relaciones y cardinalidad

| Relación | Entidades | Cardinalidad |
|---|---|---|
| Realiza | Cliente — Pedido | (1,1) : (0,n) |
| Publica | Comercio — Producto | (1,1) : (0,n) |
| Recibe | Comercio — Pedido | (1,1) : (0,n) |
| Entrega | Repartidor — Pedido | (0,1) : (0,n) |
| Contiene | Pedido — Producto (vía Detalle_Pedido) | N:M |
| Tiene | Pedido — Pago | (1,1) : (1,1) |

## 3. Diccionario de datos

### Cliente (tabla `users`)
| Atributo | Tipo | Descripción |
|---|---|---|
| idCliente | INT (PK) | Identificador único |
| nombre | VARCHAR(100) | Nombre completo |
| email | VARCHAR(150) UNIQUE | Correo electrónico, usado para ingresar |
| password | VARCHAR | Contraseña encriptada (hash) |
| telefono | VARCHAR(20) | Teléfono de contacto |
| direccion | VARCHAR(255) | Dirección habitual |
| role | ENUM(cliente,admin) | Rol dentro del sistema |

### Comercio
| Atributo | Tipo | Descripción |
|---|---|---|
| idComercio | INT (PK) | Identificador único |
| nombre | VARCHAR(120) | Nombre del comercio |
| categoria | VARCHAR(60) | Rubro (comida rápida, farmacia, etc.) |
| direccion | VARCHAR(255) | Dirección física |
| telefono | VARCHAR(20) | Teléfono de contacto |
| horario | VARCHAR(60) | Horario de atención |

### Producto
| Atributo | Tipo | Descripción |
|---|---|---|
| idProducto | INT (PK) | Identificador único |
| idComercio | INT (FK) | Comercio al que pertenece |
| nombre | VARCHAR(120) | Nombre del producto |
| descripcion | TEXT | Detalle del producto |
| precio | DECIMAL(8,2) | Precio unitario en bolivianos |
| disponible | BOOLEAN | Si está disponible para la venta |

### Repartidor
| Atributo | Tipo | Descripción |
|---|---|---|
| idRepartidor | INT (PK) | Identificador único |
| nombre | VARCHAR(120) | Nombre completo |
| telefono | VARCHAR(20) | Teléfono de contacto |
| vehiculo | VARCHAR(40) | Tipo de vehículo (moto, bicicleta) |
| disponible | BOOLEAN | Si está disponible para asignación |

### Pedido
| Atributo | Tipo | Descripción |
|---|---|---|
| idPedido | INT (PK) | Identificador único |
| idCliente | INT (FK) | Cliente que realiza el pedido |
| idComercio | INT (FK) | Comercio que recibe el pedido |
| idRepartidor | INT (FK, nullable) | Repartidor asignado (opcional) |
| fecha | DATETIME | Fecha y hora del pedido |
| estado | ENUM | pendiente, confirmado, en_camino, entregado, cancelado |
| total | DECIMAL(8,2) | Monto total del pedido |
| direccion_entrega | VARCHAR(255) | Dirección donde se entrega |

### Detalle_Pedido
| Atributo | Tipo | Descripción |
|---|---|---|
| idDetalle | INT (PK) | Identificador único |
| idPedido | INT (FK) | Pedido al que pertenece |
| idProducto | INT (FK) | Producto incluido |
| cantidad | INT | Unidades solicitadas |
| subtotal | DECIMAL(8,2) | precio × cantidad |

### Pago
| Atributo | Tipo | Descripción |
|---|---|---|
| idPago | INT (PK) | Identificador único |
| idPedido | INT (FK, UNIQUE) | Pedido asociado (relación 1:1) |
| metodo | ENUM | efectivo, qr, transferencia |
| monto | DECIMAL(8,2) | Monto pagado |
| fecha | DATETIME | Fecha del pago |
| estado | ENUM | pendiente, pagado |

## 4. Diagrama Entidad-Relación

Ver el diagrama generado en la conversación de Claude (formato mermaid
erDiagram), disponible también como imagen exportable desde el chat.
