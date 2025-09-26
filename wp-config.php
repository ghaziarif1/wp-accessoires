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
define( 'DB_NAME', 'wp_accessoires' );

/** Database username */
define( 'DB_USER', 'admin_accessoires' );

/** Database password */
define( 'DB_PASSWORD', 'Admin0000' );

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
define('AUTH_KEY',         '-16<-oC6!UbR%I6Iz1}]p;M.-V;(;NbfopbYc|Fsbdy^EW(f|ubcZD|]V|3~YHzh');
define('SECURE_AUTH_KEY',  'z3%MOd^0x;jWE)8+VmW*S>F-XdTh1P^N12XxvzyZ1b1J2g{cSn|LBh9]bRdS-#~@');
define('LOGGED_IN_KEY',    'Hj.UJ5y]IP|+bn<M5n`-NI.e7)pFw$c%l X2$dx8IuxV>*oE3,%Jis<dDSDv!u$b');
define('NONCE_KEY',        'U[)|ZC >|inm:6 ,V1p6S`jI:|sJhf]dQkCXT`*P?`pa.~ley;;iZC$lS2m/E?Ko');
define('AUTH_SALT',        'E~Lf[mhl--^W%RUnB?_cdnN^)M~+,8wy#s&wxF0-qIxNu})1z2&j_,L6Apm2fN`m');
define('SECURE_AUTH_SALT', '+q-c{*s!mX5WoqdfooLPCgCli TdFJ~_1+MR%-+W^VZa[#<Ls){FyuNsd^Uvd^UP');
define('LOGGED_IN_SALT',   'dXj4%{+|vcNIV!5H8&/*:ah4xQ*)ouB:DZi,w+xCvo$9D`0v}p3nk9f9Fx`/pAE3');
define('NONCE_SALT',       '6:1l/Vdk|AOEB!|9Tby)6Ey-P#D&br7hb-Yx5c28k|4TU7M |mO<uS~M+bk#grTm');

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
