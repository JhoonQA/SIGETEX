-- =====================================================================
-- SIGETEX · 02 · Inventario: categorías, ubicaciones, insumos,
--                  movimientos y conteos
-- =====================================================================
USE sigetex;

CREATE TABLE IF NOT EXISTS categorias_insumo (
    id_categoria INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre       VARCHAR(80) NOT NULL,
    estado       ENUM('activa', 'inactiva') NOT NULL DEFAULT 'activa',
    PRIMARY KEY (id_categoria),
    UNIQUE KEY uq_categorias_nombre (nombre)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ubicaciones (
    id_ubicacion INT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo       VARCHAR(10) NOT NULL,
    nombre       VARCHAR(80) NOT NULL,
    descripcion  VARCHAR(150) NULL,
    PRIMARY KEY (id_ubicacion),
    UNIQUE KEY uq_ubicaciones_codigo (codigo)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS insumos (
    id_insumo          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo             VARCHAR(15) NOT NULL,
    nombre             VARCHAR(120) NOT NULL,
    id_categoria       INT UNSIGNED NOT NULL,
    id_ubicacion       INT UNSIGNED NULL,
    unidad_medida      VARCHAR(20) NOT NULL,
    stock_actual       DECIMAL(12,2) NOT NULL DEFAULT 0,
    stock_minimo       DECIMAL(12,2) NOT NULL DEFAULT 0,
    costo_unitario     DECIMAL(12,2) NOT NULL DEFAULT 0,
    estado             ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    fecha_registro     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME NULL,
    PRIMARY KEY (id_insumo),
    UNIQUE KEY uq_insumos_codigo (codigo),
    KEY idx_insumos_categoria (id_categoria),
    KEY idx_insumos_ubicacion (id_ubicacion),
    CONSTRAINT fk_insumos_categoria FOREIGN KEY (id_categoria) REFERENCES categorias_insumo (id_categoria),
    CONSTRAINT fk_insumos_ubicacion FOREIGN KEY (id_ubicacion) REFERENCES ubicaciones (id_ubicacion),
    CONSTRAINT chk_insumos_stock CHECK (stock_actual >= 0)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS movimientos_inventario (
    id_movimiento    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_insumo        INT UNSIGNED NOT NULL,
    tipo             ENUM('entrada', 'salida', 'ajuste') NOT NULL,
    cantidad         DECIMAL(12,2) NOT NULL,
    stock_anterior   DECIMAL(12,2) NOT NULL,
    stock_resultante DECIMAL(12,2) NOT NULL,
    motivo           VARCHAR(150) NOT NULL,
    id_pedido        INT UNSIGNED NULL,
    id_usuario       INT UNSIGNED NOT NULL,
    observacion      VARCHAR(500) NULL,
    fecha_movimiento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_movimiento),
    KEY idx_mov_insumo (id_insumo),
    KEY idx_mov_usuario (id_usuario),
    KEY idx_mov_fecha (fecha_movimiento),
    CONSTRAINT fk_mov_insumo FOREIGN KEY (id_insumo) REFERENCES insumos (id_insumo),
    CONSTRAINT fk_mov_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS conteos_inventario (
    id_conteo      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_insumo      INT UNSIGNED NOT NULL,
    stock_sistema  DECIMAL(12,2) NOT NULL,
    stock_fisico   DECIMAL(12,2) NOT NULL,
    diferencia     DECIMAL(12,2) NOT NULL,
    id_usuario     INT UNSIGNED NOT NULL,
    fecha_conteo   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    observacion    VARCHAR(300) NULL,
    PRIMARY KEY (id_conteo),
    KEY idx_conteo_insumo (id_insumo),
    KEY idx_conteo_fecha (fecha_conteo),
    CONSTRAINT fk_conteo_insumo FOREIGN KEY (id_insumo) REFERENCES insumos (id_insumo),
    CONSTRAINT fk_conteo_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Mantiene la fecha de actualización del insumo
DROP TRIGGER IF EXISTS tr_insumos_actualizacion;
CREATE TRIGGER tr_insumos_actualizacion
    BEFORE UPDATE ON insumos
    FOR EACH ROW
    SET NEW.fecha_actualizacion = NOW();
