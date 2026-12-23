-- =====================================================================
-- SIGETEX · 05 · Notificaciones, auditoría y respaldos
-- =====================================================================
USE sigetex;

CREATE TABLE IF NOT EXISTS notificaciones (
    id_notificacion INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_usuario      INT UNSIGNED NOT NULL,
    tipo            VARCHAR(30) NOT NULL DEFAULT 'general',
    mensaje         VARCHAR(500) NOT NULL,
    entidad_tipo    VARCHAR(40) NULL,
    entidad_id      INT UNSIGNED NULL,
    fecha_creacion  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_lectura   DATETIME NULL,
    PRIMARY KEY (id_notificacion),
    KEY idx_notif_usuario (id_usuario, fecha_lectura),
    CONSTRAINT fk_notif_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS historial_auditoria (
    id_historial  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_usuario    INT UNSIGNED NULL,
    accion        VARCHAR(60) NOT NULL,
    entidad       VARCHAR(60) NOT NULL,
    entidad_id    INT UNSIGNED NULL,
    detalle       TEXT NULL,
    ip_origen     VARCHAR(45) NULL,
    fecha_accion  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_historial),
    KEY idx_auditoria_usuario (id_usuario),
    KEY idx_auditoria_fecha (fecha_accion),
    CONSTRAINT fk_auditoria_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS respaldos (
    id_respaldo    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre_archivo VARCHAR(120) NOT NULL,
    tamano_kb      INT UNSIGNED NOT NULL DEFAULT 0,
    tipo           ENUM('manual', 'automatico') NOT NULL DEFAULT 'manual',
    estado         ENUM('completado', 'error') NOT NULL DEFAULT 'completado',
    id_usuario     INT UNSIGNED NULL,
    fecha_respaldo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_respaldo),
    KEY idx_respaldos_fecha (fecha_respaldo),
    CONSTRAINT fk_respaldos_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
