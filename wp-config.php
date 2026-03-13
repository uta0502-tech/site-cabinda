<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u697084079_xQ2iv' );

/** Database username */
define( 'DB_USER', 'u697084079_HwMET' );

/** Database password */
define( 'DB_PASSWORD', 'Cmkpfuc9Q1' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          '3bjk!6F(J}nu*pPa=*S2q9E!m?-0[m6F]LK8nzQG~:w.J#7MV+}BTaQL+K^@mCE:' );
define( 'SECURE_AUTH_KEY',   'SwKHnj`rKbA*hm>U,]!*Cg $! ]?gA9yEe,[D9L-_gy|5lXSg ZR34-P2N:!:r36' );
define( 'LOGGED_IN_KEY',     ']Ot1`1]yy-iT3&eLslHo9_@kbpAE0,vDKt_&3^a?rcc4~c1d64>#| {HcNd/R4*o' );
define( 'NONCE_KEY',         'pB|khY]*3n!Q*SKs2^_:f|/2{*,iTtol09HtrkU2~C!}s kc>Cqh&hZyL=R*}b&|' );
define( 'AUTH_SALT',         'js#~|S9f]h/YWhBY=rq.57Di7G5Q.WgVyo!6&JP ~9qlY!#u9VJ:L$oq<I_Oy@wl' );
define( 'SECURE_AUTH_SALT',  'YPI@MyQci[)|F@a+s17H4.FSg$w^w#]yQRXS$8_yaN=I$=ItP[;BW!l7Rsx6-z5g' );
define( 'LOGGED_IN_SALT',    ')O.BH-R<]^H DIu^+*gyXK-^na7oQj/N@}*S$[aSX3z$.iAX]N 0wm@;p.E ta{f' );
define( 'NONCE_SALT',        'pE,sX|liOXX~P&i)~?ZJp.[AAb}F|~[Z>Oi%: mFB)u_W].i97RIV_Xl}kD_p]p.' );
define( 'WP_CACHE_KEY_SALT', 'HO9$<{sLU4n]a*h|hOMKiTKXZ#$xg<7J6EhypX/*Cx@|:&Pzrkvq2Q(L{,NPF#|?' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'e5029052f154415964a8cfa964eec5aa' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
