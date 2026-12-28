DROP DATABASE IF EXISTS tp2_gimnasio;
CREATE DATABASE tp2_gimnasio CHARACTER SET utf8mb4;
USE tp2_gimnasio;
SET NAMES utf8mb4;

CREATE TABLE entrenadores (
    entrenador_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    especialidad VARCHAR(50) NOT NULL,
    matricula VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE socios (
    socio_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    numeroSocio INT NOT NULL,
    plan VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE clases_grupales (
    clase_grupal_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    dia VARCHAR(10) NOT NULL,
    cupoMaximo INT NOT NULL,
    inscriptos INT NOT NULL DEFAULT 0,
    entrenador_id INT NOT NULL,
    FOREIGN KEY (entrenador_id) REFERENCES entrenadores(entrenador_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 1. Carga de entrenadores (sin escribir entrenador_id: se genera automáticamente del 1 al 8)
INSERT INTO entrenadores (nombre, apellido, email, especialidad, matricula) VALUES
('Facundo', 'Salinas', 'facundo.salinas@gymparana.com', 'Musculación y Funcional', 'MAT-1042'),
('Valentina', 'Roldán', 'valentina.roldan@gymparana.com', 'Spinning y Cardio', 'MAT-2089'),
('Matías', 'Cabrera', 'matias.cabrera@gymparana.com', 'CrossFit', 'MAT-3150'),
('Julieta', 'Benítez', 'julieta.benitez@gymparana.com', 'Yoga y Stretching', 'MAT-4112'),
('Gonzalo', 'Quiroga', 'gonzalo.quiroga@gymparana.com', 'Boxeo Recreativo', 'MAT-5024'),
('Rocío', 'Maidana', 'rocio.maidana@gymparana.com', 'Pilates Mat', 'MAT-6108'),
('Agustín', 'Ferreyra', 'agustin.ferreyra@gymparana.com', 'Spinning y Cardio', 'MAT-7045'),
('Micaela', 'Sosa', 'micaela.sosa@gymparana.com', 'CrossFit', 'MAT-8190');

-- 2. Carga de socios (sin escribir socio_id: se genera automáticamente del 1 al 8)
INSERT INTO socios (nombre, apellido, email, numeroSocio, plan) VALUES
('Florencia', 'Villalba', 'flor.villalba@mail.com', 1001, 'mensual'),
('Nicolás', 'Báez', 'nico.baez@mail.com', 1002, 'trimestral'),
('Lucía', 'Godoy', 'lucia.godoy@mail.com', 1003, 'anual'),
('Tomás', 'Alarcón', 'tomas.alarcon@mail.com', 1004, 'mensual'),
('Milagros', 'Ojeda', 'mili.ojeda@mail.com', 1005, 'anual'),
('Santiago', 'Lencina', 'santi.lencina@mail.com', 1006, 'trimestral'),
('Antonella', 'Paredes', 'anto.paredes@mail.com', 1007, 'mensual'),
('Ezequiel', 'Cardozo', 'eze.cardozo@mail.com', 1008, 'anual');

-- 3. Carga de clases grupales (entrenador_id referencia a filas existentes en entrenadores)
INSERT INTO clases_grupales (nombre, dia, cupoMaximo, inscriptos, entrenador_id) VALUES
('CrossFit Intenso', 'lunes', 20, 20, 3),
('Spinning Costanera', 'miercoles', 15, 12, 2),
('Funcional Full Body', 'viernes', 25, 18, 1),
('HIIT Sabatino', 'sabado', 12, 12, 1),
('Yoga y Movilidad', 'martes', 18, 10, 4),
('Boxeo Técnico', 'jueves', 16, 11, 5),
('Pilates Postural', 'miercoles', 14, 9, 6),
('Cardio Cycle', 'viernes', 20, 15, 7);

-- 4. Comprobación de carga
SELECT * FROM entrenadores;
SELECT * FROM socios;
SELECT * FROM clases_grupales;
