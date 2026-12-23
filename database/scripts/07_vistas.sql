-- =====================================================================
-- SIGETEX · 07 · Vistas de consulta e indicadores
-- =====================================================================
USE sigetex;

-- Insumos en situación crítica (por debajo de la mitad de su mínimo)
CREATE OR REPLACE VIEW vw_stock_critico AS
SELECT i.id_insumo, i.codigo, i.nombre, i.stock_actual, i.stock_minimo, i.unidad_medida,
       ub.codigo AS ubicacion
FROM insumos i
LEFT JOIN ubicaciones ub ON ub.id_ubicacion = i.id_ubicacion
WHERE i.estado = 'activo' AND i.stock_actual <= i.stock_minimo * 0.5;

-- Carga semanal de cada operario (horas estimadas de órdenes activas sobre 40 h)
CREATE OR REPLACE VIEW vw_carga_operarios AS
SELECT u.id_usuario, CONCAT(u.nombres, ' ', u.apellidos) AS operario,
       COALESCE(SUM(CASE WHEN o.estado IN ('pendiente', 'en_proceso', 'control_calidad', 'conforme', 'reproceso')
                         THEN o.horas_estimadas ELSE 0 END), 0) AS horas_asignadas,
       ROUND(LEAST(100, COALESCE(SUM(CASE WHEN o.estado IN ('pendiente', 'en_proceso', 'control_calidad', 'conforme', 'reproceso')
                         THEN o.horas_estimadas ELSE 0 END), 0) / 40 * 100), 0) AS porcentaje_carga
FROM usuarios u
JOIN roles r ON r.id_rol = u.id_rol AND r.nombre = 'operario'
LEFT JOIN ordenes_trabajo o ON o.id_operario = u.id_usuario
WHERE u.estado = 'activo'
GROUP BY u.id_usuario, u.nombres, u.apellidos;

-- Cumplimiento de plazos por pedido entregado
CREATE OR REPLACE VIEW vw_cumplimiento_pedidos AS
SELECT p.id_pedido, p.codigo, c.razon_social AS cliente, p.fecha_prometida, p.fecha_entrega,
       CASE WHEN p.fecha_entrega IS NOT NULL
            THEN DATEDIFF(DATE(p.fecha_entrega), p.fecha_prometida) ELSE NULL END AS dias_diferencia,
       CASE WHEN p.fecha_entrega IS NOT NULL AND DATE(p.fecha_entrega) <= p.fecha_prometida
            THEN 1 ELSE 0 END AS a_tiempo
FROM pedidos p
JOIN clientes c ON c.id_cliente = p.id_cliente
WHERE p.estado = 'entregado';

-- Resumen general de indicadores del taller
CREATE OR REPLACE VIEW vw_resumen_indicadores AS
SELECT
    (SELECT COUNT(*) FROM pedidos WHERE estado IN ('pendiente', 'en_produccion', 'listo')) AS pedidos_abiertos,
    (SELECT COUNT(*) FROM pedidos WHERE estado = 'entregado') AS pedidos_entregados,
    (SELECT COALESCE(ROUND(SUM(a_tiempo) * 100 / NULLIF(COUNT(*), 0), 1), 0) FROM vw_cumplimiento_pedidos) AS cumplimiento_plazos,
    (SELECT COUNT(*) FROM insumos WHERE estado = 'activo') AS insumos_activos,
    (SELECT COUNT(*) FROM insumos WHERE estado = 'activo' AND stock_actual < stock_minimo) AS insumos_bajo_minimo,
    (SELECT COALESCE(SUM(stock_actual * costo_unitario), 0) FROM insumos) AS valor_inventario,
    (SELECT COUNT(*) FROM ordenes_trabajo WHERE estado IN ('pendiente', 'en_proceso', 'control_calidad', 'conforme', 'reproceso')) AS ordenes_activas;
