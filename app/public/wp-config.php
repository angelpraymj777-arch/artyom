	<?php

// Inicio de configuración de cookies de sesión de Really Simple Security
@ini_set('session.cookie_httponly', true);
@ini_set('session.cookie_secure', true);
@ini_set('session.use_only_cookies', true);
// Fin de configuración de cookies de sesión de Really Simple Security
// Inicio de clave de Really Simple Security
define('RSSSL_KEY', 'HCmUrwQ0EiXuZ86YgfzVfzIGLoJnGmjyDKC7KX2vOabENxuRiujvNIgPKY2klsv7');
// Fin de clave de Really Simple Security
/**
 * La configuración base para WordPress
 *
 * El script de creación de wp-config.php usa este archivo durante la instalación.
 * No tienes que usar el sitio web, puedes copiar este archivo a "wp-config.php"
 * y completar los valores.
 *
 * Este archivo contiene las siguientes configuraciones:
 *
 * * Configuración de la base de datos
 * * Claves secretas
 * * Prefijo de tabla de la base de datos
 * * Idioma localizado
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Configuración de la base de datos - Puedes obtener esta información de tu proveedor de alojamiento ** //
/** El nombre de la base de datos para WordPress */
define( 'DB_NAME', 'local' );

/** Nombre de usuario de la base de datos */
define( 'DB_USER', 'root' );

/** Contraseña de la base de datos */
define( 'DB_PASSWORD', 'root' );

/** Nombre del host de la base de datos */
define( 'DB_HOST', 'localhost' );

/** Conjunto de caracteres de la base de datos para usar en la creación de tablas. */
define( 'DB_CHARSET', 'utf8' );

/** El tipo de interpolación de la base de datos. No cambies esto si tienes dudas. */
define( 'DB_COLLATE', '' );

/**
 * Claves únicas de autenticación y sales.
 *
 * Cambia estas a diferentes frases únicas! Puedes generar estas usando
 * el {@link https://api.wordpress.org/secret-key/1.1/salt/ servicio de claves secretas de WordPress.org}.
 *
 * Puedes cambiarlas en cualquier momento para invalidar todas las cookies existentes.
 * Esto forzará a todos los usuarios a tener que iniciar sesión nuevamente.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          '%tI^?/_:}eX*`@&|J3<JXS1^l`&P=lrY32+!n725hOR3]Zjm1OWCu~C?fT3{s ,{' );
define( 'SECURE_AUTH_KEY',   'Ok(UJk]:u[`iN3;;3vLs1{1TWOetn0+uB,]SXyJa<!uuW6mK.nqMF~$?^~Gk]lrK' );
define( 'LOGGED_IN_KEY',     'SQ$F:i*B)Q$Y]q /xPA#>Gx3:Tqumq_/7lQ=7 j?)y.{f<e6]4]FyV9/5LqwsJ7X' );
define( 'NONCE_KEY',         'hTS7?5?LWD]&+J8Q4E`q4Rkk>NT(:/:V^8*l/c9O[u7KX`XRfSN-zx{BrWmS#x+0' );
define( 'AUTH_SALT',         'OD-JcS={,u@#PC4acpf-/U8wF0Bk]&V. 7lW9J%zVtV7IDYl?zj$Wor8%WcDtA{V' );
define( 'SECURE_AUTH_SALT',  'e(G#1~oVO^fke2HmDdC/<xA`P2LqW=m[mMggSRtfJEQ/X_)Dc?CAWmu,9Ut<89ze' );
define( 'LOGGED_IN_SALT',    '?m#ZF<19i^!2?JS`gag$Eb(rl~Pbzim7U[<`t0E!{&rXS}=LL2v~=|N?YS)IP[mt' );
define( 'NONCE_SALT',        'j<Q5iF#ucYz)$~3,vlou-%|)Z6TJ7t:,U{!D;_9z#gf9x$o)]AXY<4(_kxT|Ilh`' );
define( 'WP_CACHE_KEY_SALT', 'W*6MoJw}[z^m(05K.0NHNsOJew-NRG|uf9m2u$_}gjI/&xk>=:o}sPoJItH,%i6*' );


/**#@-*/

/**
 * Prefijo de tabla de la base de datos de WordPress.
 *
 * Puedes tener múltiples instalaciones en una base de datos si les das a cada
 * una un prefijo único. Solo números, letras y guiones bajos por favor!
 */
$table_prefix = 'wp_';


/* Añade cualquier valor personalizado entre esta línea y la línea "fin de edición". */



/**
 * Para desarrolladores: Modo de depuración de WordPress.
 *
 * Cambia esto a true para habilitar la visualización de avisos durante el desarrollo.
 * Es muy recomendable que los desarrolladores de plugins y temas usen WP_DEBUG
 * en sus entornos de desarrollo.
 *
 * Para información sobre otras constantes que pueden usarse para depuración,
 * visita la documentación.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* Eso es todo, deja de editar! Feliz publicación. */
define( 'DISALLOW_FILE_EDIT', true ); // Desactiva el editor de código interno
/** Ruta absoluta al directorio de WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Configura las variables de WordPress y carga los archivos incluidos. */
require_once ABSPATH . 'wp-settings.php';
