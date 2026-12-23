# SIGETEX – Sistema Integral de Gestión para Talleres Textiles

Aplicación web en **PHP + MySQL** para la gestión de un taller de confección y
comercialización de indumentaria de trabajo y accesorios textiles. Integra el
inventario del almacén, los pedidos y clientes, la producción por operarios, los
indicadores del taller y los respaldos de la información.

## Módulos

| Módulo | Función principal |
|---|---|
| Inventario y movimientos | Insumos y productos con ubicación, stock en tiempo real, entradas/salidas/ajustes auditados y alertas de stock mínimo. |
| Conteo cíclico | Conteo físico del almacén con ajuste automático de diferencias y cálculo de la exactitud del inventario. |
| Pedidos y clientes | Registro digital de clientes y pedidos con detalle de prendas, estados y fecha prometida. |
| Producción | Órdenes de trabajo por pedido, asignación de operarios según carga, etapas y control de calidad. |
| Indicadores (KPI) | Cumplimiento de plazos, exactitud de inventario, errores de inventario, productividad y carga de operarios. |
| Reportes | Exportación en CSV de inventario, pedidos, producción, movimientos e indicadores. |
| Respaldos | Generación de respaldos SQL de la base de datos y descarga de los mismos. |
| Usuarios y roles | Administración de cuentas con permisos diferenciados. |

## Requisitos

| Componente | Mínimo | Recomendado |
|---|---|---|
| PHP | 8.1 | 8.3 o 8.4 |
| MySQL | 8.0 | 8.4 |
| Servidor web | Servidor embebido de PHP | Apache |
| Extensiones PHP | `pdo_mysql`, `mbstring`, `fileinfo` | Las anteriores + `openssl` |
| Navegador | Chrome, Edge, Firefox o Safari actual | Chrome o Edge |
| Espacio en disco | 50 MB | 200 MB |

Compruebe las extensiones con:

```bash
php -m
```

Deben aparecer `pdo_mysql`, `mbstring` y `fileinfo`.

## Instalación 

1. Descargar la carpeta `SIGETEX`.
2. Iniciar y arrancar **Apache** y **MySQL**.
3. Abrir la terminal y ejecutar los scripts de base de datos en orden:

   ```bash
   mysql -u root -p < database/scripts/00_database.sql
   mysql -u root -p sigetex < database/scripts/01_roles_usuarios.sql
   mysql -u root -p sigetex < database/scripts/02_inventario.sql
   mysql -u root -p sigetex < database/scripts/03_pedidos.sql
   mysql -u root -p sigetex < database/scripts/04_produccion.sql
   mysql -u root -p sigetex < database/scripts/05_notificaciones_auditoria.sql
   mysql -u root -p sigetex < database/scripts/06_seed.sql
   mysql -u root -p sigetex < database/scripts/07_vistas.sql
   ```

   También se pueden ejecutar desde phpMyAdmin (importar cada archivo en orden).
4. Copiar `.env.example` como `.env` y ajustar los datos de conexión:

   ```bash
   copy .env.example .env
   ```

5. Configurar el host virtual para que el *document root* sea la carpeta `public`,
   o abrir:

   ```text
   http://localhost/SIGETEX/public/index.php?r=home
   ```

6. Iniciar sesión con una de las cuentas demo.

## Servidor embebido (alternativa)

```bash
cd SIGETEX
php -S 127.0.0.1:8000 -t public
```

Abrir `http://127.0.0.1:8000/index.php?r=home`.

## Credenciales demo

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@sigetex.test` | `Sigetex2026!` |
| Vendedor | `vendedor@sigetex.test` | `Sigetex2026!` |
| Almacén | `almacen@sigetex.test` | `Sigetex2026!` |
| Operario | `operario1@sigetex.test` | `Sigetex2026!` |

> Cambie estas contraseñas antes de usar el sistema con datos reales.

## Estructura del proyecto

```text
SIGETEX/
├── app/
│   ├── bootstrap.php        Carga de clases y configuración
│   ├── Core/                Controlador base y funciones comunes
│   ├── Controllers/         Controladores por módulo
│   ├── Models/              Acceso a datos (PDO) y reglas del taller
│   └── Views/               Vistas y layouts (Bootstrap 5)
├── database/scripts/        Scripts SQL 00 a 07
├── docs/                    Manual técnico, manual de usuario y trazabilidad
├── public/                  Único directorio expuesto al servidor
│   ├── index.php            Controlador frontal (rutas ?r=...)
│   └── assets/              CSS, JS y librería de códigos QR
├── src/                     Env, Database, AuthValidation y CodeGenerator
├── storage/respaldos/       Archivos de respaldo generados
├── tests/                   Prueba de humo
└── .env.example             Plantilla de configuración
```

## Pruebas

Con la aplicación en ejecución:

```bash
php tests/pruebas_smoke.php http://127.0.0.1:8000
```

La prueba recorre las páginas con cada rol, verifica permisos, la exportación CSV
y la integridad de los datos de demostración.

## Documentación adicional

- `docs/01_manual_tecnico.md`: instalación, arquitectura, seguridad y mantenimiento.
- `docs/02_manual_de_usuario.md`: operación por rol y flujos de trabajo.
- `docs/03_matriz_trazabilidad.md`: relación entre los problemas del taller, los
  módulos del sistema y las pruebas.

## Nota

Los datos incluidos en `06_seed.sql` son de demostración. El sistema está pensado
para ejecutarse en red local dentro del taller.