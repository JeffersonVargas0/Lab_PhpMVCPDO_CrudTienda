USE tienda;

-- Insertar clientes de prueba (asegurando que el cliente con ID 1 exista)
INSERT IGNORE INTO clientes (id, nombre, email, password, direccion) VALUES 
(1, 'Juan Pérez', 'juan.perez@example.com', '$2y$10$wT8f6O/U6fWv.j/3rI4M1e.7v1.89/yR6pY4i2h7J8Q9R0T1Y2U3I', 'Av. Siempre Viva 742'),
(2, 'María Gómez', 'maria.gomez@example.com', '$2y$10$wT8f6O/U6fWv.j/3rI4M1e.7v1.89/yR6pY4i2h7J8Q9R0T1Y2U3I', 'Calle Luna 45'),
(3, 'Carlos López', 'carlos.lopez@example.com', '$2y$10$wT8f6O/U6fWv.j/3rI4M1e.7v1.89/yR6pY4i2h7J8Q9R0T1Y2U3I', 'Plaza Mayor 12');

-- Insertar productos de prueba
INSERT IGNORE INTO productos (id, nombre, descripcion, precio, stock, imagen) VALUES 
(1, 'Laptop Dell XPS 13', 'Laptop ultraligera de 13 pulgadas, 16GB RAM, 512GB SSD.', 1299.99, 10, 'https://via.placeholder.com/150'),
(2, 'Monitor LG 27"', 'Monitor 4K UHD con soporte HDR.', 349.50, 25, 'https://via.placeholder.com/150'),
(3, 'Teclado Mecánico Keychron', 'Teclado inalámbrico retroiluminado RGB.', 95.00, 50, 'https://via.placeholder.com/150'),
(4, 'Mouse Logitech MX Master 3', 'Mouse inalámbrico ergonómico de alta precisión.', 89.99, 30, 'https://via.placeholder.com/150'),
(5, 'Auriculares Sony WH-1000XM4', 'Auriculares con cancelación de ruido activa.', 298.00, 15, 'https://via.placeholder.com/150');
