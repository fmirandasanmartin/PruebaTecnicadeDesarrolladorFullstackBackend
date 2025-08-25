-- Crear base de datos
CREATE DATABASE IF NOT EXISTS tasks_db;
USE tasks_db;

-- Crear tabla tasks según especificaciones del PDF
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  completed BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo para testing
INSERT INTO tasks (title, completed) VALUES
('Completar la prueba técnica', FALSE),
('Revisar documentación de CodeIgniter', TRUE),
('Implementar frontend con AJAX', FALSE),
('Escribir pruebas unitarias', FALSE),
('Configurar Docker', FALSE);