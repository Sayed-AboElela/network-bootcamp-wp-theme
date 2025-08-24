<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no"/>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

    <title><?php
        wp_title('|', true, 'right');
        bloginfo();
        ?></title>
    <script>
        var assets_url = "<?php echo get_stylesheet_directory_uri(); ?>";
        var ajaxurl = "<?php echo admin_url("admin-ajax.php") ?>";
    </script>
    <?php wp_head(); ?>
</head>

<body <?php body_class() ?>>
<!-- Load Active Header -->


<!-- Load Active Menu -->