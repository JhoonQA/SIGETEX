-- =====================================================================
-- SIGETEX · 01 · Roles y usuarios
-- =====================================================================
USE sigetex;

CREATE TABLE IF NOT EXISTS roles (
    id_rol      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(30)  NOT NULL,
    descripcion VARCHAR(150) NULL,
    estado      ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    PRIMARY KEY (id_rol),
    UNIQUE KEY uq_roles_nombre (nombre)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_rol           INT UNSIGNED NOT NULL,
    correo           VARCHAR(254) NOT NULL,
    contrasena_hash  VARCHAR(255) NOT NULL,
    nombres          VARCHAR(100) NOT NULL,
    apellidos        VARCHAR(100) NOT NULL,
    telefono         VARCHAR(30)  NULL,
    estado           ENUM('activo', 'inactivo', 'bloqueado') NOT NULL DEFAULT 'activo',
    fecha_registro   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso    DATETIME NULL,
    PRIMARY KEY (id_usuario),
    UNIQUE KEY uq_usuarios_correo (correo),
    KEY idx_usuarios_rol (id_rol),
    CONSTRAINT fk_usuarios_rol FOREIGN KEY (id_rol) REFERENCES roles (id_rol)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
