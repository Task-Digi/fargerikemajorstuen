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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'portu_fargerikemajorstuen' );
define('DB_USER', 'root');             // default local user
define('DB_PASSWORD', '');             // default empty
define('DB_HOST', 'localhost');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');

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
define( 'AUTH_KEY',         'Na=;;z4EZT|D+rqdGKfctQxJnhU0.hm`Q*q^7BK!E$*){g+&9/NnE;viZGjj[-mq' );
define( 'SECURE_AUTH_KEY',  'Kcile_cX6=;cfUj;)j$henhtKaPe7s7sKA(g[/@l+6~9>([uw|*6mu;g:B54h~[&' );
define( 'LOGGED_IN_KEY',    'Qu7Vhm]bR<(%kd@U_nV/xDy`uL NFp@|(|_VrGM `30`|,jcu--&@n/-RVZJd^a_' );
define( 'NONCE_KEY',        'F5+YV<Kiganph%*D}I6 sEl2P(!uK((uamRtPWbE7%Kre7<H_pFRm<0MhqiR>4):' );
define( 'AUTH_SALT',        'bkp}(/Q_CK}HHf`G(Cej@F|bqLFA$fNK2x>>LcOB4jL-^_dWC/%!~INkrv _WoI3' );
define( 'SECURE_AUTH_SALT', 'u4Iym|17~<0z,:eFZZ^N82-kUldNa1rM5T7(uI $|656QfbGDbM/BCH/JNcXcWvH' );
define( 'LOGGED_IN_SALT',   'F`jZ}XJ.@{g]`M2Ca7peY*  SfA(WO=t%=[K5{C&HxBo%?6H]kz;/NcsRCTAj79f' );
define( 'NONCE_SALT',       'Sz4EBIS6a(=.UKs?gkfHrr73e[B*`Sm.*lmqtTUK=O]{6wI?Cqg.krY)>zl{`0PT' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
