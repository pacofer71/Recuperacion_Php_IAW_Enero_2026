-- Tabla VideoJuego
CREATE TABLE videojuegos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) UNIQUE NOT NULL,
    descripcion TEXT,
    categoria ENUM('Accion', 'Aventura', 'RPG', 'Deportes') NOT NULL,
    disponible ENUM('SI', 'NO') NOT NULL DEFAULT 'SI',
    precio DECIMAL(5,2) NOT NULL
);
-- Datos de Ejemplo
INSERT INTO videojuegos (nombre, descripcion, categoria, disponible, precio) VALUES
('The Legend of Zelda: Breath of the Wild', 'Aventura en mundo abierto para Nintendo Switch.', 'Aventura', 'SI', 59.99),
('Grand Theft Auto V', 'Juego de acción en mundo abierto con múltiples personajes.', 'Accion', 'SI', 39.99),
('The Witcher 3: Wild Hunt', 'RPG de mundo abierto basado en las novelas de Andrzej Sapkowski.', 'RPG', 'SI', 49.99),
('FIFA 24', 'Simulación deportiva de fútbol con licencias oficiales.', 'Deportes', 'SI', 69.99),
('Red Dead Redemption 2', 'Acción y aventura ambientada en el viejo oeste.', 'Aventura', 'SI', 59.99),
('Dark Souls III', 'RPG de acción conocido por su dificultad desafiante.', 'RPG', 'SI', 44.99),
('Call of Duty: Modern Warfare II', 'Shooter en primera persona con campaña y multijugador.', 'Accion', 'SI', 69.99),
('Minecraft', 'Juego de construcción y supervivencia en un mundo abierto.', 'Aventura', 'SI', 29.99),
('NBA 2K24', 'Simulación deportiva de baloncesto.', 'Deportes', 'NO', 59.99),
('Elden Ring', 'RPG de mundo abierto creado por FromSoftware.', 'RPG', 'SI', 59.99);
