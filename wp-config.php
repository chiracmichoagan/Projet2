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
define( 'DB_NAME', 'projet2_db' );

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
define( 'AUTH_KEY',         'vM$ryyC*ozZ25z/hJ|}mp`P>+W>TP,vc&(oCGIw;khqd`.Lo!u.wmR4X4j>tL4:$' );
define( 'SECURE_AUTH_KEY',  '|7Dmx(1vkM,|qS1n)5- -PBzjxF27`*hk`0l0)o5d[6ttr@17S7:d6<=|m&ACZ~Q' );
define( 'LOGGED_IN_KEY',    'u3#r)>cu}x+~[Hsb)1v}xjvH&;Xb+2K+b,sCsV>CuS.uW/1KLU!]Ed7AEBpom<ve' );
define( 'NONCE_KEY',        '*E[u*`%AyA3#.a2W*RyDL2<AA#@R&DwnLx3Su`7#8Fvqc!>ytVmyw}MldneB=tTU' );
define( 'AUTH_SALT',        'M/< $1:z&~<Gr=Y6EWHY-3x=H}a>rlg1<6Eju,hPJ%&B-qhsqkUDb{=?d<;zKaF_' );
define( 'SECURE_AUTH_SALT', '{+F1_I[N-4Gw*}c<3Ozu|/p.2yr8&V%CMCf*yHlNEz3z~+t>`_<M%*P!lk]#<~r=' );
define( 'LOGGED_IN_SALT',   'Ef<IC-^P$z[HssqsBUyXdifSG?}UkyFkTz2$h}b:%nh.|p.A>~Pl2+P/cjY&@E|y' );
define( 'NONCE_SALT',       'H7h{di7r$g_/,:1PKXfj B_#<TKabggH}L-SVWTj1Ed,Z(w`V]VKO$<|[R.fG,+F' );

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
