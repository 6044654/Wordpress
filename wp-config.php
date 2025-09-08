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
define( 'DB_NAME', 'wordpress_sem2' );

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
define( 'AUTH_KEY',         '>>{ZBY+l4M-}dQN#X-vJW,MWkTo+7O*Ar0f_P_ M~;b[{sse(2J$9>~Ug 2E=4.h' );
define( 'SECURE_AUTH_KEY',  '#n4- K+^aPK&Um<7wkT-p7~:L#;<C lK[5T>U^.88{I%SG<{@).{|Lmrg_4HlK,3' );
define( 'LOGGED_IN_KEY',    '569U)N&Bj&ct?G^o_Zf/0L$)hNJ|@iK{,7g!r@w]lI?w)Kry9<c63~f1VeF8nn >' );
define( 'NONCE_KEY',        ':pn`{v++^2V/{*jvnN+C;#*aGrj4qBGHQL!CH8uVW,2IHl_5VE<c?boSIVYUN~M*' );
define( 'AUTH_SALT',        '!#cRtT)[gY}RU96e L4oe6LzuG^gI+iepc2bNxDpaj^|r<FE)e>opqG?zPlOlv5V' );
define( 'SECURE_AUTH_SALT', 'a=b$9n(YnDe<=6:SnL&LlDEi]8c*O`-!ZJ&hs?)sh:i/#I1xBqg&~IMj=(z|DA<a' );
define( 'LOGGED_IN_SALT',   'rbm^-/B#<^XsoD6m3DAhGp!l5;5jrJ+)@5B4/U@<wWt|>Vh<[y:cx@aW>/aZGywX' );
define( 'NONCE_SALT',       'eLF@`Kq+>[-B^`5!_%{ n?WPT.=@Kzs|nRq)JDfUC LnT0p=HqbPAis*0K09l!+t' );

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
