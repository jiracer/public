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
define( 'AUTH_KEY',          'f^QZ!HMewkfXH#Es3%5w;F@Ex~<e~SxjBA5q&FkG3IqLNUHXQDw9JX;4dO5fMVCV' );
define( 'SECURE_AUTH_KEY',   'o1(6:O/#^4ThE+{d!C09TbBRdmPR.twtP_33}_o.:v;=U]OG;bHV9i=P/7EZvG+x' );
define( 'LOGGED_IN_KEY',     'L+V@# 5sIILP)f}X^[&$P?{JBqk0l`s:;uPfYLy6oC_LxK[on-up<kJNHX~0>:c7' );
define( 'NONCE_KEY',         'm;<|ge!hqawA6jz3?,`K|N(m0)<VHRO1Gx73@341GC(V,Z5K+<)~1|dSY&rM<`Lk' );
define( 'AUTH_SALT',         'k1f;*vI:c]vvn 9t2ePlHs*D1b*[d<|%u/pFj;JkV+A]Ir$hf^rJzPauWmmp7ur$' );
define( 'SECURE_AUTH_SALT',  '7G)Pb6-Q,#_T.vAI.K^~R~p9zw=i.Q>](x_q7LXi,NO]6],./XHrR-jr$=T<J1m/' );
define( 'LOGGED_IN_SALT',    'LgBmr.QNg;GlhYOy1p5eLmP]jGBwa>Amh5:N@xwP@f3q-AV}=CSN&3A:d1+5,IBG' );
define( 'NONCE_SALT',        'yEml $S=@u?c1TuLDZ,(M4u(CV8}p$B2CLX.`_fsXPhq1BW$R~n!C~RO5+oUf&FC' );
define( 'WP_CACHE_KEY_SALT', ',qTd~H 4B-R/(9PhPB<udi!o.2E,%=^pTD7ME<tP!`b85c1Zt9il=>QzGhyv79t0' );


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
