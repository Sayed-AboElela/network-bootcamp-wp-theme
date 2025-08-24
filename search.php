<?php get_header(); ?>

<?php

if (isset(CONFIG['active-search']) && !empty(CONFIG['active-search'])) :
    get_template_part('templates/search/' . CONFIG['active-search']);
endif;
?>
<?php get_footer(); ?>
