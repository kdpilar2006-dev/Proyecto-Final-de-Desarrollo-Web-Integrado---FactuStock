# Sistema de Facturación y Control de Inventarios (Laravel + MySQL)

Proyecto Aplicativo Integrador – UD Desarrollo Web Integrado.

Esta carpeta contiene **los archivos propios del sistema**. Se copian encima de un proyecto
Laravel nuevo, que trae la carpeta `vendor` y el resto del framework.

## Requisitos

- XAMPP (Apache + MySQL/MariaDB) con PHP 8.2 o superior
- Composer
- Navegador con internet (Bootstrap 5, iconos, Chart.js y la fuente Poppins se cargan desde CDN)

## Instalación paso a paso

1. **Crear el proyecto Laravel** (en una terminal, dentro de `C:\xampp\htdocs` o donde prefieras):

   ```bash
   composer create-project laravel/laravel facturacion
   ```

2. **Instalar los paquetes de exportación** (dentro de la carpeta `facturacion`):

   ```bash
   composer require barryvdh/laravel-dompdf
   composer require maatwebsite/excel
   ```

   > Laravel Excel necesita las extensiones **zip** y **gd** de PHP. En XAMPP abre
   > `C:\xampp\php\php.ini`, quita el `;` de `extension=zip` y `extension=gd`, guarda y
   > reinicia Apache. Si `composer require maatwebsite/excel` falla por eso, este es el motivo.

3. **Copiar los archivos** de esta carpeta dentro de `facturacion/` y aceptar **reemplazar**
   cuando pregunte (se reemplazan `routes/web.php`, `app/Providers/AppServiceProvider.php`
   y `database/seeders/DatabaseSeeder.php`). La carpeta `public/` trae el tema visual
   (`public/css/factustock.css` y `public/js/factustock.js`).

4. **Crear la base de datos** en phpMyAdmin con el nombre `bd_facturacion`
   (cotejamiento `utf8mb4_unicode_ci`).

5. **Configurar el archivo `.env`** del proyecto:

   ```env
   APP_NAME="Facturacion"
   APP_LOCALE=es

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bd_facturacion
   DB_USERNAME=root
   DB_PASSWORD=

   # Opcionales
   FACTURACION_IGV=0.18
   FACTURACION_SERIE=F001
   FACTURACION_STOCK_MINIMO=5
   FACTURACION_META_MENSUAL=5000
   EMPRESA_NOMBRE="Almacén Pedro P. Díaz"
   EMPRESA_RUC=20123456789
   EMPRESA_DIRECCION="Chimbote - Áncash"
   ```

   En Laravel 11 y 12 las líneas `DB_HOST`, `DB_PORT`, etc. vienen comentadas con `#`.
   Quítales el `#`.

6. **Crear las tablas y cargar datos iniciales**:

   ```bash
   php artisan config:clear
   php artisan migrate:fresh --seed
   ```

   *Alternativa:* importar `SQL/bd_facturacion.sql` desde phpMyAdmin. Crea las 10 tablas
   del sistema con datos de prueba, más los usuarios y las tablas de sesión que usa Laravel.
   Es la opción para un hosting gratuito (InfinityFree, por ejemplo), donde no se puede
   ejecutar `php artisan`. Si importas el script, **no** ejecutes `migrate`: las tablas ya
   existen.

7. **Ejecutar**:

   ```bash
   php artisan serve
   ```

   Abrir http://127.0.0.1:8000

### Inicio de sesión

Todo el sistema exige iniciar sesión (`/login`). Usuarios que crea el seeder:

| Usuario | Correo | Contraseña | Rol |
|---|---|---|---|
| Administrador | admin@factustock.pe | admin123 | admin |
| Vendedor | vendedor@factustock.pe | vendedor123 | vendedor |

### Roles y permisos

| Pantalla | Administrador | Vendedor |
|---|---|---|
| Panel, buscador | Sí | Sí |
| Facturar, facturas, PDF de la factura | Sí | Sí |
| Clientes: registrar, buscar, editar | Sí | Sí |
| Clientes: eliminar | Sí | No |
| Devoluciones | Sí | Sí |
| Lista de artículos (consulta) | Sí | Sí |
| Registrar, editar o eliminar artículos; actualizar stock | Sí | No |
| Proveedores, catálogos | Sí | No |
| Gráficas, consultas, exportar a PDF/Excel | Sí | No |

El rol se guarda en la columna `rol` de `users` (migración `add_rol_to_users_table`). El
permiso `admin` está definido en `AppServiceProvider` con `Gate::define`. Las rutas de
administración usan el middleware `can:admin` y las vistas ocultan esas opciones con
`@can('admin')`. Si un vendedor escribe a mano la dirección de una pantalla de
administración, ve la página "Acceso restringido" (`resources/views/errors/403.blade.php`).

Cambia estas contraseñas en `database/seeders/UsuarioSeeder.php` antes de publicar el
sistema en un hosting. Quita también el recuadro "Usuario de prueba" de
`resources/views/auth/login.blade.php`.

