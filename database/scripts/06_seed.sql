-- =====================================================================
-- SIGETEX · 06 · Datos de demostración
-- =====================================================================
USE sigetex;

-- ------------------------------------------------------------------ roles
INSERT INTO roles (id_rol, nombre, descripcion) VALUES
    (1, 'administrador', 'Acceso total: usuarios, inventario, pedidos, producción y respaldos.'),
    (2, 'vendedor', 'Registro de pedidos y clientes, consulta de inventario y reportes.'),
    (3, 'almacen', 'Inventario, movimientos, conteos y etiquetas.'),
    (4, 'operario', 'Órdenes de producción asignadas y tiempos de operación.')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), descripcion = VALUES(descripcion);

-- --------------------------------------------------------------- usuarios
-- Hash de la contraseña demo "Sigetex2026!" (bcrypt)
INSERT INTO usuarios (id_usuario, id_rol, correo, contrasena_hash, nombres, apellidos, telefono, estado) VALUES
    (1, 1, 'admin@sigetex.test',     '$2y$10$8SBJT30vYj5wZWeVIX9POeg9r4wDO2T0L8EGyVylXIZukamqqUCZi', 'Julia',  'Laredo', '987 111 222', 'activo'),
    (2, 2, 'vendedor@sigetex.test',  '$2y$10$8SBJT30vYj5wZWeVIX9POeg9r4wDO2T0L8EGyVylXIZukamqqUCZi', 'Marco',  'Quispe', '987 333 444', 'activo'),
    (3, 3, 'almacen@sigetex.test',   '$2y$10$8SBJT30vYj5wZWeVIX9POeg9r4wDO2T0L8EGyVylXIZukamqqUCZi', 'Rosa',   'Tapia',  '987 555 666', 'activo'),
    (4, 4, 'operario1@sigetex.test', '$2y$10$8SBJT30vYj5wZWeVIX9POeg9r4wDO2T0L8EGyVylXIZukamqqUCZi', 'Carmen', 'Rojas',  '987 777 888', 'activo'),
    (5, 4, 'operario2@sigetex.test', '$2y$10$8SBJT30vYj5wZWeVIX9POeg9r4wDO2T0L8EGyVylXIZukamqqUCZi', 'Luis',   'Medina', '987 999 000', 'activo'),
    (6, 4, 'operario3@sigetex.test', '$2y$10$8SBJT30vYj5wZWeVIX9POeg9r4wDO2T0L8EGyVylXIZukamqqUCZi', 'Ana',    'García', '986 123 456', 'activo')
ON DUPLICATE KEY UPDATE correo = VALUES(correo);

-- ------------------------------------------------- categorías y ubicaciones
INSERT INTO categorias_insumo (id_categoria, nombre) VALUES
    (1, 'Telas'), (2, 'Hilos'), (3, 'Botones y cierres'), (4, 'Elásticos'), (5, 'Etiquetas y empaque')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO ubicaciones (id_ubicacion, codigo, nombre, descripcion) VALUES
    (1, 'A-01', 'Estante de telas', 'Rollos de tela, entretela y sesgo.'),
    (2, 'A-02', 'Hilos y agujas', 'Conos de hilo, agujas y accesorios de costura.'),
    (3, 'B-01', 'Insumos menores', 'Botones, cierres, elásticos y avíos.'),
    (4, 'B-02', 'Productos terminados', 'Prendas terminadas listas para entrega.')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- ---------------------------------------------------------------- insumos
