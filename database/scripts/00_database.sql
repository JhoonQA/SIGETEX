-- =====================================================================
-- SIGETEX · 00 · Creación de la base de datos y del usuario de la app
-- Ejecutar con una cuenta administradora de MySQL (root).
-- =====================================================================
CREATE DATABASE IF NOT EXISTS sigetex
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'sigetex_root'@'localhost' IDENTIFIED BY 'SigetexRoot2026!';
CREATE USER IF NOT EXISTS 'sigetex_root'@'127.0.0.1' IDENTIFIED BY 'SigetexRoot2026!';

GRANT ALL PRIVILEGES ON sigetex.* TO 'sigetex_root'@'localhost';
GRANT ALL PRIVILEGES ON sigetex.* TO 'sigetex_root'@'127.0.0.1';
FLUSH PRIVILEGES;

USE sigetex;