## Requerimientos y dónde están

| Requerimiento del modelo | Menú / ruta | Archivo principal |
|---|---|---|
| Registro de clientes | Clientes → Registrar cliente (`/clientes/create`) | `ClienteController@store` |
| Búsqueda de clientes | Clientes (`/clientes?buscar=`). Busca por documento, nombres o apellidos y filtra por ciudad; ficha con historial de compras | `ClienteController@index`, `show` |
| Registro de artículos | Artículos → Registrar artículo | `ArticuloController@store` |
| Lista de artículos | Artículos → Lista. Filtros por tipo, proveedor y stock bajo; inventario valorizado | `ArticuloController@index` |
| Actualizar stock de artículos | Artículos → Actualizar stock. Ingreso (suma y actualiza fecha de ingreso), salida (resta) y ajuste (inventario físico) | `ArticuloController@actualizarStock` |
| Devoluciones | Devoluciones → Registrar. Busca la factura y devuelve unidades al stock sin pasar lo vendido | `DevolucionController@store` |
| Realizar venta (facturar) | Facturar. Agrega artículos y calcula subtotal, IGV y total automáticamente; valida stock y lo descuenta | `FacturaController@store` |
| Consultas | Consultas: ventas por fechas, compras por cliente, más vendidos, stock bajo, artículos por proveedor, ventas por forma de pago | `ConsultaController` |
| Registro de proveedores | Proveedores → Registrar proveedor | `ProveedorController@store` |
| Lista de proveedores | Proveedores. Incluye búsqueda y ficha con sus artículos | `ProveedorController@index`, `show` |

### Exportación a PDF y Excel

| Pantalla | Qué se exporta |
|---|---|
| Clientes, Proveedores, Artículos, Facturas, Devoluciones | El listado completo con **los mismos filtros** que tengas aplicados (botones **PDF** y **Excel** junto al título) |
| Consultas | La consulta seleccionada (ventas por fechas, por cliente, más vendidos, stock bajo, por proveedor, por forma de pago) |
| Gráficas | Los datos de cada gráfica (botones en la esquina de cada tarjeta) y la imagen PNG del gráfico |
| Factura | Comprobante en PDF (`/facturas/{numero}/pdf`) y su detalle en Excel |

- **PDF** (`barryvdh/laravel-dompdf`): `ExportacionController` + plantillas `resources/views/pdf/`.
  Tienen encabezado con los datos de la empresa, los filtros aplicados, una fila de totales
  y la numeración "Página X de Y".
- **Excel** (`maatwebsite/excel`): `app/Exports/ReporteExport.php`. Genera una hoja con
  título, filtros, encabezados de color, formato de moneda (`S/ #,##0`), totales, filas
  alternadas, encabezado fijo y autofiltro.
- Todas las exportaciones salen de `app/Reportes/Reportes.php`. Cada reporte se define una
  sola vez y se genera en PDF o en Excel. Para agregar uno nuevo basta con escribir un
  método ahí y añadir su clave a `DISPONIBLES`.

### Gráficas (Chart.js)

Menú **Gráficas** (`/estadisticas`), con filtros rápidos (7 días, 30 días, este mes, mes
anterior, este año) o un rango de fechas a elección:

- **Ventas / facturación en el tiempo**: barras apiladas de subtotal + IGV, con una línea
  del número de facturas. Tiene un botón para cambiar a vista de línea. Si el rango pasa de
  62 días, agrupa por mes.
- **Ventas por forma de pago**: dona con porcentajes.
- **Ventas por categoría**: área polar.
- **Stock por categoría**: unidades en almacén y número de artículos con stock bajo.
- **Stock por artículo**: barras horizontales en rojo (agotado), ámbar (stock bajo) o morado.
- **Artículos más vendidos** y **más devueltos**: barras horizontales con degradado.
- **Motivos de devolución**: dona.

El **panel principal** también tiene gráficas:
- anillos animados: meta del mes, stock saludable y clientes activos;
- ventas por categoría del mes;
- área de ventas de los últimos 7 días, con globos de valor en los picos;
- dona de formas de pago;
- calendario del mes coloreado según el monto vendido cada día.

Las consultas de ventas por fechas, por cliente, más vendidos y por forma de pago muestran
su gráfica encima de la tabla. Las consultas agregadas están en un solo servicio,
`app/Services/Estadisticas.php`, que usan la pantalla de consultas, las gráficas y los reportes.

### Estilo visual

El tema propio (`public/css/factustock.css`) está inspirado en un panel de paleta morada y rosada:
- barra lateral morada oscura con avatar, y la opción activa resaltada con un degradado magenta;
- buscador redondeado en la barra superior, que busca en clientes, artículos, proveedores y facturas;
- campana con el número de artículos con stock bajo y su lista desplegable;
- tarjetas rosadas con bordes redondeados y botones con degradado.

