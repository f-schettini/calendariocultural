-- Calendario Cultural - Database Schema
-- Creado para PHP 8+ y MySQL 8.0

SET FOREIGN_KEY_CHECKS = 0;
DROP DATABASE IF EXISTS `calendariocultural`;
CREATE DATABASE `calendariocultural` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `calendariocultural`;

-- Tabla de roles de usuarios
CREATE TABLE usuarios_roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    permisos JSON NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    estado TINYINT DEFAULT 1,
    usuarios_roles_id INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuarios_roles_id) REFERENCES usuarios_roles(id)
);

-- Tabla de países
CREATE TABLE paises (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    codigo_iso CHAR(2) UNIQUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de provincias/estados
CREATE TABLE provincias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    pais_id INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (pais_id) REFERENCES paises(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de ciudades
CREATE TABLE ciudades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    provincia_id INT NOT NULL,
    pais_id INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (provincia_id) REFERENCES provincias(id) ON DELETE CASCADE,
    FOREIGN KEY (pais_id) REFERENCES paises(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de organizadores
CREATE TABLE organizadores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    contacto VARCHAR(100),
    telefono VARCHAR(20),
    email VARCHAR(100),
    sitio_web VARCHAR(200),
    imagen VARCHAR(255),
    ciudad_id INT,
    provincia_id INT,
    pais_id INT,
    estado TINYINT DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (ciudad_id) REFERENCES ciudades(id),
    FOREIGN KEY (provincia_id) REFERENCES provincias(id),
    FOREIGN KEY (pais_id) REFERENCES paises(id),
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de tipos de centros culturales
CREATE TABLE tipos_centros (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de centros culturales
CREATE TABLE centros_culturales (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(150) NOT NULL,
    resumen TEXT,
    descripcion TEXT,
    direccion TEXT,
    telefono VARCHAR(20),
    email VARCHAR(100),
    sitio_web VARCHAR(200),
    latitud DECIMAL(10, 8),
    longitud DECIMAL(11, 8),
    logo VARCHAR(255),
    tipo_centro_id INT,
    ciudad_id INT,
    provincia_id INT,
    pais_id INT,
    estado TINYINT DEFAULT 1,
    destacado BOOLEAN DEFAULT FALSE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (tipo_centro_id) REFERENCES tipos_centros(id),
    FOREIGN KEY (ciudad_id) REFERENCES ciudades(id),
    FOREIGN KEY (provincia_id) REFERENCES provincias(id),
    FOREIGN KEY (pais_id) REFERENCES paises(id),
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de categorías de eventos (jerárquica)
CREATE TABLE categorias_eventos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    categoria_padre_id INT NULL,
    color VARCHAR(7) DEFAULT '#000000',
    icono VARCHAR(50),
    estado TINYINT DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (categoria_padre_id) REFERENCES categorias_eventos(id) ON DELETE SET NULL,
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de eventos
CREATE TABLE eventos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(200) NOT NULL,
    resumen TEXT,
    descripcion TEXT,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME,
    es_recurrente BOOLEAN DEFAULT FALSE,
    precio DECIMAL(10, 2) DEFAULT 0.00,
    capacidad_maxima INT,
    estado TINYINT DEFAULT 1,
    destacado BOOLEAN DEFAULT FALSE,
    organizador_id INT,
    centro_cultural_id INT,
    categoria_id INT NOT NULL,
    ciudad_id INT NOT NULL,
    pais_id INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (organizador_id) REFERENCES organizadores(id),
    FOREIGN KEY (centro_cultural_id) REFERENCES centros_culturales(id),
    FOREIGN KEY (categoria_id) REFERENCES categorias_eventos(id),
    FOREIGN KEY (ciudad_id) REFERENCES ciudades(id),
    FOREIGN KEY (pais_id) REFERENCES paises(id),
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de recurrencia de eventos
CREATE TABLE eventos_recurrencia (
    id INT PRIMARY KEY AUTO_INCREMENT,
    evento_id INT NOT NULL,
    tipo_recurrencia ENUM('diaria', 'semanal', 'mensual', 'anual') NOT NULL,
    dias_semana JSON,
    dia_mes INT,
    fecha_fin_recurrencia DATE,
    horario_especifico JSON,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de imágenes
CREATE TABLE imagenes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre_archivo VARCHAR(255) NOT NULL,
    ruta_archivo VARCHAR(500) NOT NULL,
    tipo_entidad ENUM('evento', 'organizador', 'centro_cultural', 'noticia') NOT NULL,
    entidad_id INT NOT NULL,
    orden INT DEFAULT 0,
    es_principal BOOLEAN DEFAULT FALSE,
    alt_text VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de categorías de noticias
CREATE TABLE categorias_noticias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    color VARCHAR(7) DEFAULT '#000000',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de tags
CREATE TABLE tags (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de noticias
CREATE TABLE noticias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(200) NOT NULL,
    resumen TEXT,
    contenido TEXT NOT NULL,
    imagen_destacada VARCHAR(255),
    categoria_id INT,
    ciudad_id INT,
    pais_id INT,
    estado TINYINT DEFAULT 1,
    destacado BOOLEAN DEFAULT FALSE,
    autor_id INT,
    fecha_publicacion DATETIME,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_modifica INT,
    FOREIGN KEY (categoria_id) REFERENCES categorias_noticias(id),
    FOREIGN KEY (ciudad_id) REFERENCES ciudades(id),
    FOREIGN KEY (pais_id) REFERENCES paises(id),
    FOREIGN KEY (autor_id) REFERENCES usuarios(id),
    FOREIGN KEY (usuario_modifica) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de relación noticias-tags
CREATE TABLE noticias_tags (
    noticia_id INT,
    tag_id INT,
    PRIMARY KEY (noticia_id, tag_id),
    FOREIGN KEY (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
);

-- Índices para optimización
CREATE INDEX idx_eventos_fecha ON eventos(fecha_inicio, fecha_fin);
CREATE INDEX idx_eventos_ciudad ON eventos(ciudad_id);
CREATE INDEX idx_eventos_categoria ON eventos(categoria_id);
CREATE INDEX idx_eventos_destacado ON eventos(destacado);
CREATE INDEX idx_noticias_fecha ON noticias(fecha_publicacion);
CREATE INDEX idx_noticias_ciudad ON noticias(ciudad_id);
CREATE INDEX idx_imagenes_entidad ON imagenes(tipo_entidad, entidad_id);

SET FOREIGN_KEY_CHECKS = 1;