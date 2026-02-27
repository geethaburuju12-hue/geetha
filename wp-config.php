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
define( 'DB_NAME', 'grk' );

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
define( 'AUTH_KEY',         'VJ{G%D~^g4o@NctaylBIQOyKWgg.1;|JB^d<CI|h(D:ipKF(:gd6OLF!F|ZFE1D7' );
define( 'SECURE_AUTH_KEY',  'E#w5RK_0#:zFze#705X7/%2 ,hQDuCo{?,J+4E0BV[J<nL(iV@TNx8Zb]HV0{j)n' );
define( 'LOGGED_IN_KEY',    'iNLj7Us<rR&D2MR^jWN46b7aE{i&#Onp0xTa{(bcw.;BYL(}i`yBxKu$KxOww_{2' );
define( 'NONCE_KEY',        '#S>,[d^@vDbRCf?1j&!`+$b[T~+UNk60ki+,Ar.]mCdP2/}7Aq& mz-I<s{=0h.g' );
define( 'AUTH_SALT',        'CElyN@*Ze8OJ9ZRoRyDhC9q[+eM/{-_;wy$vawG&Z_3ch$[)wq$T6ACcd&yQL0+2' );
define( 'SECURE_AUTH_SALT', '?L:IYKofTU|&wj3g P djIp7Qt}eEBs9x7LF=)R(aahkgI&7B|hM89O^/N7:s}Mh' );
define( 'LOGGED_IN_SALT',   '1~%Z7.U!YU :`!:hM;+[)c0VJy_ }F>9Y^F2,0to%acY,!-2S_TEGo5v}FH:!S`.' );
define( 'NONCE_SALT',       'f9j-bm.gPC:jJ#+rv1LmdDA}1*c=Lgr{u^MN>k9$7,L<0c/5*9bUI!))n2<MMc-1' );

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