INSERT INTO insumos (id_insumo, codigo, nombre, id_categoria, id_ubicacion, unidad_medida, stock_actual, stock_minimo, costo_unitario) VALUES
    (1,  'INS-001', 'Tela drill azul',        1, 1, 'metros',   25, 20, 18.50),
    (2,  'INS-002', 'Tela drill blanco',      1, 1, 'metros',   14, 15, 19.00),
    (3,  'INS-003', 'Tela popelina blanca',   1, 1, 'metros',   32, 15, 12.00),
    (4,  'INS-004', 'Tela jean índigo',       1, 1, 'metros',   45, 10, 24.00),
    (5,  'INS-005', 'Hilo poliéster negro',   2, 2, 'conos',     2,  8,  6.50),
    (6,  'INS-006', 'Hilo poliéster blanco',  2, 2, 'conos',     6,  8,  6.50),
    (7,  'INS-007', 'Hilo rojo',              2, 2, 'conos',    14,  5,  6.50),
    (8,  'INS-008', 'Botones blancos 15 mm',  3, 3, 'unidades', 300, 100, 0.10),
    (9,  'INS-009', 'Cierre metálico 20 cm',  3, 3, 'unidades',   4, 20,  1.20),
    (10, 'INS-010', 'Elástico 2 cm',          4, 3, 'metros',    12, 15,  1.80),
    (11, 'INS-011', 'Elástico 5 cm',          4, 3, 'metros',    28, 10,  2.20),
    (12, 'INS-012', 'Etiquetas de marca',     5, 4, 'unidades', 480, 200, 0.05),
    (13, 'INS-013', 'Bolsas de empaque',      5, 4, 'unidades',  60, 150, 0.08),
    (14, 'INS-014', 'Entretela',              1, 1, 'metros',    18,  8,  4.50),
    (15, 'INS-015', 'Cinta sesgo blanca',     1, 1, 'metros',    22, 10,  1.10)
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- --------------------------------------------------------------- clientes
INSERT INTO clientes (id_cliente, tipo_documento, numero_documento, razon_social, contacto, telefono, correo, direccion) VALUES
    (1, 'RUC', '20512345678', 'Colegio San Marcos', 'Lucía Fernández', '987 654 321', 'compras@sanmarcos.edu.pe', 'Av. Universitaria 120, Lima'),
    (2, 'RUC', '20487654321', 'Restaurante “El Fogón”', 'Jorge Ramos', '912 345 678', 'admin@elfogon.pe', 'Jr. Puno 455, Lima'),
    (3, 'RUC', '20601234567', 'Laboratorios ANDESA', 'Paola Ruiz', '999 888 777', 'logistica@andesa.com', 'Av. Industrial 890, Ate'),
    (4, 'DNI', '40321876', 'Ana Torres', 'Ana Torres', '955 444 333', 'ana.torres@correo.com', 'Calle Los Olivos 32, San Miguel'),
    (5, 'RUC', '20599887766', 'Instituto Gastronómico Gourmet', 'Carlos Mendoza', '944 222 111', 'compras@igourmet.edu.pe', 'Av. La Marina 1500, San Miguel')
ON DUPLICATE KEY UPDATE razon_social = VALUES(razon_social);

