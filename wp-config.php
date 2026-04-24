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
define( 'DB_NAME', 'if0_38084550_wp993' );

/** Database username */
define( 'DB_USER', '38084550_4' );

/** Database password */
define( 'DB_PASSWORD', ']!Jp516SCN' );

/** Database hostname */
define( 'DB_HOST', 'sql306.byetcluster.com' );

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
define( 'AUTH_KEY',         '5slrmd2u19bi9bxr1rhkf2gjvy8ilxtrvxwppc91nkzj03zus0cethonmer8p5tf' );
define( 'SECURE_AUTH_KEY',  'oot8iubtljpgez0rpdzhzxyfz7buvpftpl4lrgwoq1wtav3rofryxck4hqscusfh' );
define( 'LOGGED_IN_KEY',    'mg8lncivtmowykh3xtzxibttnce1mxdo8akbrwmbfxxqhmrnope0jv2id6aoneri' );
define( 'NONCE_KEY',        'q1imkalubuk7eumuuqfymjk3x26coiwsk8hzfnpqitkwkckf3tn37xodxilk7ql6' );
define( 'AUTH_SALT',        'yfqrnfaiyje4xdwe0yg6jfxnfp2ou47ibktifhhpsdmqomdmnthumdtvp0gsgqyb' );
define( 'SECURE_AUTH_SALT', 'vxrmst4dwrubhilk7nithnsil0awgzgb7efnk4ip9v5l8qohs2runiu1yk2pv9gx' );
define( 'LOGGED_IN_SALT',   'eiju2httwphjn7at9igqafoh4oz9dq46ih1jv2aqxfsymwci34jyqxyrvqymihsy' );
define( 'NONCE_SALT',       'yeiafnwa0bbhdzpzmxfdd6el7vo0lhytsulz3xfmzcbkgkhpdlqvai3bwoim7kl2' );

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
$table_prefix = 'wpgm_';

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
