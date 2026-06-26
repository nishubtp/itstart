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
define( 'DB_NAME', 'itstart' );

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
define( 'AUTH_KEY',         'PGskO8qd}Qy 9tvKQBTCdN}!+Mk bhw^*c4s@&mY?fE0}6m65wOH88!Jb/~HS4G>' );
define( 'SECURE_AUTH_KEY',  'l2+Vh<;alJxr9f|[  r9/5<ir/qW$`S`j#uq=N!C[qeUy&*UH<gPi[8vMpV,4>xi' );
define( 'LOGGED_IN_KEY',    '(H_v82s<w^=[,,e@[JnKWF|l! $*wsb.fK(UlnS}3C[I^i*`ML*O]`Zu$G0s;Bq$' );
define( 'NONCE_KEY',        '[@9BxQw]FTTN!x1+D;>AA`JOl&|*O!8``UI5|V#s?mB[D{UaB/cfUzW.`G{RO(BL' );
define( 'AUTH_SALT',        'q1^xMe}M0#F:O^Ak$|<mOh>Fg9QMY-GB=tUX6`js3X{TrVz2S(^A/>> 3| B-re0' );
define( 'SECURE_AUTH_SALT', '*2)=KWHB1.~yOoNAi6XmlS*!V;XHC7a^KF~7s:OE*Bf3!(w)b`0m Nkrb _4TosF' );
define( 'LOGGED_IN_SALT',   'j/#k[6l0(0_Ja-%6qN)5iA::^=4lBN^-6lp=P0`DDH%bFAo,x [@;W]N}qX^%]6s' );
define( 'NONCE_SALT',       '=a{$vuD3V#f?dCwHaOh@-~;RyK?Vd.1srBh975f*!*:7V$#Hbocah/f~[<{O,Y|~' );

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
