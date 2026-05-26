-- Base de datos para Recetas de Angy
CREATE DATABASE IF NOT EXISTS recetas_angy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE recetas_angy;

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    alt_text VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS galeria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    imagen VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS presupuestos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(80) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    producto VARCHAR(80) NOT NULL,
    plazo INT NOT NULL,
    extras VARCHAR(255) DEFAULT NULL,
    total DECIMAL(8,2) NOT NULL,
    creado_en DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users_data (
    idUser INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefono TEXT NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    direccion TEXT DEFAULT NULL,
    sexo ENUM('masculino', 'femenino', 'otro') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users_login (
    idLogin INT AUTO_INCREMENT PRIMARY KEY,
    idUser INT NOT NULL UNIQUE,
    usuario VARCHAR(100) NOT NULL UNIQUE,
    password TEXT NOT NULL,
    rol ENUM('admin','user') NOT NULL,
    FOREIGN KEY (idUser) REFERENCES users_data(idUser) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS citas (
    idCita INT AUTO_INCREMENT PRIMARY KEY,
    idUser INT NOT NULL,
    fecha_cita DATE NOT NULL,
    motivo_cita TEXT DEFAULT NULL,
    FOREIGN KEY (idUser) REFERENCES users_data(idUser) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS noticias (
    idNoticia INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL UNIQUE,
    imagen VARCHAR(255) NOT NULL,
    texto TEXT NOT NULL,
    fecha DATE NOT NULL,
    idUser INT NOT NULL,
    FOREIGN KEY (idUser) REFERENCES users_data(idUser) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users_data (nombre, apellidos, email, telefono, fecha_nacimiento, direccion, sexo) VALUES
('Admin', 'Angy', 'admin@recetasdeangy.es', '951234567', '1990-01-01', 'Caminito del Ing. Acosta 2, Málaga', 'femenino');

INSERT INTO noticias (titulo, imagen, texto, fecha, idUser) VALUES
('Nuevo menú de verano', 'menu-verano.jpg', 'Descubre recetas ligeras y frescas pensadas para los días más cálidos.', '2026-06-01', 1),
('Servicio de catering disponible', 'catering-disponible.jpg', 'Ahora atendemos eventos corporativos, bodas y celebraciones privadas.', '2026-05-20', 1),
('Receta de la semana', 'paella-gourmet.jpg', 'Prueba nuestra paella de mariscos con un toque gourmet.', '2026-05-10', 1);

INSERT INTO productos (nombre, descripcion, precio, imagen, alt_text) VALUES
('Cestas de Patacon amore mio', 'El patacón con pimientos y gambas es un plato emblemático de la gastronomía del Caribe colombiano que combina texturas crocantes y sabores frescos.', 10.00, 'Cestas%20de%20patacon%20con%20pimientos%20amore%20mio.jpeg', 'Cestas de patacon con pimientos'),
('Gambas con guacamole', 'Este plato destaca por su sabor fresco y suave a aguacate, siendo un acompañante versátil de totopos, tacos y carnes.', 10.00, 'Gambas%20con%20guacamole.jpeg', 'Gambas con guacamole'),
('Linguine con le vongole', 'Plato caracterizado por su sabor puro a mar, equilibrado con la intensidad del ajo y la acidez sutil del vino blanco seco.', 15.00, 'Linguine%20con%20le%20vongole.jpeg', 'Linguine con le vongole'),
('Pera en vino con chocolate blanco', 'Postre sofisticado y contrastado que combina la textura tierna de la fruta pochada con la cremosidad dulce del chocolate blanco.', 18.00, 'Pera%20en%20vino%20con%20chocolate%20blanco.jpeg', 'Pera en vino con chocolate blanco');

INSERT INTO galeria (nombre, descripcion, imagen) VALUES
('Cestas de Patacon amore mio', 'Patacón con pimientos y gambas.', 'Cestas%20de%20patacon%20con%20pimientos%20amore%20mio.jpeg'),
('Finicchi in salsa d´arancia', 'Finocchi a la naranja estilo gourmet.', 'Finicchi in salsa d´arancia.jpeg'),
('Gambas con guacamole', 'Gambas con guacamole fresco.', 'Gambas%20con%20guacamole.jpeg'),
('Linguine con le vongole', 'Pasta con almejas al estilo tradicional.', 'Linguine%20con%20le%20vongole.jpeg'),
('Pera en vino con chocolate blanco', 'Postre elegante con pera al vino y chocolate blanco.', 'Pera%20en%20vino%20con%20chocolate%20blanco.jpeg');
