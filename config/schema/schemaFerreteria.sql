CREATE DATABASE IF NOT EXISTS ferreteria;
USE ferreteria;

-- Drop de tablas en reversa para no generar conflictos de integridad referencial
DROP TABLE IF EXISTS SOLICITUD_COMPRA;
DROP TABLE IF EXISTS DETALLE_COMPRA;
DROP TABLE IF EXISTS COMPRA;
DROP TABLE IF EXISTS DETALLE_VENTA;
DROP TABLE IF EXISTS CUENTA_CORRIENTE;
DROP TABLE IF EXISTS VENTA;
DROP TABLE IF EXISTS LOG_ACCESO;
DROP TABLE IF EXISTS USUARIO;
DROP TABLE IF EXISTS PRODUCTO;
DROP TABLE IF EXISTS PROVEEDOR;
DROP TABLE IF EXISTS CLIENTE;

CREATE TABLE CLIENTE (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    razon_social VARCHAR(100) NOT NULL,
    cuit_cuil VARCHAR(13) NULL,
    limite_credito DECIMAL(12,2) DEFAULT 0.00,
    estado TINYINT(1) DEFAULT 1
);

CREATE TABLE PRODUCTO (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    codigo_barras VARCHAR(13) UNIQUE NOT NULL,
    descripcion VARCHAR(100) NOT NULL,
    precio_costo DECIMAL(10,2) NOT NULL,
    precio_venta DECIMAL(10,2) NOT NULL,
    stock_actual INT NOT NULL,
    stock_minimo INT NOT NULL
);

CREATE TABLE PROVEEDOR (
    id_proveedor INT AUTO_INCREMENT PRIMARY KEY,
    razon_social VARCHAR(100) NOT NULL,
    cuit VARCHAR(13) NOT NULL,
    telefono VARCHAR(20) NULL
);

CREATE TABLE VENTA (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    numero_factura VARCHAR(20) NOT NULL,
    fecha_hora DATETIME NOT NULL,
    id_cliente INT NULL, 
    forma_pago VARCHAR(20) NOT NULL,
    monto_total DECIMAL(12,2) NOT NULL,
    cae_afip VARCHAR(14) NULL,
    referencia_interna VARCHAR(20) NULL UNIQUE,
    CONSTRAINT fk_venta_cliente FOREIGN KEY (id_cliente) REFERENCES CLIENTE(id_cliente)
);

CREATE TABLE CUENTA_CORRIENTE (
    id_movimiento_cc INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    fecha_hora DATETIME NOT NULL,
    tipo_movimiento ENUM('DEBITO', 'CREDITO') NOT NULL,
    monto DECIMAL(12,2) NOT NULL,
    saldo_resultante DECIMAL(12,2) NOT NULL,
    id_venta INT NULL,
    CONSTRAINT fk_cc_cliente FOREIGN KEY (id_cliente) REFERENCES CLIENTE(id_cliente),
    CONSTRAINT fk_cc_venta FOREIGN KEY (id_venta) REFERENCES VENTA(id_venta)
);

CREATE TABLE DETALLE_VENTA (
    id_detalle_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_venta_venta FOREIGN KEY (id_venta) REFERENCES VENTA(id_venta),
    CONSTRAINT fk_detalle_venta_producto FOREIGN KEY (id_producto) REFERENCES PRODUCTO(id_producto)
);

CREATE TABLE COMPRA (
    id_compra INT AUTO_INCREMENT PRIMARY KEY,
    id_proveedor INT NOT NULL,
    numero_remito VARCHAR(20) NOT NULL,
    fecha_emision DATETIME NOT NULL,
    monto_total DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_compra_proveedor FOREIGN KEY (id_proveedor) REFERENCES PROVEEDOR(id_proveedor)
);

CREATE TABLE DETALLE_COMPRA (
    id_detalle_compra INT AUTO_INCREMENT PRIMARY KEY,
    id_compra INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_costo_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_compra_compra FOREIGN KEY (id_compra) REFERENCES COMPRA(id_compra),
    CONSTRAINT fk_detalle_compra_producto FOREIGN KEY (id_producto) REFERENCES PRODUCTO(id_producto)
);

CREATE TABLE SOLICITUD_COMPRA (
    id_solicitud_compra INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT NOT NULL,
    id_venta INT NULL,
    fecha_hora DATETIME NOT NULL,
    stock_actual INT NOT NULL,
    stock_minimo INT NOT NULL,
    cantidad_solicitada INT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'PENDIENTE',
    CONSTRAINT fk_solicitud_compra_producto FOREIGN KEY (id_producto) REFERENCES PRODUCTO(id_producto),
    CONSTRAINT fk_solicitud_compra_venta FOREIGN KEY (id_venta) REFERENCES VENTA(id_venta)
);

CREATE TABLE USUARIO (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(50) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    rol ENUM('ADMIN', 'VENDEDOR') NOT NULL,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE LOG_ACCESO (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_hora DATETIME NOT NULL,
    accion VARCHAR(100) NOT NULL,
    CONSTRAINT fk_log_usuario FOREIGN KEY (id_usuario) REFERENCES USUARIO(id_usuario)
);

RENAME TABLE `CLIENTE` TO `cliente`;
RENAME TABLE `PRODUCTO` TO `producto`;
RENAME TABLE `PROVEEDOR` TO `proveedor`;
RENAME TABLE `VENTA` TO `venta`;
RENAME TABLE `CUENTA_CORRIENTE` TO `cuenta_corriente`;
RENAME TABLE `DETALLE_VENTA` TO `detalle_venta`;
RENAME TABLE `COMPRA` TO `compra`;
RENAME TABLE `DETALLE_COMPRA` TO `detalle_compra`;
RENAME TABLE `SOLICITUD_COMPRA` TO `solicitud_compra`;
RENAME TABLE `USUARIO` TO `usuario`;
RENAME TABLE `LOG_ACCESO` TO `log_acceso`;

-- PORQUE USAR REFERENCIAS ENTRE TABLAS (FOREIGN KEYS):
--Integridad Referencial: La base de datos se encarga de proteger tus datos. Por ejemplo, te impedirá registrar un detalle de venta (DETALLE_VENTA) asociado a un id_venta que no existe, o borrar un cliente (CLIENTE) que tiene cuentas corrientes o ventas activas.
--Consistencia: Evita que queden "datos huérfanos" (registros en tablas hijas que apuntan a padres que ya fueron eliminados).
--Documentación automática: Al mirar la estructura, cualquier otro desarrollador (o tú mismo en el futuro) entiende perfectamente cómo se relacionan las tablas.