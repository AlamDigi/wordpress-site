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
define( 'DB_NAME', 'scaleinchnew' );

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
define( 'AUTH_KEY',         '.uSQc#qiPA2w:gc$jruFR}9mCH0e%jV;)&5l]$*Xjvd#  TWVV15axsox^4^{@P$' );
define( 'SECURE_AUTH_KEY',  'd47P<>K%s(Q%)-cm?@xk<|L4C?^6{92r^g{g`hAkS46q?~K|R.ggb{H Fp]~^b|J' );
define( 'LOGGED_IN_KEY',    '7(uvPzvx!)/`;7gXVBN+5H/,cu0J1=nT<(%}/up<>buiYO<.m2F&Y.M/7_zna*~x' );
define( 'NONCE_KEY',        'KuF%U)w(}Oddj#@7o}!N/UL>DSe/p%5jInMKajh`KsB7y?=I8ZzB/y$}Ky483m>c' );
define( 'AUTH_SALT',        'QH-b?Bj2ifz_qDZlpCBVBe7:Tt4J`MM}EO}&ee2]KuV%cs&eAU! =:u8 =*!aA2~' );
define( 'SECURE_AUTH_SALT', '0O[~{st7gLPupEn,J3[F5XsO$lbtXI_4gK1cE*D&c7}`^j}3R=i~f3lL4X{@2_x8' );
define( 'LOGGED_IN_SALT',   'x9M`!F<m1<WESY+8)p^cr|?I0]tk*KJ02Dat];~yp}O^l&v~jsV9zCQsl{jj4qW ' );
define( 'NONCE_SALT',       '2>.  CB0>^?;J|8MP,^rR[>A05Eg<JwhlYk_^J!eckl&uYko~*d)8KzR:iJABU{F' );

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
