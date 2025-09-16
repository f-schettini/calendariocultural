-- Agregar columna provincia_id a la tabla eventos
ALTER TABLE eventos ADD COLUMN provincia_id INT(11) NULL AFTER pais_id;

-- Agregar índice para mejor rendimiento
ALTER TABLE eventos ADD INDEX idx_eventos_provincia_id (provincia_id);

-- Eliminar columna organizador_id de eventos
ALTER TABLE eventos DROP COLUMN organizador_id;

-- Eliminar tabla organizadores
DROP TABLE IF EXISTS organizadores;