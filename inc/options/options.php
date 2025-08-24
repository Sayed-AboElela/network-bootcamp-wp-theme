<?php

//theme_options_metabox
add_action('cmb2_admin_init', function () {

    $theme_options = new_cmb2_box(array(
        'id' => 'theme_options_id',
        'title' => "اعدادات الموقع",
        'object_types' => array('options-page'),
        'option_key' => 'theme_options_key'
    ));


    //contact_options
    $theme_contact_options = new_cmb2_box(array(
        'id' => 'theme_contact_options_page',
        'title' => "اعدادات الاتصال",
        'object_types' => array('options-page'),
        'option_key' => 'theme_contact_options_key',
        'parent_slug' => 'theme_options_key',
    ));

    $theme_contact_options->add_field(array(
        'name' => "المعلومات الاساسية",
        'type' => 'title',
        'id' => 'basic_contacts_title'
    ));


    $theme_contact_options->add_field(array(
        'name' => "البريد الالكتروني",
        'type' => 'text_email',
        'id' => 'email'
    ));


    $theme_contact_options->add_field(array(
        'name' => "الهاتف",
        'id' => 'phone',
        'type' => 'text',
    ));

    $theme_contact_options->add_field(array(
        'name' => "واتساب",
        'id' => 'whatsapp',
        'type' => 'text',
    ));


    $theme_contact_options->add_field(array(
        'name' => "العنوان",
        'type' => 'text',
        'id' => 'address_line1'
    ));
    $theme_contact_options->add_field(array(
        'name' => "العنوان الثاني",
        'type' => 'text',
        'id' => 'address_line2'
    ));

    $theme_contact_options->add_field(array(
        'name' => "الرابط",
        'type' => 'text_url',
        'id' => 'address_url'
    ));
    //Social Media
    $theme_contact_options->add_field(array(
        'name' => "وسائل التواصل الاجتماعي",
        'type' => 'title',
        'id' => 'social_links_title'
    ));
    //Facebook
    $theme_contact_options->add_field(array(
        'name' => "فيسبوك",
        'id' => 'facebook',
        'type' => 'text_url',
    ));

    $theme_contact_options->add_field(array(
        'name' => "انستغرام",
        'id' => 'instagram',
        'type' => 'text_url',
    ));

    //Twitter
    $theme_contact_options->add_field(array(
        'name' => "تويتر",
        'id' => 'twitter',
        'type' => 'text_url',
    ));

//	$theme_contact_options->add_field( array(
//		'name' => "يوتيوب",
//		'id'   => 'youtube',
//		'type' => 'text_url',
//	) );
////// Branches
///


});
