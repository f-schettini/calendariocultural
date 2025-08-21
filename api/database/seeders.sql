-- Datos de prueba para Calendario Cultural
USE calendario_cultural;

-- Insertar países hispanoparlantes
INSERT INTO paises (nombre, codigo_iso) VALUES
('Argentina', 'AR'),
('Bolivia', 'BO'),
('Chile', 'CL'),
('Colombia', 'CO'),
('Costa Rica', 'CR'),
('Cuba', 'CU'),
('Ecuador', 'EC'),
('El Salvador', 'SV'),
('España', 'ES'),
('Guatemala', 'GT'),
('Honduras', 'HN'),
('México', 'MX'),
('Nicaragua', 'NI'),
('Panamá', 'PA'),
('Paraguay', 'PY'),
('Perú', 'PE'),
('República Dominicana', 'DO'),
('Uruguay', 'UY'),
('Venezuela', 'VE');

-- Insertar provincias/departamentos/estados
INSERT INTO provincias (nombre, pais_id) VALUES
-- Argentina
('Buenos Aires', 1),
('Córdoba', 1),
('Santa Fe', 1),
('Mendoza', 1),
('Tucumán', 1),
-- Bolivia
('La Paz', 2),
('Santa Cruz', 2),
('Cochabamba', 2),
-- Chile
('Santiago', 3),
('Valparaíso', 3),
('Biobío', 3),
-- Colombia
('Bogotá D.C.', 4),
('Antioquia', 4),
('Valle del Cauca', 4),
('Atlántico', 4),
-- Costa Rica
('San José', 5),
('Alajuela', 5),
('Cartago', 5),
-- Cuba
('La Habana', 6),
('Santiago de Cuba', 6),
('Villa Clara', 6),
-- Ecuador
('Pichincha', 7),
('Guayas', 7),
('Azuay', 7),
('Manabí', 7),
-- El Salvador
('San Salvador', 8),
('Santa Ana', 8),
('San Miguel', 8),
-- España
('Madrid', 9),
('Barcelona', 9),
('Valencia', 9),
('Sevilla', 9),
-- Guatemala
('Guatemala', 10),
('Quetzaltenango', 10),
('Escuintla', 10),
-- Honduras
('Francisco Morazán', 11),
('Cortés', 11),
('Atlántida', 11),
-- México
('Ciudad de México', 12),
('Jalisco', 12),
('Nuevo León', 12),
('Puebla', 12),
-- Nicaragua
('Managua', 13),
('León', 13),
('Granada', 13),
-- Panamá
('Panamá', 14),
('Chiriquí', 14),
('Coclé', 14),
-- Paraguay
('Central', 15),
('Alto Paraná', 15),
('Itapúa', 15),
-- Perú
('Lima', 16),
('Arequipa', 16),
('La Libertad', 16),
('Cusco', 16),
-- República Dominicana
('Distrito Nacional', 17),
('Santiago', 17),
('La Vega', 17),
-- Uruguay
('Montevideo', 18),
('Canelones', 18),
('Maldonado', 18),
-- Venezuela
('Distrito Capital', 19),
('Miranda', 19),
('Zulia', 19),
('Carabobo', 19);

-- Insertar ciudades principales
INSERT INTO ciudades (nombre, provincia_id, pais_id) VALUES
-- Argentina
('Buenos Aires', 1, 1),
('La Plata', 1, 1),
('Mar del Plata', 1, 1),
('Córdoba', 2, 1),
('Rosario', 3, 1),
('Santa Fe', 3, 1),
('Mendoza', 4, 1),
('San Miguel de Tucumán', 5, 1),
-- Bolivia
('La Paz', 6, 2),
('El Alto', 6, 2),
('Santa Cruz de la Sierra', 7, 2),
('Cochabamba', 8, 2),
-- Chile
('Santiago', 9, 3),
('Valparaíso', 10, 3),
('Viña del Mar', 10, 3),
('Concepción', 11, 3),
-- Colombia
('Bogotá', 12, 4),
('Medellín', 13, 4),
('Cali', 14, 4),
('Barranquilla', 15, 4),
-- Costa Rica
('San José', 16, 5),
('Alajuela', 17, 5),
('Cartago', 18, 5),
-- Cuba
('La Habana', 19, 6),
('Santiago de Cuba', 20, 6),
('Santa Clara', 21, 6),
-- Ecuador
('Quito', 22, 7),
('Guayaquil', 23, 7),
('Cuenca', 24, 7),
('Manta', 25, 7),
-- El Salvador
('San Salvador', 26, 8),
('Santa Ana', 27, 8),
('San Miguel', 28, 8),
-- España
('Madrid', 29, 9),
('Barcelona', 30, 9),
('Valencia', 31, 9),
('Sevilla', 32, 9),
-- Guatemala
('Ciudad de Guatemala', 33, 10),
('Quetzaltenango', 34, 10),
('Escuintla', 35, 10),
-- Honduras
('Tegucigalpa', 36, 11),
('San Pedro Sula', 37, 11),
('La Ceiba', 38, 11),
-- México
('Ciudad de México', 39, 12),
('Guadalajara', 40, 12),
('Monterrey', 41, 12),
('Puebla', 42, 12),
-- Nicaragua
('Managua', 43, 13),
('León', 44, 13),
('Granada', 45, 13),
-- Panamá
('Ciudad de Panamá', 46, 14),
('David', 47, 14),
('Penonomé', 48, 14),
-- Paraguay
('Asunción', 49, 15),
('Ciudad del Este', 50, 15),
('Encarnación', 51, 15),
-- Perú
('Lima', 52, 16),
('Arequipa', 53, 16),
('Trujillo', 54, 16),
('Cusco', 55, 16),
-- República Dominicana
('Santo Domingo', 56, 17),
('Santiago de los Caballeros', 57, 17),
('La Vega', 58, 17),
-- Uruguay
('Montevideo', 59, 18),
('Canelones', 60, 18),
('Maldonado', 61, 18),
-- Venezuela
('Caracas', 62, 19),
('Los Teques', 63, 19),
('Maracaibo', 64, 19),
('Valencia', 65, 19);

