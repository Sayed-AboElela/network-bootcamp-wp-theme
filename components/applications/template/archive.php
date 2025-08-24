<?php get_header(); ?>
<!-- Strt Our clients-->
<?php
$clients_args = array(
    'post_type' => 'clients',
    'post_status' => 'publish',
    'posts_per_page' => -1,
);
$clients = new WP_Query($clients_args);
?>
<div class="clients m-0">
    <div class="inner ">
        <div class="container">
            <div class="title">
                <h2><?php echo __('Clients Honored to Serve Them', THEME_ID); ?></h2>
                <p><?php echo __('We were honored to serve many governmental institutions, private institutions, companies, hotels, palaces and hospitals', THEME_ID); ?></p>
            </div>
            <div class="row">
                <?php while ($clients->have_posts()) : $clients->the_post(); ?>
                    <div class="col-md-3 ">
                        <div class="client-img">
                            <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php echo get_the_title(); ?>" />
                        </div>
                    </div>
                <?php
                endwhile;
                wp_reset_query();
                ?>
                <?php custom_pagination($clients) ?>
            </div>
        </div>
    </div>
</div>
<!-- End Of Our clients-->
<?php get_footer(); ?>