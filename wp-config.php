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
define( 'DB_NAME', 'wp_ecom' );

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
define( 'AUTH_KEY',         'mo;0Z8ya$}]obo,$[2xnzr88 UcR.L2,~#@B]aCN*;gM@+9|w1U.n~!fS$#DT[wE' );
define( 'SECURE_AUTH_KEY',  'VX%vK*-FW+Y?Zt|?K-~X!Q)8rwFt@zn~6E3]*^3*27>PqvBl{[BtWX%/YQMg-mB3' );
define( 'LOGGED_IN_KEY',    'd7[dnf|n3`LHe(EZdJEmO-b%>^W*XddVlZ4,AZ~tp~9+Uj#lrkz}3{tw@h}RmF])' );
define( 'NONCE_KEY',        '{apZq=C/Z]S*o 4@v,aDAwx$ZNk9GwMIjwL`k}dA,1b:;Ra5TklcFD-<M3-##iW0' );
define( 'AUTH_SALT',        '_!yBKX@GZ9jiykSvV^}1O:/:omRi$Z&wl[8@XjjpsJfKgOex(~>_rjc/Gm9n_{`]' );
define( 'SECURE_AUTH_SALT', 't=I~XRn|&oTSg6zS9#X=wUzHgA?s},9kZ<@%[F@^tPjx;M#SH@(P&uBx%U^]w1kC' );
define( 'LOGGED_IN_SALT',   'QIjSB?F6g?MMEp&`?I!|@JLP<&`Jeg7koK9 1&-mvD)b`,_p3HKO0!E5rlb_{S;M' );
define( 'NONCE_SALT',       'rPxQUE_%},NxYA mdOA[vR_|,zJM$WDNcw.6d/4OLZP5?jEV*6[gxgU-R-= ZQ40' );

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
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', true);


/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
