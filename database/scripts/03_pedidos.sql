-- =====================================================================
-- SIGETEX · 03 · Clientes, pedidos y detalle de pedidos
-- =====================================================================
USE sigetex;

CREATE TABLE IF NOT EXISTS clientes (
    id_cliente       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    tipo_documento   ENUM('RUC', 'DNI', 'CE') NOT NULL DEFAULT 'RUC',
    numero_documento VARCHAR(20) NOT NULL,
    razon_social     VARCHAR(150) NOT NULL,
    contacto         VARCHAR(100) NULL,
    telefono         VARCHAR(30) NULL,
    correo           VARCHAR(254) NULL,
    direccion        VARCHAR(200) NULL,
    estado           ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    fecha_registro   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_cliente),
    UNIQUE KEY uq_clientes_documento (tipo_documento, numero_documento)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pedidos (
    id_pedido       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo          VARCHAR(15) NOT NULL,
    id_cliente      INT UNSIGNED NOT NULL,
    id_usuario      INT UNSIGNED NOT NULL,
    fecha_pedido    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_prometida DATE NOT NULL,
    fecha_entrega   DATETIME NULL,
    estado          ENUM('pendiente', 'en_produccion', 'listo', 'entregado', 'anulado') NOT NULL DEFAULT 'pendiente',
    total           DECIMAL(12,2) NOT NULL DEFAULT 0,
    observacion     VARCHAR(500) NULL,
    PRIMARY KEY (id_pedido),
    UNIQUE KEY uq_pedidos_codigo (codigo),
    KEY idx_pedidos_cliente (id_cliente),
    KEY idx_pedidos_estado (estado),
    CONSTRAINT fk_pedidos_cliente FOREIGN KEY (id_cliente) REFERENCES clientes (id_cliente),
    CONSTRAINT fk_pedidos_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pedido_detalle (
    id_detalle       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_pedido        INT UNSIGNED NOT NULL,
    descripcion      VARCHAR(150) NOT NULL,
    cantidad         DECIMAL(10,2) NOT NULL,
    talla            VARCHAR(15) NULL,
    color            VARCHAR(30) NULL,
    precio_unitario  DECIMAL(12,2) NOT NULL DEFAULT 0,
    subtotal         DECIMAL(12,2) NOT NULL DEFAULT 0,
    PRIMARY KEY (id_detalle),
    KEY idx_detalle_pedido (id_pedido),
    CONSTRAINT fk_detalle_pedido FOREIGN KEY (id_pedido) REFERENCES pedidos (id_pedido) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Los movimientos de almacén pueden referenciar un pedido
ALTER TABLE movimientos_inventario
    ADD CONSTRAINT fk_mov_pedido FOREIGN KEY (id_pedido) REFERENCES pedidos (id_pedido);
