<?php

register_post_type(
    'applications',
    array(
        'labels' => array(
            'name' => 'تقديم الكورس',
            'singular_name' => 'تقديم الكورس'
        ),
        'public' => true,
        'has_archive' => false,
        'supports' => array('title')
    )
);
