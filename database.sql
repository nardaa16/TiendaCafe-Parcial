-- Creación de la base de datos si no existe
CREATE DATABASE IF NOT EXISTS tienda_cafe;
USE tienda_cafe;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    contrasena VARCHAR(50) NOT NULL,  -- En un caso real, esto debería ser hasheado
    rol ENUM('admin', 'cliente') NOT NULL DEFAULT 'cliente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar un usuario administrador por defecto (usuario: admin, contraseña: 12345)
INSERT INTO usuarios (usuario, contrasena, rol) VALUES 
('admin', '12345', 'admin'),
('cliente', '12345', 'cliente');

-- Tabla de productos
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255)
);

-- Tabla de pedidos
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente', 'en_proceso', 'enviado', 'entregado') DEFAULT 'pendiente',
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Tabla de detalles de pedido
CREATE TABLE IF NOT EXISTS detalles_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- Insertar algunos productos de ejemplo si no existen
INSERT IGNORE INTO productos (nombre, descripcion, precio) VALUES
('Café Americano', 'Café negro americano', 5.99),
('Cappuccino', 'Café con leche espumosa', 6.50),
('Latte', 'Café con leche vaporizada', 6.00);

-- Insertar algunos pedidos de ejemplo para el usuario cliente (ID 2)
-- Nota: Asegúrate de que el usuario con ID 2 sea el cliente
INSERT INTO pedidos (usuario_id, fecha_pedido, estado, total) VALUES
(2, '2023-11-01 10:30:00', 'entregado', 12.49),
(2, '2023-12-01 15:45:00', 'enviado', 18.99);

-- Detalles de los pedidos de ejemplo
INSERT INTO detalles_pedido (pedido_id, producto_id, cantidad, precio_unitario) VALUES
(1, 1, 1, 5.99),
(1, 2, 1, 6.50),
(2, 2, 2, 6.50),
(2, 3, 1, 6.00);