-- ---------------------------------------------------------------- pedidos
INSERT INTO pedidos (id_pedido, codigo, id_cliente, id_usuario, fecha_pedido, fecha_prometida, fecha_entrega, estado, total, observacion) VALUES
    (1, 'P-0001', 1, 2, DATE_SUB(NOW(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 13 DAY), DATE_SUB(NOW(), INTERVAL 14 DAY), 'entregado', 1152.00, 'Pedido de inicio de clases.'),
    (2, 'P-0002', 2, 2, DATE_SUB(NOW(), INTERVAL 18 DAY), DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_SUB(NOW(), INTERVAL 11 DAY), 'entregado', 890.00,  NULL),
    (3, 'P-0003', 3, 2, DATE_SUB(NOW(), INTERVAL 15 DAY), DATE_SUB(CURDATE(), INTERVAL  8 DAY), DATE_SUB(NOW(), INTERVAL  6 DAY), 'entregado', 780.00,  'Entrega con retraso por falta de insumos.'),
    (4, 'P-0004', 5, 2, DATE_SUB(NOW(), INTERVAL 12 DAY), DATE_SUB(CURDATE(), INTERVAL  4 DAY), DATE_SUB(NOW(), INTERVAL  5 DAY), 'entregado', 450.00,  NULL),
    (5, 'P-0005', 4, 2, DATE_SUB(NOW(), INTERVAL  6 DAY), DATE_ADD(CURDATE(), INTERVAL  2 DAY), NULL, 'listo',         95.00, 'Bata personalizada.'),
    (6, 'P-0006', 1, 2, DATE_SUB(NOW(), INTERVAL  3 DAY), DATE_ADD(CURDATE(), INTERVAL  5 DAY), NULL, 'pendiente',    360.00, NULL),
    (7, 'P-0007', 4, 2, DATE_SUB(NOW(), INTERVAL  9 DAY), DATE_SUB(CURDATE(), INTERVAL  1 DAY), NULL, 'en_produccion', 120.00, 'Fecha prometida vencida: requiere prioridad.'),
    (8, 'P-0008', 2, 2, DATE_SUB(NOW(), INTERVAL  2 DAY), DATE_ADD(CURDATE(), INTERVAL  8 DAY), NULL, 'en_produccion', 534.00, NULL)
ON DUPLICATE KEY UPDATE codigo = VALUES(codigo);

INSERT INTO pedido_detalle (id_detalle, id_pedido, descripcion, cantidad, talla, color, precio_unitario, subtotal) VALUES
    (1, 1, 'Mandiles de laboratorio', 24, 'M', 'Blanco', 48.00, 1152.00),
    (2, 2, 'Chaquetas de cocina', 10, 'L', 'Negro', 89.00, 890.00),
    (3, 3, 'Batas de laboratorio', 12, 'S', 'Blanco', 65.00, 780.00),
    (4, 4, 'Gorros de chef', 30, 'Único', 'Blanco', 15.00, 450.00),
    (5, 5, 'Bata personalizada', 1, 'M', 'Azul', 95.00, 95.00),
    (6, 6, 'Mandiles de cocina', 8, 'L', 'Beige', 45.00, 360.00),
    (7, 7, 'Mandiles de cocina', 2, 'M', 'Negro', 60.00, 120.00),
    (8, 8, 'Chaquetas de cocina', 6, 'M', 'Blanco', 89.00, 534.00)
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

-- --------------------------------------------------------------- órdenes
INSERT INTO ordenes_trabajo (id_orden, codigo, id_pedido, id_operario, etapa, estado, horas_estimadas, fecha_creacion, fecha_inicio, fecha_fin) VALUES
    (1, 'OP-0001', 7, 4, 'confeccion', 'en_proceso',     24, DATE_SUB(NOW(), INTERVAL 8 DAY), DATE_SUB(NOW(), INTERVAL 8 DAY), NULL),
    (2, 'OP-0002', 8, 5, 'corte',      'en_proceso',     18, DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), NULL),
    (3, 'OP-0003', 5, 4, 'acabado',    'terminada',       2, DATE_SUB(NOW(), INTERVAL 6 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY)),
    (4, 'OP-0004', 5, 6, 'confeccion', 'terminada',       3, DATE_SUB(NOW(), INTERVAL 6 DAY), DATE_SUB(NOW(), INTERVAL 6 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY)),
    (5, 'OP-0005', 8, NULL, 'corte',   'pendiente',      10, DATE_SUB(NOW(), INTERVAL 1 DAY), NULL, NULL)
ON DUPLICATE KEY UPDATE codigo = VALUES(codigo);

-- ------------------------------------------------------ tiempos estándar
INSERT INTO tiempos_operacion (operacion, minutos_estandar, muestras) VALUES
    ('Trazado y corte', 12.0, 18),
    ('Costura recta', 8.0, 32),
    ('Remate y acabado', 5.0, 24),
    ('Control de calidad', 3.0, 40)
ON DUPLICATE KEY UPDATE minutos_estandar = VALUES(minutos_estandar), muestras = VALUES(muestras);

