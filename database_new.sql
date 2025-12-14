-- Nueva base de datos simplificada y funcional
CREATE DATABASE IF NOT EXISTS inventario;
USE inventario;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    rol ENUM('administrador', 'empleado') DEFAULT 'empleado',
    activo BOOLEAN DEFAULT TRUE,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de categorías
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

-- Tabla de productos
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    categoria_id INT,
    stock INT DEFAULT 0,
    stock_minimo INT DEFAULT 0,
    precio_unitario DECIMAL(10,2) NOT NULL,
    unidad_medida VARCHAR(50) DEFAULT 'unidad',
    descripcion TEXT,
    activo BOOLEAN DEFAULT TRUE,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Tabla de movimientos
CREATE TABLE IF NOT EXISTS movimientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    tipo ENUM('entrada', 'salida') NOT NULL,
    cantidad INT NOT NULL,
    usuario_id INT NOT NULL,
    notas TEXT,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Insertar usuario administrador por defecto
INSERT INTO usuarios (usuario, contrasena, rol) VALUES 
('admin', 'admin123', 'administrador')
ON DUPLICATE KEY UPDATE usuario=usuario;

-- Insertar categorías de ejemplo
INSERT INTO categorias (nombre, descripcion) VALUES 
('Electrónicos', 'Productos electrónicos varios'),
('Oficina', 'Útiles de oficina'),
('Limpieza', 'Productos de limpieza')
ON DUPLICATE KEY UPDATE nombre=nombre;

-- Insertar productos de ejemplo
INSERT INTO productos (codigo, nombre, categoria_id, stock, precio_unitario) VALUES 
('LAP001', 'Laptop HP', 1, 10, 5000.00),
('MOU001', 'Mouse Inalámbrico', 1, 25, 150.00),
('PAP001', 'Paquete de Hojas A4', 2, 100, 25.00)
ON DUPLICATE KEY UPDATE nombre=nombre;
