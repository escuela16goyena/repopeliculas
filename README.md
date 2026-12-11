# Cartelera de películas — sistema base

Sistema PHP con MySQL para la instancia de profundización de **Proyecto, Diseño e
Implementación de Sistemas Computacionales** de 7.º 12. Tiene login, listado con búsqueda,
ficha, alta, edición y borrado de películas, y un listado de directores.

El sistema funciona entero. Las tres modificaciones de la instancia se eligen entre las
partes que están resueltas a mano; la guía con los nueve contenidos y sus ejemplos está en
<https://yanelricarte.github.io/sistemas-computacionales-publico/profundizacion/>.

## Requisitos

- XAMPP con Apache, PHP 8 y MySQL o MariaDB.
- Un navegador.
- Git, si se baja el repositorio con `git clone`.

## Puesta en marcha

1. Copiar la carpeta a `C:/xampp/htdocs/peliculas`.
2. Levantar **Apache** y **MySQL** desde el panel de XAMPP.
3. Abrir <http://localhost/phpmyadmin>, entrar a la pestaña **SQL** e importar
   `cartelera.sql`. El script crea la base `cartelera`, las tres tablas y los datos de
   ejemplo.
4. Copiar `conexion-plantilla.php` como `conexion.php` y completar los cuatro datos de la
   computadora (`$host`, `$usuario`, `$clave`, `$base`). En una instalación común de XAMPP
   son `localhost`, `root`, clave vacía y `cartelera`.
5. Abrir <http://localhost/peliculas/>. Tiene que aparecer la pantalla de entrada.

Comprobación después de cada paso:

| Paso | Qué se tiene que ver |
|---|---|
| 2 | Apache y MySQL en verde en el panel de XAMPP. |
| 3 | En phpMyAdmin, la base `cartelera` con las tablas `peliculas`, `directores` y `usuarios`, y diez películas cargadas. |
| 4 | Si `conexion.php` está incompleto, la página avisa «Error de conexión». |
| 5 | La pantalla de entrada, sin errores de PHP. |

## Usuario de prueba

`admin` / `admin123`

Es un usuario del entorno local, con la clave en texto plano en `cartelera.sql` a propósito:
una de las modificaciones de la instancia la pasa a `password_hash`. No se usa para nada
fuera de la computadora de trabajo.

## Estructura

| Archivo | Qué hace |
|---|---|
| `index.php` | Pantalla de entrada. |
| `procesar-login.php` | Verifica el usuario y la clave, y abre la sesión. |
| `bienvenido.php` | Página de inicio con la sesión abierta. |
| `logout.php` | Cierra la sesión. |
| `cartelera.php` | Listado de películas con buscador. |
| `ficha.php` | Ficha de una película. |
| `formulario.php` | Formulario de alta. |
| `procesar_pelicula.php` | Guarda la película nueva. |
| `editar.php` | Formulario de edición con los datos cargados. |
| `procesar_edicion.php` | Guarda los cambios. |
| `borrar.php` | Borra la película. |
| `directores.php` | Listado de directores. |
| `includes/cabecera.php` | Encabezado y menú. |
| `includes/pie.php` | Pie de página. |
| `css/estilos.css` | Estilos del sistema. |
| `cartelera.sql` | Base de datos, tablas y datos de ejemplo. |
| `conexion-plantilla.php` | Plantilla de conexión. Se copia como `conexion.php`. |

`conexion.php` no se sube al repositorio: está en el `.gitignore`. El archivo con los datos
reales de la base queda solo en la computadora.

## Sin conexión

El repositorio se puede bajar con `git clone` o descargar como `.zip`. Si la computadora de
la escuela no tiene red, la carpeta se copia entera, con `.git`, a un pendrive. Los commits
se hacen igual y se suben cuando vuelve la conexión.

## Créditos

Material de clase de la EEST N.º 3 de Mar del Plata, ciclo 2026.
