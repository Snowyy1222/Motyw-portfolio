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
define( 'DB_NAME', 'portfolio' );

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
define( 'AUTH_KEY',         '>@W0ps5H]jD1KQe;QCByc!9j=%J6m=r1TYK`yG[P7TmGzxKR0`e+PQh:f7ithKs!' );
define( 'SECURE_AUTH_KEY',  '#gWP)XdgnU1%Ro@yB+`iwdY,~}X%r//UMR(%W0u632u{_=~I=I3LFX@$+6ahiM]=' );
define( 'LOGGED_IN_KEY',    'WX;Q#s1*LkVYfsz* 8m`#jNt5Yw6pfI~ZjD9yMSOg TTlM!]_K{A4g8{pF`GiHmW' );
define( 'NONCE_KEY',        'rq$0jJ!zlSY_%B<L>snyH=s){]P2#kB +<AtNVks-9L%Q`H2F[I6m&#w@CF-zO$)' );
define( 'AUTH_SALT',        '9au|C>oDOMI7nRZ4s.U1=8Q}<~pyYJ?c+1bj&^C1tU YgS!!Qz|AK$$SXna8DyHn' );
define( 'SECURE_AUTH_SALT', ';&*W!<{nHM2k^`RE`2wuAW+@4Q%1x-d^2*V*F7{!Xwws3h4.6qXSP&axs(gZ%djJ' );
define( 'LOGGED_IN_SALT',   'OnH!zL<:!?^$m{<Qsul/8GtKXiVm2>V?#?jNPQ:Y;V@hKp^k|%sOn5!F#;)bBP.P' );
define( 'NONCE_SALT',       '6qS1_aNS1n)^_QWk]x%=Fx//)x&YO7QVG!t!Hv93Rc/!|IFbEA:qS~?g6Gz5o::e' );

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
