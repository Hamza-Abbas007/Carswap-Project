<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'carswap_db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '72a22ctevtA@' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define('AUTH_KEY',         'S+IHHP|+yAw4u_.gD?X%J5{fNZN]>S[?QO&z|N*U?Wnip?4.pe{KE-iRiXMd8ip5');
define('SECURE_AUTH_KEY',  '5^E+AE,K>PkU_!!QS Y[t&);4)`$BII7X-gt!|l4{G(Xk;]V,lJF7phXTvc(0|79');
define('LOGGED_IN_KEY',    '{y.vw2c4z&l0!*u!T:Ojg|[&T@Yd-AM%-F8./Y)niCF([EC4:$u3pE~x<F54lmEB');
define('NONCE_KEY',        '*h,yyfX[uH&7{jh7k%Qz`&^P+)-{K0d_>I^NA/.o3*[2*p`<8rEzU&Ztm;^!^?t-');
define('AUTH_SALT',        '&uLsy?Cy]|5v(|yr~vobwKh4l[^B-|p]qbUXYDPp1-q.KCbu.J-]N`JcY66FQ(>f');
define('SECURE_AUTH_SALT', 'O-G>*R[qg) |Kt1Jy@:TYy& ?{OE@^#-)e/am)nF7 i-1KPOLT2SE|6v?ID$]8X(');
define('LOGGED_IN_SALT',   'cAye&VFBQB|PfbN+-.Z*o><1~8M!<=H4}|SmnoCDkP|x4 N1;1[!O~+.|oeARPDP');
define('NONCE_SALT',       'yw,#j*p-rp*ycp}nop3Ikooh~/N6;]q-#M:L.0^BP/ljJCIxQJ m,&4Ch~qNK>po');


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
