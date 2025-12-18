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
define( 'DB_NAME', 'niidodds_adminDB' );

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
define( 'AUTH_KEY',         'WjKOrmj}&cm9S^R2jx@^IdXs 5>Wm5`isD:2vVd3o#1:svCHZ~@-y{yG~}1;vk`t' );
define( 'SECURE_AUTH_KEY',  'P~%4;)dPc0BV NZ$R;y<d(/ZB+WtrEnK>+ugXyI`@P-x>&%B#%P}iw_0%wf:LyWH' );
define( 'LOGGED_IN_KEY',    ':YiAo@)&(#8s`DEi6G$Y?5zc]uW>0F</Xg`>cIf`d9ub-y2EhSd6mU7P[ni~.K`5' );
define( 'NONCE_KEY',        'zx@Y(*Nvp{Z /rKTq$X_<d;twgBJem:4cR8/I?:t/x%9NAoy9Sz?}JMc8#^:H7y3' );
define( 'AUTH_SALT',        ' J2u4SUc0i?)3?y1G,(x?f3F~9esMvHNaA*}G)2SUn?VC1=&AQ>%{|+{^%z^T`v8' );
define( 'SECURE_AUTH_SALT', 'w6-pYBpe]TiO7rT[p@<7B`@A*pvOkVlMTkj}Yj]<b,8vyE-%(_mc,Py`=;KhpC?J' );
define( 'LOGGED_IN_SALT',   'X]Ren[`F8yHsgF)kmjKaa,Z@f1,{`AiQ)/N1g[E#Ev]DBrXW6e6J+Ilog:pe&KY8' );
define( 'NONCE_SALT',       'Yhl`/0p-_2SbC!e0TXh8EXothccJRw EFD*dyH}DR2H_LdDmb(V=`ruD~Mb#-|nf' );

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

define( 'FS_METHOD', 'direct' );
define('WP_HOME', 'http://localhost/niidodds.site');
define('WP_SITEURL', 'http://localhost/niidodds.site');
define( 'WP_MEMORY_LIMIT', '256M' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
