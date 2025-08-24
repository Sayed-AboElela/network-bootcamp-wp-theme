<?php

remove_action('shutdown', 'wp_ob_end_flush_all', 1);

add_action('wp_enqueue_scripts', 'theme_enqueue_scripts');

define("THEME_ID", 'network-bootcamp');
// $forms_list = [
//     'register',
//     'login',
// ];


foreach ($forms_list as $one) {
    add_action('admin_post_nopriv_' . $one, 'network_bootcamp_' . $one);
    add_action('admin_post_' . $one, 'network_bootcamp_' . $one);
}
//add_action('init', 'fitz_logout');
//add_action('user_register', 'auto_login_new_user');
