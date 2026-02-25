<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'sunbeau1_noithatnhan' );

/** Database username */
define( 'DB_USER', 'sunbeau1_noithatnhan' );

/** Database password */
define( 'DB_PASSWORD', 'zxcv123456a@' );

/** Database hostname */
define( 'DB_HOST', '103.200.23.139' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

if ( !defined('WP_CLI') ) {
    define( 'WP_SITEURL', $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
    define( 'WP_HOME',    $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
}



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
define( 'AUTH_KEY',         'PqixPy5ZXno2Boz7ErrXG3xSxKcHseOy4ANWM9NDK1uw4PHmKHW6r5q34bbt1nY3' );
define( 'SECURE_AUTH_KEY',  'hNJMc0MBfzKHDtcG4dIib6XOzv3slvXJU4fJzAoEba8VyU0dTvMK6aeGKpYYradl' );
define( 'LOGGED_IN_KEY',    'sG6nZUTk5SyZJAKDplZjlg6473QZ0X5n30RTOzezA94bj8JZAEM9w1R0fLclIsY2' );
define( 'NONCE_KEY',        '9jYRpjvG2F5LvcyByWroasNBYn0gHawqzudMJxZzWmFip5hQidqUn2sWObv6ZbxD' );
define( 'AUTH_SALT',        'M7whp5iPWOdWvA8Xf0j8RMVhFAGXNaiKGkmafyzrjfLQ6gXA5VodjHmn9bc3AaJC' );
define( 'SECURE_AUTH_SALT', 'o5IC3ceLNhWwJLsGuWEtoes8cEr5rYploHj2nDWbFLkPlHKcTMJ4lZAscJgcurxY' );
define( 'LOGGED_IN_SALT',   '9lieeTxxRogu3OIUxmbjvblmogjvTAbQK15X6t6q3IY6gb4it3EN2KzXg2Ow9CSQ' );
define( 'NONCE_SALT',       'Why1fTwJ3OmDTisntAPSVSpkV0K7fBiNWheUAcCTpoFu2c7CV1StweVaObBpae1Y' );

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
