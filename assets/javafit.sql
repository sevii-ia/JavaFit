DROP DATABASE IF EXISTS javafit;

CREATE DATABASE javafit;

USE javafit;

CREATE TABLE usuarios (
	id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	correo VARCHAR(255) NOT NULL UNIQUE,
	google_id VARCHAR(255) NULL UNIQUE,
	password_hash VARCHAR(255) NOT NULL,
	telefono VARCHAR(30) NOT NULL,
	nombre VARCHAR(50) NOT NULL,
	apellido VARCHAR(50) NOT NULL,
	genero ENUM('Masculino', 'Femenino', 'Otro') NOT NULL,
	fecha_nacimiento DATE NOT NULL,
	altura DECIMAL(5,2) NOT NULL CHECK (altura BETWEEN 50 AND 300),
	peso DECIMAL(5,2) NOT NULL CHECK (peso BETWEEN 30 AND 650),

	role ENUM('user', 'manager', 'admin') NOT NULL DEFAULT 'user',

	quiere_newsletter BOOLEAN NOT NULL DEFAULT FALSE,
	foto_path VARCHAR(255) NULL,
	bloqueado BOOLEAN NOT NULL DEFAULT FALSE,

	creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

	codigo INT NULL CHECK (codigo BETWEEN 100000 AND 999999),
	codigo_expiracion DATETIME NULL
);

