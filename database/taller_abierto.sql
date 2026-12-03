CREATE DATABASE IF NOT EXISTS taller_abierto_DB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE taller_abierto_DB;
CREATE USER IF NOT EXISTS 'taller_app'@'localhost' IDENTIFIED BY 'taller_local';
GRANT SELECT, INSERT, UPDATE, DELETE ON taller_abierto_DB.* TO 'taller_app'@'localhost';
CREATE TABLE IF NOT EXISTS usuarios (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, nick VARCHAR(60) NOT NULL UNIQUE,
 email VARCHAR(190) NOT NULL UNIQUE, clave VARCHAR(255) NOT NULL,
 rol ENUM('ROLE_USER','ROLE_ADMIN') NOT NULL DEFAULT 'ROLE_USER',
 avatar VARCHAR(80)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS categorias (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(80) NOT NULL UNIQUE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO categorias(nombre) VALUES ('Artesanía'),('Tecnología'),('Cocina'),('Otros');
CREATE TABLE IF NOT EXISTS talleres (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, autor_id INT UNSIGNED NOT NULL,
 titulo VARCHAR(160) NOT NULL, descripcion TEXT NOT NULL, categoria_id INT UNSIGNED NOT NULL,
 fecha DATE NOT NULL, imagen VARCHAR(255), miniatura VARCHAR(255), FOREIGN KEY(categoria_id) REFERENCES categorias(id), FOREIGN KEY (autor_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS inscripciones (
 usuario_id INT UNSIGNED NOT NULL, taller_id INT UNSIGNED NOT NULL, creada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(usuario_id,taller_id), FOREIGN KEY(usuario_id) REFERENCES usuarios(id), FOREIGN KEY(taller_id) REFERENCES talleres(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO usuarios (nick,email,clave,rol) VALUES ('admin','admin@taller.test','$2y$10$K0kP01XK2AaRp2r9GI1Y3eOzv/ahruLgZ7IG0wexZdRyqsgcT0Gv.','ROLE_ADMIN');
INSERT IGNORE INTO usuarios (nick,email,clave,rol) VALUES ('luna','luna@taller.test','$2y$10$kamYk5sg3oQOB7dTNTaHjO8enu3QKn9EvHeUFpgPGt2RgxGO.g5rG','ROLE_USER');
INSERT INTO talleres (autor_id,titulo,descripcion,categoria_id,fecha)
SELECT id,'Iniciación a la cerámica','Modelaremos una taza a mano y practicaremos distintas texturas.',(SELECT id FROM categorias WHERE nombre='Artesanía'),CURRENT_DATE + INTERVAL 7 DAY FROM usuarios WHERE nick='luna' AND NOT EXISTS (SELECT 1 FROM talleres WHERE autor_id=usuarios.id AND titulo='Iniciación a la cerámica');