-- Insertar roles de usuarios
INSERT INTO usuarios_roles (nombre, descripcion, permisos) VALUES
('Super Admin', 'Administrador con todos los permisos', '{"create": true, "read": true, "update": true, "delete": true, "manage_users": true, "manage_system": true}'),
('Admin', 'Administrador general', '{"create": true, "read": true, "update": true, "delete": true, "manage_users": false}'),
('Editor', 'Editor de contenido', '{"create": true, "read": true, "update": true, "delete": false, "manage_users": false}'),
('Viewer', 'Solo lectura', '{"create": false, "read": true, "update": false, "delete": false, "manage_users": false}');

-- Insertar usuarios
INSERT INTO usuarios (usuario, email, clave, usuarios_roles_id) VALUES
('admin', 'admin@calendariocultural.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('editor', 'editor@calendariocultural.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3);

-- Insertar tipos de centros culturales
INSERT INTO tipos_centros (nombre, descripcion) VALUES
('Museo', 'Espacios dedicados a la exhibición de arte y cultura'),
('Teatro', 'Espacios para representaciones teatrales'),
('Centro Cultural', 'Espacios multidisciplinarios'),
('Galería de Arte', 'Espacios para exposiciones artísticas'),
('Biblioteca', 'Espacios de lectura y actividades literarias'),
('Café Cultural', 'Espacios gastronómicos con actividades culturales');

-- Insertar categorías de eventos
INSERT INTO categorias_eventos (nombre, descripcion, color, icono) VALUES
('Arte', 'Eventos relacionados con artes visuales', '#FF6B6B', 'palette'),
('Música', 'Conciertos y eventos musicales', '#4ECDC4', 'music_note'),
('Teatro', 'Obras teatrales y dramáticas', '#45B7D1', 'theater_comedy'),
('Danza', 'Espectáculos de danza y baile', '#96CEB4', 'directions_run'),
('Literatura', 'Eventos literarios y de lectura', '#FFEAA7', 'book'),
('Cine', 'Proyecciones y festivales de cine', '#DDA0DD', 'movie'),
('Conferencias', 'Charlas y conferencias culturales', '#98D8C8', 'record_voice_over'),
('Talleres', 'Actividades educativas y talleres', '#F7DC6F', 'build');

-- Insertar subcategorías
INSERT INTO categorias_eventos (nombre, descripcion, categoria_padre_id, color) VALUES
('Pintura', 'Exposiciones de pintura', 1, '#FF8E8E'),
('Escultura', 'Exposiciones de escultura', 1, '#FF9999'),
('Rock', 'Conciertos de rock', 2, '#5EDDD4'),
('Jazz', 'Conciertos de jazz', 2, '#6EEEE4'),
('Drama', 'Obras dramáticas', 3, '#55C7E1'),
('Comedia', 'Obras de comedia', 3, '#65D7F1');

-- Insertar organizadores
INSERT INTO organizadores (nombre, descripcion, contacto, telefono, email, ciudad_id, provincia_id, pais_id) VALUES
('Fundación Arte Vivo', 'Organización dedicada a promover el arte contemporáneo', 'María González', '+54-11-1234-5678', 'info@artevivo.org', 1, 1, 1),
('Teatro Nacional', 'Compañía teatral nacional', 'Carlos Rodríguez', '+56-2-8765-4321', 'contacto@teatronacional.cl', 4, 3, 2),
('Colectivo Musical', 'Grupo promotor de música independiente', 'Ana Martínez', '+57-1-9876-5432', 'hola@colectivomusical.co', 6, 5, 3);

