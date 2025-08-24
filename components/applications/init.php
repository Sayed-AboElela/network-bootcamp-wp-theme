<?php

foreach (glob(__DIR__ . '/helpers/*.php') as $file) {
    require $file;
}

add_action('init', function() {
    foreach (glob(__DIR__ . '/cpt/init.php') as $file) {
        require $file;
    }
}, 0);

add_action('cmb2_admin_init', function () {

    foreach (glob(__DIR__ . '/cpt/meta.php') as $file) {
        require $file;
    }
});

add_filter('single_template', function ($single_template) {
    global $post;
    if (file_exists(get_stylesheet_directory() . '/single-applications.php')) {
        return $single_template;
    }
    return ($post->post_type == "applications") ? __DIR__ . '/template/single.php' : $single_template;
});

add_filter('archive_template', function ($archive_template) {

    if (file_exists(get_stylesheet_directory() . '/archive-applications.php')) {
        return $archive_template;
    }
    return is_post_type_archive("applications") ? __DIR__ . '/template/archive.php' : $archive_template;
});

add_action('wp_enqueue_scripts', function () {
    if (is_post_type_archive('applications') || is_singular('applications')) {
        wp_enqueue_style('applications_css', get_component_css('applications', 'pattern_1', 'applications'));
        !is_rtl() ? wp_enqueue_style('applications_ar-en', get_component_css('applications', 'pattern_1', 'applications-ar')) : '';
        wp_enqueue_script('custom_applications', get_component_js('applications', 'pattern_1', 'applications'), array('jquery'), '', true);
    }
});





    