Animaciones (`public/js/factustock.js`):
- las tarjetas y las filas de las tablas aparecen en cascada;
- los números del panel cuentan desde 0;
- los anillos y las barras con perilla se dibujan al cargar;
- la campana se mueve cuando hay alertas;
- la barra lateral se puede contraer (se recuerda la preferencia) y en el celular se desliza.

Las animaciones se desactivan si el sistema operativo pide reducir el movimiento.

### Logo

Los archivos del logo están en `public/img/`:
- `logo-icono.png` / `logo-icono.svg`: el ícono solo (menú lateral, login y PDF).
- `logo.png`: versión horizontal para fondos claros (impresión de factura).
- `logo-blanco.png`: versión horizontal para fondos oscuros (login).
- `favicon.png`: el ícono de la pestaña del navegador.

Para usar otro logo, reemplaza esos archivos manteniendo los mismos nombres.

### Login

`AuthController` y `resources/views/auth/login.blade.php`, con estilos en `public/css/login.css`:
- iconos en cada campo y un botón para mostrar u ocultar la contraseña;
- mensajes de bienvenida, de error, de sesión cerrada y de bloqueo tras 5 intentos fallidos;
- aviso de Bloq Mayús activado;
- efectos: entrada animada de la tarjeta y de los campos, sacudida cuando hay un error,
  fondo con burbujas en movimiento y botón con indicador de carga.

El menú de usuario (arriba a la derecha) muestra quién inició sesión y permite cerrarla. Al
facturar, el campo Empleado se llena con el nombre del usuario conectado.

### Otras funciones
- Edición y eliminación de clientes, proveedores y artículos. Si tienen registros
  relacionados, no se eliminan y se muestra un aviso.
- Impresión de facturas (`/facturas/{numero}/imprimir`).
- Catálogos: listar, crear, editar (en la misma lista) y eliminar ciudades, tipos de documento, tipos de artículo y formas de pago.
- Panel principal con ventas del día y del mes, últimas facturas y alertas de stock bajo.

## Base de datos

Se respetan las **10 tablas** del diagrama entidad-relación, con los mismos nombres de
tablas, columnas y tipos:

`tipo_de_documento`, `ciudad`, `cliente`, `proveedor`, `tipo_articulo`, `articulo`,
`forma_de_pago`, `factura`, `detalle_factura`, `devolucion`.

- `detalle_factura` tiene llave primaria compuesta `(cod_factura, cod_articulo)`.
- `devolucion` tiene llave compuesta `(cod_detallefactura, cod_detallearticulo)`, que es
  llave foránea hacia `detalle_factura`. Por eso se acepta un registro de devolución por
  artículo y factura. Si el mismo artículo se devuelve otra vez, se **acumula** la cantidad.
- Las fechas son `VARCHAR` en el modelo. Se guardan como `AAAA-MM-DD`, así se pueden
  filtrar por rango.

## Cálculo de la factura

- Importe de cada línea = `precio_venta × cantidad` (se guarda en `detalle_factura.total`).
- Subtotal = suma de los importes.
- IGV = subtotal × 18 % (se guarda en `factura.IVA`).
- Total = subtotal + IGV (se guarda en `factura.total_factura`).
- Numeración automática: `F001-00000001`, `F001-00000002`, …

El servidor vuelve a calcular todo y valida el stock dentro de una transacción. Si un
artículo no tiene stock suficiente, la venta no se registra.

> Los precios son `INT` y los totales `DECIMAL(10,0)`, como en el modelo, así que los montos
> se manejan en soles enteros. Para trabajar con céntimos habría que cambiar esas columnas a
> `DECIMAL(10,2)`.

## Estructura de archivos

```
app/Http/Controllers/  Auth (login), Dashboard, Cliente, Proveedor, Articulo, Factura, Devolucion,
                       Consulta, Catalogo, Estadistica (gráficas), Exportacion (PDF/Excel), Busqueda
app/Services/          Estadisticas (consultas agregadas compartidas)
app/Reportes/          Reporte (estructura) y Reportes (definición de cada reporte)
app/Exports/           ReporteExport (Laravel Excel)
app/Models/            TipoDocumento, Ciudad, Cliente, Proveedor, TipoArticulo, Articulo,
                       FormaPago, Factura, DetalleFactura, Devolucion
app/Providers/         AppServiceProvider (paginación Bootstrap y directiva @soles)
config/facturacion.php IGV, serie, stock mínimo y datos de la empresa
database/migrations/   migración de las 10 tablas
database/seeders/      catálogos y datos de prueba
database/sql/          script SQL para phpMyAdmin
lang/es/               mensajes de validación en español
resources/views/       vistas Blade (Bootstrap 5 + tema propio); pdf/ = plantillas de dompdf
public/css, public/js  tema visual (factustock.css, login.css) y animaciones/gráficas (factustock.js)
public/img/            logo e ícono del sistema
routes/web.php         rutas del sistema
```
