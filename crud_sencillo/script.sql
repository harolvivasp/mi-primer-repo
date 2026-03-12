-- =========================================================
-- BD de ejemplo para Bloque 3 (PHP + MySQL con PDO)
-- Dominio: conservas_murcia
-- =========================================================

-- 1) Crear base de datos
-- 1) Crear la base de datos con soporte para caracteres españoles
CREATE DATABASE IF NOT EXISTS gestion_huertatech
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_spanish_ci;

USE gestion_huertatech;

-- 2) Limpiar si ya existía para evitar conflictos
DROP TABLE IF EXISTS clientes;

-- 3) Crear tabla de clientes
-- He incluido 'tipo_cliente' para diferenciar entre Clínicas y Comercios
CREATE TABLE clientes (
  id_cliente INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre_empresa VARCHAR(150) NOT NULL,
  contacto_persona VARCHAR(100) NOT NULL,
  telefono CHAR(9) NOT NULL,
  email VARCHAR(100) NOT NULL,
  direccion VARCHAR(255) NOT NULL,
  poblacion VARCHAR(100) DEFAULT 'Murcia',
  tipo_cliente ENUM('Clínica', 'Comercio', 'Particular') NOT NULL,
  fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_cliente),
  UNIQUE KEY (email) -- Evita correos duplicados
) ENGINE=InnoDB;

-- 4) Datos de ejemplo con sabor local
INSERT INTO clientes (nombre_empresa, contacto_persona, telefono, email, direccion, tipo_cliente) VALUES
('Clínica Dental Segura', 'Dr. Ginés', '968202020', 'info@clinicasegura.es', 'Gran Vía Escultor Salzillo, 12', 'Clínica'),
('Modas Paqui', 'Francisca López', '968304050', 'ventas@modaspaqui.com', 'Calle Mayor, 5, Alcantarilla', 'Comercio'),
('Fisioterapia Espinardo', 'Pablo Marín', '600111222', 'pablo@fisioespinardo.es', 'Calle Calvario, 22, Espinardo', 'Clínica'),
('Supermercado El Arbolico', 'Pedro Huertas', '968556677', 'gerencia@elarbolico.com', 'Av. Juan Carlos I, s/n', 'Comercio');

-- 5) Verificación
SELECT * FROM clientes ORDER BY nombre_empresa ASC;
