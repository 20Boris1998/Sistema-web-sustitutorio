-- Esquema de base de datos ultranormalizado para sistema de inventarios

DROP DATABASE IF EXISTS inventarios_db;
CREATE DATABASE inventarios_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE inventarios_db;

-- 1. Tabla roles (catálogo de roles de usuario)
CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO roles (nombre) VALUES
('administrador'),
('operador');

-- 2. Tabla usuarios
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  contrasena VARCHAR(255) NOT NULL,
  nombre_completo VARCHAR(100),
  correo VARCHAR(100),
  rol_id INT NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_usuarios_rol FOREIGN KEY (rol_id)
    REFERENCES roles(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuario inicial (administrador) con contraseña en texto plano (1234567890)
INSERT INTO usuarios (usuario, contrasena, nombre_completo, correo, rol_id) VALUES
('juanboris', '1234567890', 'Juan Boris', 'juan.boris@example.com', 1);

-- 3. Tabla categorias
CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  descripcion TEXT,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_categorias_nombre UNIQUE (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categorias (nombre, descripcion) VALUES
('General', 'Categoría general por defecto'),
('Smartphones', 'Teléfonos inteligentes de distintas marcas'),
('Accesorios', 'Fundas, cargadores, protectores de pantalla y otros accesorios'),
('Tablets', 'Tablets y dispositivos similares'),
('Repuestos', 'Pantallas, baterías y otros repuestos para celulares');

-- 4. Tabla productos
CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(50) NOT NULL,
  nombre VARCHAR(150) NOT NULL,
  descripcion TEXT,
  categoria_id INT,
  precio_unitario DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  unidad_medida VARCHAR(20) DEFAULT 'unidad',
  stock INT NOT NULL DEFAULT 0,
  stock_minimo INT NOT NULL DEFAULT 0,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT uq_productos_codigo UNIQUE (codigo),
  CONSTRAINT fk_productos_categoria FOREIGN KEY (categoria_id)
    REFERENCES categorias(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO productos (codigo, nombre, descripcion, categoria_id, precio_unitario, unidad_medida, stock, stock_minimo) VALUES
('PRD001', 'Producto Ejemplo 1', 'Descripción ejemplo', 1, 10.00, 'unidad', 20, 5);

-- 5. Tabla tipos_movimiento (catálogo de tipos de movimiento)
CREATE TABLE tipos_movimiento (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tipos_movimiento (nombre) VALUES
('entrada'),
('salida');

-- 6. Tabla movimientos_inventario
CREATE TABLE movimientos_inventario (
  id INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT NOT NULL,
  usuario_id INT NOT NULL,
  tipo_id INT NOT NULL,
  cantidad INT NOT NULL,
  observaciones TEXT,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_movimientos_producto FOREIGN KEY (producto_id)
    REFERENCES productos(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_movimientos_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_movimientos_tipo FOREIGN KEY (tipo_id)
    REFERENCES tipos_movimiento(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Tabla bitacora_auditoria
CREATE TABLE bitacora_auditoria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT,
  accion VARCHAR(100) NOT NULL,
  tabla VARCHAR(100) NOT NULL,
  registro_id INT,
  detalle TEXT,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_bitacora_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
