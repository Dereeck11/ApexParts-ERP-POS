-- ============================================================================
-- ApexParts ERP / POS — Esquema Oficial de Base de Datos (MySQL / MariaDB)
-- ============================================================================

DROP DATABASE IF EXISTS apexparts_db;
CREATE DATABASE apexparts_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE apexparts_db;

-- 1. Roles de usuario
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Puestos de empleados
CREATE TABLE puestos (
    id_puesto INT AUTO_INCREMENT PRIMARY KEY,
    nombre_puesto VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Estados de empleado
CREATE TABLE estados_empleado (
    id_estado INT AUTO_INCREMENT PRIMARY KEY,
    nombre_estado VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Empleados
CREATE TABLE empleados (
    id_empleado INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    apellido VARCHAR(80) NOT NULL,
    identidad VARCHAR(30) NOT NULL UNIQUE,
    id_puesto INT NULL,
    id_estado INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_empleados_puesto FOREIGN KEY (id_puesto) REFERENCES puestos(id_puesto) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_empleados_estado FOREIGN KEY (id_estado) REFERENCES estados_empleado(id_estado) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Usuarios del sistema
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(120) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    id_rol INT NOT NULL,
    id_empleado INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_usuarios_rol FOREIGN KEY (id_rol) REFERENCES roles(id_rol) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_usuarios_empleado FOREIGN KEY (id_empleado) REFERENCES empleados(id_empleado) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Configuración fiscal SAR y datos del negocio
CREATE TABLE configuracion (
    id INT PRIMARY KEY DEFAULT 1,
    nombre_empresa VARCHAR(150) NOT NULL,
    rtn VARCHAR(30) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    telefono VARCHAR(40) NOT NULL,
    cai VARCHAR(80) NOT NULL,
    rango_inicial VARCHAR(40) NOT NULL,
    rango_final VARCHAR(40) NOT NULL,
    fecha_limite DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Clientes
CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cliente VARCHAR(120) NOT NULL,
    dni_rtn VARCHAR(30) NOT NULL UNIQUE,
    telefono VARCHAR(30) DEFAULT '',
    estado ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Proveedores
CREATE TABLE proveedores (
    id_proveedor INT AUTO_INCREMENT PRIMARY KEY,
    nombre_empresa VARCHAR(150) NOT NULL,
    rtn VARCHAR(30) NOT NULL,
    telefono VARCHAR(30) DEFAULT '',
    email VARCHAR(120) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Productos / Repuestos
CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(40) NOT NULL UNIQUE,
    nombre_producto VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    stock_minimo INT NOT NULL DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_productos_nombre (nombre_producto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Catálogo de tipos de movimiento de inventario
CREATE TABLE tipos_movimiento (
    id_tipo INT AUTO_INCREMENT PRIMARY KEY,
    nombre_tipo VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Catálogo de motivos de movimiento
CREATE TABLE motivos_movimiento (
    id_motivo INT AUTO_INCREMENT PRIMARY KEY,
    descripcion_motivo VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Movimientos de inventario (Kardex)
CREATE TABLE movimientos (
    id_movimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT NOT NULL,
    id_empleado INT NOT NULL,
    id_tipo INT NOT NULL,
    id_motivo INT NOT NULL,
    cantidad INT NOT NULL,
    observacion VARCHAR(255) DEFAULT '',
    fecha_movimiento TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mov_producto FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_mov_empleado FOREIGN KEY (id_empleado) REFERENCES empleados(id_empleado) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_mov_tipo FOREIGN KEY (id_tipo) REFERENCES tipos_movimiento(id_tipo) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_mov_motivo FOREIGN KEY (id_motivo) REFERENCES motivos_movimiento(id_motivo) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_mov_fecha (fecha_movimiento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Ventas / Facturas
CREATE TABLE ventas (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    num_factura VARCHAR(50) NOT NULL UNIQUE,
    total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    id_usuario INT NOT NULL,
    id_cliente INT NOT NULL,
    fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('ACTIVA', 'ANULADA') NOT NULL DEFAULT 'ACTIVA',
    CONSTRAINT fk_ventas_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_ventas_cliente FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_ventas_fecha_estado (fecha, estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Detalle de ventas
CREATE TABLE detalle_ventas (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario_aplicado DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_det_venta FOREIGN KEY (id_venta) REFERENCES ventas(id_venta) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_det_producto FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Arqueos de caja
CREATE TABLE arqueos_caja (
    id_arqueo INT AUTO_INCREMENT PRIMARY KEY,
    fecha_arqueo DATE NOT NULL,
    hora_arqueo TIME NOT NULL,
    monto_sistema DECIMAL(12,2) NOT NULL,
    monto_real DECIMAL(12,2) NOT NULL,
    diferencia DECIMAL(12,2) NOT NULL,
    id_usuario INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_arqueos_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Logs de auditoría
CREATE TABLE logs_actividad (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    accion VARCHAR(80) NOT NULL,
    detalle VARCHAR(255) DEFAULT '',
    ip VARCHAR(45) DEFAULT '0.0.0.0',
    fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_logs_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_logs_fecha (fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DATOS SEED INICIALES (DEMO)
-- ============================================================================

INSERT INTO roles (id_rol, nombre_rol) VALUES
(1, 'Administrador'),
(2, 'Cajero'),
(3, 'Bodega');

INSERT INTO puestos (id_puesto, nombre_puesto) VALUES
(1, 'Gerente General'),
(2, 'Vendedor de Mostrador'),
(3, 'Encargado de Inventario');

INSERT INTO estados_empleado (id_estado, nombre_estado) VALUES
(1, 'Activo'),
(2, 'Inactivo'),
(3, 'Vacaciones');

INSERT INTO empleados (id_empleado, nombre, apellido, identidad, id_puesto, id_estado) VALUES
(1, 'Administrador', 'ApexParts', '0801-1995-00001', 1, 1);

-- Usuario demo: admin / admin123 (hash bcrypt generado con password_hash)
INSERT INTO usuarios (id_usuario, nombre_completo, username, password_hash, id_rol, id_empleado) VALUES
(1, 'Administrador ApexParts', 'admin', '$2y$10$eEnXPuS0h6y7ccSXwJ7spON/ngQkAMg5FTP4ikhITE6ysk9b7kW/e', 1, 1);

INSERT INTO configuracion (id, nombre_empresa, rtn, direccion, telefono, cai, rango_inicial, rango_final, fecha_limite) VALUES
(1, 'ApexParts Repuestos S. de R.L.', '08019026123456', 'Barrio El Centro, Santa Bárbara, Honduras', '+504 2643-0000', '35BD6A-0195F4-B342A1-6E78C0-202601-1A', '000-001-01-00000001', '000-001-01-00005000', '2027-12-31');

INSERT INTO clientes (id_cliente, nombre_cliente, dni_rtn, telefono, estado) VALUES
(1, 'Consumidor Final', '00000000000000', '', 'activo'),
(2, 'Taller Mecánico El Progreso', '08011990112233', '9900-1122', 'activo');

INSERT INTO proveedores (nombre_empresa, rtn, telefono, email) VALUES
('Importadora AutoRepuestos HN', '08019010998877', '2550-4400', 'ventas@autorepuestoshn.example');

INSERT INTO tipos_movimiento (id_tipo, nombre_tipo) VALUES
(1, 'Entrada'),
(2, 'Salida');

INSERT INTO motivos_movimiento (id_motivo, descripcion_motivo) VALUES
(1, 'Compra a proveedor'),
(2, 'Venta en mostrador'),
(3, 'Ajuste de inventario');

INSERT INTO productos (sku, nombre_producto, descripcion, precio, stock, stock_minimo) VALUES
('REP-FR001', 'Pastillas de Freno Delanteras Cerámicas', 'Juego de pastillas cerámicas compatibles con sedán japonés', 1250.00, 18, 5),
('REP-AC002', 'Filtro de Aceite Sintético', 'Filtro de alta eficiencia para motores 4 cilindros', 240.00, 35, 10),
('REP-AM003', 'Amortiguador Gas Presurizado', 'Amortiguador delantero heavy-duty', 1850.00, 4, 5),
('REP-BJ004', 'Juego de Bujías Iridium (4 pzas)', 'Encendido de alto rendimiento y larga duración', 920.00, 22, 6);
