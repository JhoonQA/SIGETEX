# Manual de usuario de SIGETEX

## 1. Introducción

SIGETEX centraliza la operación de un taller textil: almacén, pedidos, producción
y resultados. Este manual describe las tareas de cada rol, desde el acceso hasta
la entrega de un pedido.

## 2. Acceso al sistema

### 2.1 Página pública

Al abrir la aplicación se muestra la página de inicio con la presentación del
sistema, los módulos y el proceso del taller. No requiere iniciar sesión.

### 2.2 Iniciar sesión

1. Presionar **Acceder**.
2. Ingresar el correo y la contraseña asignados.
3. Presionar **Ingresar al sistema**.

Si las credenciales no son correctas, el sistema muestra un mensaje genérico sin
indicar si el correo existe.

### 2.3 Cuentas de demostración

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@sigetex.test` | `Sigetex2026!` |
| Vendedor | `vendedor@sigetex.test` | `Sigetex2026!` |
| Almacén | `almacen@sigetex.test` | `Sigetex2026!` |
| Operario | `operario1@sigetex.test` | `Sigetex2026!` |

## 3. Roles del taller

| Rol | Puede hacer |
|---|---|
| Administrador | Todo: usuarios, inventario, pedidos, producción, reportes y respaldos. |
| Vendedor | Registrar pedidos y clientes; consultar inventario y reportes. |
| Almacén | Inventario, movimientos, conteos, etiquetas QR y reportes de almacén. |
| Operario | Ver el tablero de producción, actualizar sus órdenes y consultar tiempos. |

## 4. Flujo de un pedido

1. **Registrar el pedido** (vendedor o administrador): *Pedidos → Nuevo pedido*.
   Elegir el cliente, la fecha prometida y las prendas con talla, color y precio.
2. **Revisar el pedido**: la ficha muestra el total, el detalle y las órdenes de
   producción vinculadas.
3. **Generar la orden de trabajo** (administrador): en la ficha del pedido,
   indicar horas estimadas y etapa inicial. El pedido pasa a *En producción*.
4. **Asignar operario**: en *Producción*, elegir el operario con menor carga.
5. **Actualizar el avance** (operario asignado): cambiar etapa y estado
   (*En proceso → Control de calidad → Terminada*).
6. **Control de calidad**: si la prenda no es conforme, marcar *Reproceso*.
7. **Pedido listo**: cuando todas las órdenes del pedido terminan, el pedido pasa
   automáticamente a *Listo*.
8. **Entrega**: en la ficha del pedido, cambiar a *Entregado*. El sistema registra
   la fecha de entrega y actualiza el indicador de cumplimiento de plazos.

## 5. Inventario

### 5.1 Registrar un insumo

*Inventario → Nuevo insumo*: nombre, unidad de medida, categoría, ubicación,
stock mínimo y costo. El código `INS-###` se genera automáticamente.

### 5.2 Registrar movimientos

*Movimientos → Registrar movimiento*:

- **Entrada:** compras o devoluciones (suma stock).
- **Salida:** consumo en producción (descuenta stock; no permite stock negativo).
- **Ajuste:** fija el stock al valor contado (se usa después de un conteo).

Cada movimiento queda auditado con usuario, fecha, hora y motivo.

### 5.3 Conteo cíclico

*Inventario → Conteo cíclico*: ingresar el stock físico contado de los insumos.
El sistema registra el conteo, calcula la diferencia y genera un ajuste si
corresponde. La **exactitud de inventario** se calcula con el último conteo de
cada insumo.

### 5.4 Etiquetas QR

*Inventario → Etiquetas QR*: imprime etiquetas con el código y el QR de cada
insumo. El lector del almacén puede leer el código directamente en el formulario
de movimientos.

## 6. Producción

- **Tablero:** columnas *Pendientes*, *En confección* y *Control de calidad*.
- **Carga por operario:** porcentaje de horas asignadas frente a 40 h semanales.
  Si un operario supera el 90 %, redistribuya las órdenes o evalúe contratar
  personal adicional.
- **Tiempos estándar:** referencia de minutos por operación para estimar horas.

## 7. Reportes y respaldos

- *Reportes*: tabla comparativa de indicadores con su valor actual y su meta.
- **Exportar CSV**: inventario, pedidos, producción, movimientos e indicadores.
- **Respaldar base de datos** (administrador): genera un archivo SQL descargable.

## 8. Preguntas frecuentes

- **¿Por qué no puedo cambiar el estado de un pedido?** El estado solo avanza en
  el orden previsto (pendiente → en producción → listo → entregado) o se anula.
- **¿Por qué una salida de almacén me indica stock insuficiente?** La cantidad
  pedida supera el stock actual del insumo.
- **¿Cómo corrijo un error de stock?** Registre un ajuste con el conteo físico
  real; el ajuste queda auditado.
- **¿Cómo recupero el acceso?** Solicite a la administración el restablecimiento
  de la contraseña desde *Usuarios y roles*.
