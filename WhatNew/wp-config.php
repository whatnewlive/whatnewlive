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
define( 'DB_NAME', 'whatnew' );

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
define( 'AUTH_KEY',         'hWHL1]/  }snZ!_8X]UsJw#!L,lNbg1P:c.hb7s$gK~;P$m,RNl-]0ra}~w|qG]l' );
define( 'SECURE_AUTH_KEY',  ',j7L</i43}?BJ_g>J`-Xv!j:^EZ0!lTnnEwFpo}&Z3(MR)(OOE$04kuPmv_q^.c5' );
define( 'LOGGED_IN_KEY',    'Dq~O`p3=3V7DtwBit>:h<xb>lS+hbd(8WM4&ZBe:K k6RUSI_8:hrI8IKp*h*Lv3' );
define( 'NONCE_KEY',        'C`5R_J$RU*O{8KR~`]m,-rE1268NxBBIU]ebTgt$UHpu:Dq}x5dxODR2OB2VnH/b' );
define( 'AUTH_SALT',        'OBqy{kJ%]y4xO7qeFJgt6o(H:|BR|$ZNML#(y%wEgY^cueQ2]A#gy3K]T1qBH>7;' );
define( 'SECURE_AUTH_SALT', 'v3^YxfEa:mQuCwn7|Q2o-aZPnTX}CAnZ|MBH&lN<9gj9`[^Q9hI2WxRk8D3az>w}' );
define( 'LOGGED_IN_SALT',   'l)xQM4o)ndmIy+x#$J!eJj{410^{K%L)C6ne}U0%p{jrT74D]D8l<7/Oh=u>|g)7' );
define( 'NONCE_SALT',       'db-SCpUrj&~]`|n=&$ylr%};z?:m,9+ p@`S;ebIJ{NtHGwk;w2bUauVh0fdy5ez' );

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