-- Insertar centros culturales
INSERT INTO centros_culturales (nombre, descripcion, direccion, telefono, email, latitud, longitud, tipo_centro_id, ciudad_id, provincia_id, pais_id) VALUES
('Centro Cultural Recoleta', 'Espacio cultural multidisciplinario en Buenos Aires', 'Junín 1930, Recoleta', '+54-11-4803-1040', 'info@centroculturalrecoleta.org', -34.5875, -58.3974, 3, 1, 1, 1),
('Museo Nacional de Bellas Artes', 'Principal museo de arte del país', 'Av. del Libertador 1473', '+54-11-5288-9900', 'info@mnba.gob.ar', -34.5836, -58.3928, 1, 1, 1, 1),
('Teatro Colón', 'Teatro de ópera y ballet', 'Cerrito 628', '+54-11-4378-7100', 'info@teatrocolon.org.ar', -34.6010, -58.3835, 2, 1, 1, 1);

-- Insertar categorías de noticias
INSERT INTO categorias_noticias (nombre, descripcion, color) VALUES
('Eventos', 'Noticias sobre próximos eventos', '#3498DB'),
('Arte', 'Noticias del mundo del arte', '#E74C3C'),
('Cultura', 'Noticias culturales generales', '#2ECC71'),
('Entrevistas', 'Entrevistas a artistas y personalidades', '#F39C12');

-- Insertar tags
INSERT INTO tags (nombre) VALUES
('arte contemporáneo'),
('música clásica'),
('teatro independiente'),
('exposición'),
('concierto'),
('festival'),
('taller'),
('conferencia');

-- Insertar eventos de ejemplo
INSERT INTO eventos (titulo, resumen, descripcion, fecha_inicio, fecha_fin, precio, destacado, organizador_id, centro_cultural_id, categoria_id, ciudad_id, pais_id) VALUES
('Exposición: Arte Contemporáneo Argentino', 'Muestra de los mejores artistas contemporáneos del país', 'Una exposición que reúne obras de más de 50 artistas argentinos contemporáneos, mostrando la diversidad y riqueza del arte actual.', '2024-02-15 10:00:00', '2024-03-15 18:00:00', 0.00, TRUE, 1, 2, 1, 1, 1),
('Concierto de Jazz en Vivo', 'Noche de jazz con músicos locales', 'Una velada especial con los mejores exponentes del jazz nacional e internacional.', '2024-02-20 21:00:00', '2024-02-20 23:30:00', 25.00, TRUE, 3, 1, 4, 1, 1),
('Obra: Hamlet', 'La clásica obra de Shakespeare', 'Una nueva interpretación de la obra maestra de William Shakespeare, dirigida por reconocidos directores nacionales.', '2024-02-25 20:00:00', '2024-02-25 22:00:00', 35.00, FALSE, 2, 3, 3, 1, 1);

-- Insertar noticias de ejemplo
INSERT INTO noticias (titulo, resumen, contenido, categoria_id, ciudad_id, pais_id, estado, destacado, autor_id, fecha_publicacion) VALUES
('Nuevo Centro Cultural Abre sus Puertas', 'Un espacio dedicado al arte contemporáneo', 'El nuevo centro cultural ubicado en el corazón de la ciudad promete ser un referente para las artes visuales y escénicas...', 3, 1, 1, 1, TRUE, 1, '2024-01-15 10:00:00'),
('Festival de Música Independiente 2024', 'Tres días de música alternativa', 'El festival más esperado del año reunirá a más de 100 artistas de toda Latinoamérica...', 1, 1, 1, 1, FALSE, 2, '2024-01-20 14:30:00');

-- Insertar relaciones noticias-tags
INSERT INTO noticias_tags (noticia_id, tag_id) VALUES
(1, 1), (1, 7),
(2, 2), (2, 5), (2, 6);

-- Insertar imágenes de ejemplo
INSERT INTO imagenes (nombre_archivo, ruta_archivo, tipo_entidad, entidad_id, es_principal, alt_text) VALUES
('evento_1_principal.jpg', '/uploads/eventos/evento_1_principal.jpg', 'evento', 1, TRUE, 'Exposición Arte Contemporáneo'),
('evento_2_principal.jpg', '/uploads/eventos/evento_2_principal.jpg', 'evento', 2, TRUE, 'Concierto de Jazz'),
('noticia_1_destacada.jpg', '/uploads/noticias/noticia_1_destacada.jpg', 'noticia', 1, TRUE, 'Nuevo Centro Cultural');