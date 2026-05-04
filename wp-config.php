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
define( 'DB_NAME', 'dbwordpress' );

/** Database username */
define( 'DB_USER', 'Annisajulianty' );

/** Database password */
define( 'DB_PASSWORD', 'anjul10' );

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
define( 'AUTH_KEY',         '[JL0Kubg=>emM`1I_ZV [.}&9*9>4{CD3QY_&mH3*xQS.`Z9}8hdfw8h$waj0/Jb' );
define( 'SECURE_AUTH_KEY',  'sQ2!!-+UWVmXm{R%6-V~?68!bSxZwB,<7]{+v6jl8{;Br PzZQI~#00j*g3:[TWC' );
define( 'LOGGED_IN_KEY',    '7.?=}FDTkHX4[/fvBTEK#GlYlaadS;&M4Vq6;M,7v{oxr,})H,$mxh+i&v%.W$Uy' );
define( 'NONCE_KEY',        ',BM^{dC=To!bsT.Z{So/?8]88U*Khp|Q~xwwzjn> eFdg;@pp499ZAyr4i|w)V x' );
define( 'AUTH_SALT',        '{Wh$m(oWS|c14e+62DG&`ra1g[}ldYqa?11t<,vur%;@^M:0R6,t]j6,$5Ou`#LS' );
define( 'SECURE_AUTH_SALT', '|sr~P{yNe.PE_p=-)/KO=>+f1ypbI)c4d<uCZd7Jq:`fNVc92_K49G#OY@{%!f~N' );
define( 'LOGGED_IN_SALT',   '6S|>zfq~WN8QfDz&~iV/@SFv9AwlHNU:^yOmj^f8$#b4-78s M2-hZ$VeUBC,=Cb' );
define( 'NONCE_SALT',       'te^l(f:E)o!1Z]+NP}RVTLe;LBvt.aW1f!2f1)83BHHqt?V&qDcIefs&ljk)NG@g' );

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
