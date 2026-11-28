CREATE DATABASE IF NOT EXISTS app_comentarios
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE app_comentarios;

CREATE TABLE Comentario (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  autor         VARCHAR(100) NOT NULL,   -- largo provisional, ver "Supuestos pendientes"
  contenido     TEXT         NOT NULL,
  fechaCreacion DATETIME     NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE Respuesta (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  comentarioPadre INT          NOT NULL,
  autor           VARCHAR(100) NOT NULL,   -- largo provisional, ver "Supuestos pendientes"
  contenido       TEXT         NOT NULL,
  fechaCreacion   DATETIME     NOT NULL,
  CONSTRAINT fk_respuesta_comentario
    FOREIGN KEY (comentarioPadre) REFERENCES Comentario(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
