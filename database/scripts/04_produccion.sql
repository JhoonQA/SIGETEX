-- =====================================================================
-- SIGETEX · 04 · Producción: órdenes de trabajo y tiempos estándar
-- =====================================================================
USE sigetex;

CREATE TABLE IF NOT EXISTS ordenes_trabajo (
    id_orden         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo           VARCHAR(15) NOT NULL,
    id_pedido        INT UNSIGNED NOT NULL,
    id_operario      INT UNSIGNED NULL,
    etapa            ENUM('corte', 'confeccion', 'acabado') NOT NULL DEFAULT 'corte',
    estado           ENUM('pendiente', 'en_proceso', 'control_calidad', 'conforme', 'reproceso', 'terminada') NOT NULL DEFAULT 'pendiente',
    horas_estimadas  DECIMAL(6,2) NOT NULL DEFAULT 1,
    observacion      VARCHAR(500) NULL,
    fecha_creacion   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_inicio     DATETIME NULL,
    fecha_fin        DATETIME NULL,
    PRIMARY KEY (id_orden),
    UNIQUE KEY uq_ordenes_codigo (codigo),
    KEY idx_ordenes_pedido (id_pedido),
    KEY idx_ordenes_operario (id_operario),
    KEY idx_ordenes_estado (estado),
    CONSTRAINT fk_ordenes_pedido FOREIGN KEY (id_pedido) REFERENCES pedidos (id_pedido),
    CONSTRAINT fk_ordenes_operario FOREIGN KEY (id_operario) REFERENCES usuarios (id_usuario)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tiempos_operacion (
    id_tiempo         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    operacion         VARCHAR(80) NOT NULL,
    minutos_estandar  DECIMAL(8,2) NOT NULL,
    muestras          INT UNSIGNED NOT NULL DEFAULT 1,
    estado            ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    fecha_registro    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_tiempo),
    UNIQUE KEY uq_tiempos_operacion (operacion)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
