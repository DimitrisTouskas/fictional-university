<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          '4zvY)ptIV*su9?Oocsn|#%0 r+^SW;N},i%d^4q32jLQp#UYU!f#p~kWaVF~Prn|' );
define( 'SECURE_AUTH_KEY',   'B^RPq$APsmx5vIPFEu?7V)L3mM$qP,5atsrA3O@dosJ={:nI[Ysfq2J.4D}a[{<l' );
define( 'LOGGED_IN_KEY',     'W+i=`PUu]m@)~8x=FE4_?Y $)%;*uv)<|g.P`%Aj@~F yLk(}iH!&FZabd,f$[J)' );
define( 'NONCE_KEY',         '7=WF1G@/P5j;fRyc&LJpvEs?IlBSI4h}v1GI,[=&D!aT|Vrf)X9] u6qW!<i0.o@' );
define( 'AUTH_SALT',         '+J1eUCJv:bv1VBQ rw1E=9GG} YO9>+` /8/J LR-%+LB<JYqg/9s]_1}6hsZui9' );
define( 'SECURE_AUTH_SALT',  'G<#;BSYR2dRww+C-;rrb%2,,1ahU :@oe<NPf$MAy1#`T>8o4+h]i*W@8?~ff?p2' );
define( 'LOGGED_IN_SALT',    '>4hlZ`^nXGH(.=!:LO%H<W}7tL_(=0V?rN+Cr:f-2QdfLFuGwgJv}%J92/n}jQ[Q' );
define( 'NONCE_SALT',        'lvTE4[.1ZZGNR]0S;*Q$0^z=,>VYFWrx3-j)6WSF^r}HqXs;G`du:-6 dH}($Mw!' );
define( 'WP_CACHE_KEY_SALT', '(kpd<%7Mu,N={Zquq]N ?yM20WgdkpVGToT,hwY{ K(&cxA4%.dwfP{}o:KX-ly:' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
