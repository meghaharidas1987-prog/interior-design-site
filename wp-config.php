<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'future' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'O]dLk<X-q~.EEPwcnh*GWFhx>j`/q@fNIMy8/nC%q5ERZm SzhNhyks%Gv58wW{X' );
define( 'SECURE_AUTH_KEY',  'Ybo4VG78Oxrm_<+*Ul**va{`DH4zRPo-uR6}_^`R0|JrDAtMDp/f=,aR!>!*LF-C' );
define( 'LOGGED_IN_KEY',    'E1<z)J|NZFh;Y8OVIt?tw_+_>Z8 ``hqw8eER07SU]m!v0R%g*qb~&R2/fW>%l1Q' );
define( 'NONCE_KEY',        'K.eLd?:GK+!C%w.]tgb|aSXaKPP.M{s?%mX=5+(Qwbo=M&^hWr0EJe?#Q~Ux[0Os' );
define( 'AUTH_SALT',        'e8tCukVT<^$<p_M=[V#d7yHKPxiV&@<.k>nY_AbiXGuTog;[>]Wt|3G_`Ipm`.EJ' );
define( 'SECURE_AUTH_SALT', 'C.:e^1}H2n}iw3Tgx`iUGGU=Z.pox(MaY!D{4Q@vtkQ9U!>w7UECl(bjFGf`LfAn' );
define( 'LOGGED_IN_SALT',   'D_TiWa%%#D]t??>H4&XD0v ?TcEP &glzAgrgd-3Q}K[Dlw3u*AWp--XB8ae1-:h' );
define( 'NONCE_SALT',       '(7vVu==]f)wshc,03vAex~9_JK}rsIuP,}pQgo~:Fw*j=[=;p%1y!I-_9PprU?L.' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
