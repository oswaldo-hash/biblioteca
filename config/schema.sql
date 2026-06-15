CREATE DATABASE IF NOT EXISTS biblioteca_upem CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca_upem;

-- 1. roles
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

-- 2. usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol_id INT NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id)
);

-- 3. miembros
CREATE TABLE IF NOT EXISTS miembros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    matricula VARCHAR(50) NOT NULL UNIQUE,
    carrera VARCHAR(100),
    email VARCHAR(100),
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. categorias
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- 5. libros
CREATE TABLE IF NOT EXISTS libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    isbn VARCHAR(50) UNIQUE,
    anio_publicacion INT,
    categoria_id INT,
    copias_totales INT DEFAULT 1,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- 6. autores
CREATE TABLE IF NOT EXISTS autores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- 7. libro_autores (Relación Muchos a Muchos)
CREATE TABLE IF NOT EXISTS libro_autores (
    libro_id INT NOT NULL,
    autor_id INT NOT NULL,
    PRIMARY KEY (libro_id, autor_id),
    FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE,
    FOREIGN KEY (autor_id) REFERENCES autores(id) ON DELETE CASCADE
);

-- 8. prestamos
CREATE TABLE IF NOT EXISTS prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libro_id INT NOT NULL,
    miembro_id INT NOT NULL,
    usuario_id INT NOT NULL,
    fecha_prestamo DATE NOT NULL,
    fecha_devolucion_esperada DATE NOT NULL,
    fecha_devuelto DATE DEFAULT NULL,
    estado ENUM('activo', 'devuelto', 'atrasado') DEFAULT 'activo',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (libro_id) REFERENCES libros(id),
    FOREIGN KEY (miembro_id) REFERENCES miembros(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Datos iniciales (Solo insertar si no existen, para evitar errores en ejecuciones repetidas)
INSERT IGNORE INTO roles (id, nombre) VALUES (1, 'Admin'), (2, 'Bibliotecario');

-- Contraseña por defecto para admin: admin123
-- Generado con password_hash('admin123', PASSWORD_DEFAULT)
INSERT IGNORE INTO usuarios (username, password_hash, rol_id) VALUES 
('admin', '$2y$10$3bShk0dXUU0ZESz9N8WM0eJqYmR8GYH4c9tq.JHX1QVLtDyJyT6hW', 1);

-- Datos iniciales de catálogo y miembros (excluyendo usuarios)
INSERT IGNORE INTO categorias (id, nombre) VALUES 
(1, 'Ingeniería'),
(2, 'Ciencias Computacionales'),
(3, 'Literatura'),
(4, 'Matemáticas y Física');

INSERT IGNORE INTO autores (id, nombre) VALUES 
(1, 'Gabriel García Márquez'),
(2, 'Robert C. Martin'),
(3, 'J.K. Rowling'),
(4, 'Isaac Newton');

INSERT IGNORE INTO libros (id, titulo, isbn, anio_publicacion, categoria_id, copias_totales) VALUES 
(1, 'Cien años de soledad', '9780307474728', 1967, 3, 5),
(2, 'Clean Code', '9780132350884', 2008, 2, 3),
(3, 'Harry Potter y la piedra filosofal', '9788478884452', 1997, 3, 8);

INSERT IGNORE INTO libro_autores (libro_id, autor_id) VALUES 
(1, 1),
(2, 2),
(3, 3);

INSERT IGNORE INTO miembros (id, nombre_completo, matricula, carrera, email) VALUES 
(1, 'Juan Pérez Gómez', '20230000001', 'Ingeniería de Sistemas', 'juan.perez@upem.edu.mx'),
(2, 'María Rodríguez L.', '20230000002', 'Licenciatura en Administración', 'maria.rod@upem.edu.mx'),
(3, 'Carlos Sánchez M.', '20240000045', 'Ingeniería Industrial', 'carlos.sanchez@upem.edu.mx');
