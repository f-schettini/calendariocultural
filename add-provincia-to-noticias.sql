-- Agregar columna provincia_id a la tabla noticias
ALTER TABLE noticias ADD COLUMN provincia_id INT(11) NULL AFTER pais_id;

-- Agregar índice para mejor rendimiento
ALTER TABLE noticias ADD INDEX idx_provincia_id (provincia_id);

-- Agregar foreign key constraint (opcional)
-- ALTER TABLE noticias ADD CONSTRAINT fk_noticias_provincia FOREIGN KEY (provincia_id) REFERENCES provincias(id) ON DELETE SET NULL;