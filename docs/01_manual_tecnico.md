# Manual técnico de SIGETEX

## 1. Descripción

SIGETEX es una aplicación web PHP/MySQL para la gestión integral de un taller de
confección y comercialización de indumentaria de trabajo y accesorios textiles.
Permite administrar el almacén de insumos, registrar pedidos y clientes, controlar
las órdenes de producción con su carga de trabajo, calcular indicadores, generar
reportes y respaldar la base de datos.

Implementa una **arquitectura MVC ligera** y se
apoya en Bootstrap 5 por CDN más una hoja de estilos propia.

## 2. Requisitos

| Componente | Mínimo | Recomendado |
|---|---|---|
| PHP | 8.1 | 8.3 / 8.4 |
| MySQL | 8.0 | 8.4 |
| Servidor web | Servidor embebido de PHP | Apache |
| Extensiones PHP | `pdo_mysql`, `mbstring`, `fileinfo` | Las anteriores + `openssl` |
| Navegador | Chrome, Edge, Firefox o Safari | Chrome / Edge |

## 3. Instalación

1. Descargar el proyecto.
2. Iniciar MySQL y Apache.
3. Ejecutar los scripts `00_database.sql` a `07_vistas.sql` de `database/scripts`
   en orden, con una cuenta administradora de MySQL.
4. Copiar `.env.example` a `.env` y ajustar `DB_*`.
5. Configurar el host virtual con *document root* en la carpeta `public`.
6. Abrir `http://sigetex.test/index.php?r=home`.

Si no hay host virtual:

```text
http://localhost/SIGETEX/public/index.php?r=home
```

## 4. Servidor embebido

```bash
cd SIGETEX
php -S 127.0.0.1:8000 -t public
```

Es útil para desarrollo y demostración, no para producción.

## 5. Configuración `.env`

| Variable | Uso |
|---|---|
| `APP_ENV` | Entorno lógico (`development`/`production`). |
| `APP_DEBUG` | Si es `true`, los errores muestran el mensaje técnico. En producción debe ser `false`. |
| `APP_URL` | URL base de referencia. |
| `APP_TIMEZONE` | Zona horaria (`America/Lima` por defecto). |
| `DB_HOST`, `DB_PORT`, `DB_NAME` | Ubicación y nombre de la base de datos. |
| `DB_USER`, `DB_PASSWORD` | Credenciales de MySQL. |
| `DB_CHARSET` | Juego de caracteres (`utf8mb4`). |

Las variables se cargan con `Env::load()`. Si una variable ya existe en el entorno
del sistema, se respeta ese valor.

## 6. Base de datos

| Script | Contenido |
|---|---|
| `00_database.sql` | Base `sigetex`, usuario `sigetex_root` y permisos. |
| `01_roles_usuarios.sql` | Roles (`administrador`, `vendedor`, `almacen`, `operario`) y usuarios. |
| `02_inventario.sql` | Categorías, ubicaciones, insumos, movimientos y conteos. |
| `03_pedidos.sql` | Clientes, pedidos, detalle y relación con movimientos. |
| `04_produccion.sql` | Órdenes de trabajo y tiempos estándar por operación. |
| `05_notificaciones_auditoria.sql` | Notificaciones, auditoría y respaldos. |
| `06_seed.sql` | Datos de demostración (usuarios, insumos, pedidos, órdenes). |
| `07_vistas.sql` | Vistas de indicadores (`vw_stock_critico`, `vw_carga_operarios`, `vw_cumplimiento_pedidos`, `vw_resumen_indicadores`). |

El detalle del modelo de datos se resume en:

- **Maestros:** `roles`, `usuarios`, `categorias_insumo`, `ubicaciones`, `insumos`, `clientes`.
- **Transaccionales:** `pedidos`, `pedido_detalle`, `ordenes_trabajo`, `movimientos_inventario`, `conteos_inventario`.
- **Soporte:** `tiempos_operacion`, `notificaciones`, `historial_auditoria`, `respaldos`.

Las claves foráneas garantizan la integridad referencial y `tr_insumos_actualizacion`
mantiene la fecha de actualización de cada insumo.

## 7. Arquitectura

```text
SIGETEX/
├── app/
│   ├── bootstrap.php        Carga de clases y .env
│   ├── Core/
│   │   ├── Controller.php   Utilidades de validación y vistas
│   │   └── functions.php    Funciones comunes (rutas, sesión, CSRF, render)
│   ├── Controllers/         Un controlador por módulo funcional
│   ├── Models/              Consultas y reglas (PDO con sentencias preparadas)
│   └── Views/               Vistas PHP y layouts (Bootstrap 5 + app.css)
├── database/scripts/        Scripts SQL
├── docs/                    Documentación
├── public/
│   ├── index.php            Controlador frontal y mapa de rutas (?r=...)
│   └── assets/              CSS, JS y librería de QR (MIT)
├── src/                     Env, Database, AuthValidation, CodeGenerator
├── storage/respaldos/       Respaldos SQL generados por la aplicación
└── tests/pruebas_smoke.php  Prueba de humo
```

Flujo de una petición:

1. El navegador solicita `index.php?r=inventory`.
2. `public/index.php` inicia la sesión y carga `app/bootstrap.php`.
3. Se busca la ruta en el mapa `$routes` y se instancia el controlador.
4. El controlador valida permisos, consulta el modelo y renderiza la vista
   dentro del layout correspondiente.
5. Los errores se registran en el log y se muestra una página controlada.

## 8. Seguridad

- **Contraseñas:** almacenadas con `password_hash()` (bcrypt) y verificadas con `password_verify()`.
- **Consultas:** PDO con sentencias preparadas y `ATTR_EMULATE_PREPARES = false`.
- **CSRF:** token por sesión en todos los formularios POST (`csrf_field()` / `verify_csrf()`).
- **Salidas:** escape con `e()` (`htmlspecialchars` equivalente).
- **Sesiones:** cookies `HttpOnly`, `SameSite=Lax`, modo estricto y regeneración de ID al iniciar sesión.
- **Roles:** verificados en servidor con `require_role()` en cada controlador.
- **Auditoría:** las acciones relevantes se registran en `historial_auditoria`.

## 9. Respaldos y mantenimiento

- El administrador genera un respaldo desde **Reportes → Respaldar base de datos**.
  El archivo SQL se guarda en `storage/respaldos` y se registra en la tabla `respaldos`.
- Se recomienda programar un respaldo diario (tarea programada de Windows que ejecute
  la URL de respaldo con una sesión de administrador, o `mysqldump` directo).
- Revisar periódicamente el historial de auditoría y los usuarios activos.