-- ------------------------------------------------------------ movimientos
-- Cada cadena de movimientos de un insumo termina en su stock actual.
INSERT INTO movimientos_inventario (id_insumo, tipo, cantidad, stock_anterior, stock_resultante, motivo, id_pedido, id_usuario, observacion, fecha_movimiento) VALUES
    (14, 'entrada', 20,  0, 20, 'Compra a proveedor', NULL, 3, 'Factura F-00112', DATE_SUB(NOW(), INTERVAL 30 DAY)),
    ( 5, 'entrada', 10,  0, 10, 'Compra a proveedor', NULL, 3, 'Factura F-00115', DATE_SUB(NOW(), INTERVAL 24 DAY)),
    (11, 'entrada', 28,  0, 28, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 23 DAY)),
    ( 8, 'entrada', 500, 0, 500, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 22 DAY)),
    (13, 'entrada', 100, 0, 100, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 21 DAY)),
    ( 6, 'entrada', 10,  0, 10, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 20 DAY)),
    (10, 'entrada', 30,  0, 30, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 19 DAY)),
    ( 3, 'entrada', 40,  0, 40, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 17 DAY)),
    ( 4, 'entrada', 50,  0, 50, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 16 DAY)),
    ( 7, 'entrada', 14,  0, 14, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 15 DAY)),
    ( 1, 'entrada', 20,  5, 25, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 14 DAY)),
    ( 2, 'entrada', 14,  0, 14, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 13 DAY)),
    (12, 'entrada', 480, 0, 480, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 28 DAY)),
    (15, 'entrada', 22,  0, 22, 'Compra a proveedor', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 11 DAY)),
    (14, 'ajuste',  18, 20, 18, 'Conteo cíclico', NULL, 3, 'Diferencia detectada: sistema 20, físico 18', DATE_SUB(NOW(), INTERVAL 10 DAY)),
    (13, 'salida',  40, 100, 60, 'Consumo en producción', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 9 DAY)),
    ( 8, 'salida', 200, 500, 300, 'Consumo en producción', 3, 3, NULL, DATE_SUB(NOW(), INTERVAL 8 DAY)),
    ( 6, 'salida',   4, 10,  6, 'Consumo en producción', 4, 3, NULL, DATE_SUB(NOW(), INTERVAL 7 DAY)),
    (10, 'salida',  18, 30, 12, 'Consumo en producción', NULL, 3, NULL, DATE_SUB(NOW(), INTERVAL 6 DAY)),
    ( 3, 'salida',   8, 40, 32, 'Consumo en producción', 5, 3, NULL, DATE_SUB(NOW(), INTERVAL 5 DAY)),
    ( 4, 'salida',   5, 50, 45, 'Consumo en producción', 7, 3, NULL, DATE_SUB(NOW(), INTERVAL 4 DAY)),
    ( 5, 'salida',   8, 10,  2, 'Consumo en producción', 7, 3, NULL, DATE_SUB(NOW(), INTERVAL 3 DAY)),
    ( 9, 'salida',  26, 30,  4, 'Consumo en producción', 7, 3, NULL, DATE_SUB(NOW(), INTERVAL 2 DAY));

-- ---------------------------------------------------------------- conteos
INSERT INTO conteos_inventario (id_insumo, stock_sistema, stock_fisico, diferencia, id_usuario, fecha_conteo) VALUES
    (14, 20, 18, -2, 3, DATE_SUB(NOW(), INTERVAL 10 DAY)),
    ( 7, 14, 14,  0, 3, DATE_SUB(NOW(), INTERVAL  9 DAY)),
    ( 8, 300, 300, 0, 3, DATE_SUB(NOW(), INTERVAL  5 DAY)),
    ( 5, 2, 2,   0, 3, DATE_SUB(NOW(), INTERVAL  2 DAY));

-- ---------------------------------------------------------- notificaciones
INSERT INTO notificaciones (id_usuario, tipo, mensaje, entidad_tipo, entidad_id, fecha_creacion, fecha_lectura) VALUES
    (1, 'alerta', 'Stock crítico: Hilo poliéster negro (INS-005) por debajo del mínimo.', 'insumos', 5, DATE_SUB(NOW(), INTERVAL 2 DAY), NULL),
    (4, 'produccion', 'Se le asignó la orden OP-0001 del pedido P-0007.', 'ordenes_trabajo', 1, DATE_SUB(NOW(), INTERVAL 8 DAY), NULL),
    (1, 'sistema', 'Recuerde generar el respaldo diario de la base de datos.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 1 DAY), NULL);

-- --------------------------------------------------------------- auditoría
INSERT INTO historial_auditoria (id_usuario, accion, entidad, entidad_id, detalle, ip_origen, fecha_accion) VALUES
    (2, 'crear_pedido', 'pedidos', 8, '{"items":1}', '127.0.0.1', DATE_SUB(NOW(), INTERVAL 2 DAY)),
    (3, 'movimiento_inventario', 'movimientos_inventario', NULL, '{"id_insumo":9,"tipo":"salida","cantidad":26}', '127.0.0.1', DATE_SUB(NOW(), INTERVAL 2 DAY)),
    (1, 'asignar_operario', 'ordenes_trabajo', 2, '{"id_operario":5}', '127.0.0.1', DATE_SUB(NOW(), INTERVAL 1 DAY));
