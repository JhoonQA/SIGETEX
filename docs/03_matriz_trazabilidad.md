# Matriz de trazabilidad

Relación entre los problemas identificados en el trabajo de análisis, las causas
priorizadas, los módulos del sistema y su verificación.

## 1. Problemas y causas

| Problema | Causa priorizada | Módulo / funcionalidad | Tablas | Ruta | Verificación |
|---|---|---|---|---|---|
| P1 · Incumplimiento de plazos | Personal insuficiente y multifunción | Producción: tablero de carga por operario; usuarios y roles | `ordenes_trabajo`, `usuarios`, `roles` | `production`, `users` | `production` 200; carga visible |
| P1 | Sin planificación de capacidad | Pedidos con fecha prometida y alertas; asignación por carga | `pedidos`, `ordenes_trabajo` | `order_show`, `production` | Pedido vencido resaltado |
| P1 | Procedimientos no documentados | Manuales técnico y de usuario; flujo estandarizado | `tiempos_operacion` | `times` | `times` 200 |
| P1 | Sin tiempos ni indicadores | Tiempos estándar y panel de KPI | `tiempos_operacion`, vistas | `times`, `dashboard`, `reports` | `reports` 200 |
| P2 · Errores de inventario | Registro manual | Movimientos digitales con auditoría | `movimientos_inventario` | `movements`, `movement_create` | `movements` 200 |
| P2 | Sin sistema ni codificación | Inventario con códigos y ubicaciones; etiquetas QR | `insumos`, `ubicaciones` | `inventory`, `inventory_label` | Etiqueta contiene el código |
| P2 | Una persona en almacén y ventas | Roles diferenciados (almacén/vendedor) | `roles`, `usuarios` | `users` | Accesos 403 por rol |
| P2 | Sin conteos ni respaldo | Conteo cíclico, exactitud y respaldos de BD | `conteos_inventario`, `respaldos` | `conteo`, `backup_create` | Exactitud calculada; respaldo descargable |

## 2. Indicadores (KPI)

| Indicador | Fórmula implementada | Dónde se calcula |
|---|---|---|
| Cumplimiento de plazos | Pedidos entregados a tiempo ÷ pedidos entregados × 100 | `Order::compliance()` |
| Exactitud de inventario | Últimos conteos sin diferencia ÷ conteos × 100 | `Count::exactitud()` |
| Errores de inventario | Ajustes con diferencia en 30 días | `Movement::adjustmentsWithDifference()` |
| Carga de operario | Horas activas asignadas ÷ 40 h × 100 | `WorkOrder::operatorLoad()` |
| Productividad | Prendas entregadas ÷ operarios ÷ días | `WorkOrder::productivity()` |

## 3. Verificación automatizada

`tests/pruebas_smoke.php` comprueba, entre otras cosas:

- Páginas públicas y 404 controlado.
- Inicio de sesión y panel de los cuatro roles.
- Permisos: 403 cuando el rol no corresponde.
- Exportación CSV y validación CSRF (419).
- Integridad de datos: stock no negativo, último movimiento coherente con el
  stock actual, totales de pedidos coherentes con su detalle y vistas de
  indicadores disponibles.
