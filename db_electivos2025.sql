CREATE TABLE inscripciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apellidos VARCHAR(255) NOT NULL,
    nombres VARCHAR(255) NOT NULL,
    curso VARCHAR(50) NOT NULL,
    electivo_prioridad_1 VARCHAR(255) NOT NULL,
    electivo_prioridad_2 VARCHAR(255) NOT NULL,
    fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);