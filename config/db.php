<?php
/*
 * Blog settings: database login, site address and the one-time setup key.
 *
 * On localhost (XAMPP) the LOCAL block is used. On the live server the LIVE
 * block is used: fill it in with the database name, user and password from the
 * hosting control panel (cPanel > MySQL Databases) before running admin/setup.php.
 */

$blogIsLocal = PHP_SAPI === 'cli'
    || in_array(strtolower(isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : ''), array('localhost', '127.0.0.1', '::1'), true);

if ($blogIsLocal) {
    // LOCAL (XAMPP). This XAMPP's MySQL listens on port 3307 (see C:\xampp\mysql\bin\my.ini).
    define('BLOG_DB_HOST', '127.0.0.1');
    define('BLOG_DB_PORT', 3307);
    define('BLOG_DB_NAME', 'rkch_blog');
    define('BLOG_DB_USER', 'root');
    define('BLOG_DB_PASS', '');
} else {
    // LIVE (hosting)
    define('BLOG_DB_HOST', 'localhost');
    define('BLOG_DB_PORT', 3306);
    define('BLOG_DB_NAME', 'CHANGE_ME');
    define('BLOG_DB_USER', 'CHANGE_ME');
    define('BLOG_DB_PASS', 'CHANGE_ME');
}
unset($blogIsLocal);

// Public address of the site, used for canonical links, social previews and the blog sitemap.
define('BLOG_SITE_URL', 'https://www.rkchpatna.com/');

// Asked for once on admin/setup.php, so that only you can create the first admin account.
define('BLOG_SETUP_KEY', '530703a019aae84f');
