-- Cartelera de películas — base de datos del sistema
-- Importar una sola vez desde phpMyAdmin. Si se vuelve a importar,
-- las tablas se recrean y los datos vuelven a los de ejemplo.

CREATE DATABASE IF NOT EXISTS cartelera
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE cartelera;

DROP TABLE IF EXISTS peliculas;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS directores;

CREATE TABLE directores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  nacionalidad VARCHAR(60) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE peliculas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(120) NOT NULL,
  anio SMALLINT NOT NULL,
  director_id INT NOT NULL,
  CONSTRAINT fk_pelicula_director
    FOREIGN KEY (director_id) REFERENCES directores(id)
) ENGINE=InnoDB;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(40) NOT NULL UNIQUE,
  clave VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO directores (id, nombre, nacionalidad) VALUES
  (1, 'Bong Joon-ho', 'Corea del Sur'),
  (2, 'Christopher Nolan', 'Reino Unido'),
  (3, 'Denis Villeneuve', 'Canadá'),
  (4, 'Francis Ford Coppola', 'Estados Unidos'),
  (5, 'George Miller', 'Australia'),
  (6, 'Hayao Miyazaki', 'Japón'),
  (7, 'Juan José Campanella', 'Argentina'),
  (8, 'Lee Unkrich', 'Estados Unidos'),
  (9, 'Quentin Tarantino', 'Estados Unidos'),
  (10, 'Robert Zemeckis', 'Estados Unidos');

INSERT INTO peliculas (titulo, anio, director_id) VALUES
  ('Coco', 2017, 8),
  ('Duna', 2021, 3),
  ('El secreto de sus ojos', 2009, 7),
  ('El padrino', 1972, 4),
  ('El viaje de Chihiro', 2001, 6),
  ('Interestelar', 2014, 2),
  ('Mad Max: furia en la ruta', 2015, 5),
  ('Parásitos', 2019, 1),
  ('Pulp Fiction', 1994, 9),
  ('Volver al futuro', 1985, 10);

-- Usuario de prueba del entorno local. La clave está en texto plano
-- a propósito: una de las modificaciones la pasa a password_hash.
INSERT INTO usuarios (usuario, clave) VALUES
  ('admin', 'admin123');
