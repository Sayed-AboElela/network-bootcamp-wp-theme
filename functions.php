<?php

session_start();
define('CONFIG', require __DIR__ . '/inc/config/config.php');
if (!current_user_can('manage_options')) {
    add_filter('show_admin_bar', '__return_false');
}
$required_files = [
    '/inc/lib/cmb2/init.php',
    '/inc/lib/vendor/autoload.php',
    '/inc/options/options.php',
    // '/inc/options/about-meta.php',
    // '/inc/options/export-meta.php',
    '/inc/hooks/hooks.php',
    '/inc/hooks/functions.php',
    '/inc/config/custom_comments.php',
    '/inc/config/helpers.php',
    '/components/init.php',
];


foreach ($required_files as $required_file) {
    require_once __DIR__ . $required_file;
}

add_theme_support('menus');
add_theme_support('post-thumbnails');