CREATE TABLE planes (
	id_plan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	nombre VARCHAR(50) NOT NULL,
	precio DECIMAL(8,2) NOT NULL,
	stripe_price_id VARCHAR(100) NULL,
	max_rutinas INT NULL COMMENT 'NULL = unlimited, 0 = none',
	acceso_ejercicios ENUM('ninguno','basico','completo') NOT NULL DEFAULT 'ninguno',
	creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE suscripciones (
	id_suscripcion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	id_usuario INT UNSIGNED NOT NULL,
	id_plan INT UNSIGNED NOT NULL,
	estado ENUM('activo','cancelado') NOT NULL DEFAULT 'activo',
	fecha_inicio DATE NOT NULL,
	fecha_fin DATE NULL COMMENT 'NULL = no expiry set',
	stripe_subscription_id VARCHAR(100) NULL,
	creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT fk_sus_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
	CONSTRAINT fk_sus_plan FOREIGN KEY (id_plan) REFERENCES planes(id_plan) ON DELETE RESTRICT
);

CREATE TABLE objetivos (
	id_objetivo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	nombre VARCHAR(50) NOT NULL
);

CREATE TABLE dias (
	id_dia INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	nombre VARCHAR(10) NOT NULL
);

CREATE TABLE grupos_musculares (
	id_grupo_muscular INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	nombre VARCHAR(50) NOT NULL
);

CREATE TABLE tipos_cuerpo (
	id_tipo_cuerpo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	nombre VARCHAR(50) NOT NULL
);

CREATE TABLE rutinas (
	id_rutina INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	id_usuario INT UNSIGNED NOT NULL,
	id_tipo_cuerpo INT UNSIGNED NOT NULL,

	creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

	CONSTRAINT fk_usuarios FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE ON UPDATE CASCADE,
	CONSTRAINT fk_tipos_cuerpo FOREIGN KEY (id_tipo_cuerpo) REFERENCES tipos_cuerpo(id_tipo_cuerpo) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE rutina_objetivos (
	id_rutina INT UNSIGNED NOT NULL,
	id_objetivo INT UNSIGNED NOT NULL,
	PRIMARY KEY (id_rutina, id_objetivo),

	CONSTRAINT fk_rutina_obj FOREIGN KEY (id_rutina) REFERENCES rutinas(id_rutina) ON DELETE CASCADE ON UPDATE CASCADE,
	CONSTRAINT fk_objetivo FOREIGN KEY (id_objetivo) REFERENCES objetivos(id_objetivo) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE rutina_dias (
	id_rutina INT UNSIGNED NOT NULL,
	id_dia INT UNSIGNED NOT NULL,
	PRIMARY KEY (id_rutina, id_dia),

	CONSTRAINT fk_rutina_dias FOREIGN KEY (id_rutina) REFERENCES rutinas(id_rutina) ON DELETE CASCADE ON UPDATE CASCADE,
	CONSTRAINT fk_dia FOREIGN KEY (id_dia) REFERENCES dias(id_dia) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE rutina_grupos_musculares (
	id_rutina INT UNSIGNED NOT NULL,
	id_grupo_muscular INT UNSIGNED NOT NULL,
	PRIMARY KEY (id_rutina, id_grupo_muscular),

	CONSTRAINT fk_rutina_gm FOREIGN KEY (id_rutina) REFERENCES rutinas(id_rutina) ON DELETE CASCADE ON UPDATE CASCADE,
	CONSTRAINT fk_grupo_muscular FOREIGN KEY (id_grupo_muscular) REFERENCES grupos_musculares(id_grupo_muscular) ON DELETE RESTRICT ON UPDATE CASCADE
);

INSERT INTO objetivos (nombre) VALUES
('Perder peso'),
('Ganar musculo'),
('Definir tu cuerpo');

INSERT INTO dias (nombre) VALUES
('Lunes'),
('Martes'),
('Miercoles'),
('Jueves'),
('Viernes'),
('Sabado'),
('Domingo');

INSERT INTO grupos_musculares (nombre) VALUES
('Abdomen'),
('Bíceps'),
('Piernas'),
('Gemelos'),
('Hombros'),
('Tríceps'),
('Espalda'),
('Pectorales');

INSERT INTO tipos_cuerpo (nombre) VALUES
('Delgado'),
('Promedio'),
('Grande'),
('Pesado');

INSERT INTO planes (nombre, precio, stripe_price_id, max_rutinas, acceso_ejercicios) VALUES
('Basico', 5.00,  'price_1TLpzn6JhypfxZ9MAkEAs8on', 3,    'basico'),
('Pro',    12.00, 'price_1TLq1F6JhypfxZ9MKqKxoSS3', NULL, 'completo'),
('Elite',  20.00, 'price_1TLq1e6JhypfxZ9MM4ZbiEEs', NULL, 'completo');

INSERT INTO usuarios (
    correo, password_hash, telefono, nombre, apellido,
    genero, fecha_nacimiento, altura, peso,
    role, quiere_newsletter, foto_path, bloqueado,
    codigo, codigo_expiracion
) VALUES

('vsevolod0823@gmail.com',
 '$2y$10$Xg3FNHklq2RapR04DQBC6.XwzHH9BAjIGuNexfO1WBUcTqNgmY.pe',
 '692848737', 'Vsevolod', 'Zyabkin',
 'Masculino', '2007-07-23', 180.00, 78.00,
 'admin', FALSE, 'assets/uploads/vsevolod0823_gmail_com.jpg', FALSE,
 NULL, NULL),

('hector.ivorra2006@gmail.com',
 '$2y$10$DyTyC3VNMRfgLdm/JgAITuBelSc8ZVhzGtnItP.CTpoAuWlNOjL46',
 '601484443', 'Hector', 'Giner',
 'Masculino', '2006-07-01', 180.00, 80.00,
 'admin', FALSE, NULL, FALSE,
 NULL, NULL),

('fernandezisrael36@gmail.com',
 '$2y$10$/s7dYI9pZeTo/.2elq72CuxVY07v1qTTaafzJP/3wIW78WfThjX3O',
 '682369336', 'Israel', 'Fernandez',
 'Masculino', '2006-07-14', 178.00, 60.00,
 'admin', TRUE, NULL, FALSE,
 NULL, NULL),

('alexmanresa11@gmail.com',
 '$2y$10$k4LtvF1/fjI5v8M/tF8FpuV.qD1MS.o1B22OmuRHQm0Q5eW0bk216',
 '623122868', 'Alejandro', 'Manresa',
 'Masculino', '2006-07-14', 180.00, 80.00,
 'admin', TRUE, NULL, FALSE,
 NULL, NULL);
