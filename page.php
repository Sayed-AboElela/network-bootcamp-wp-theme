<?php get_header(); ?>
<div class="single-page">
    <div class="container">
        <div class="row">
            <?php while (have_posts()) : the_post(); ?>
                <div class="col-md-9">
                    <h2 class="single-title"><?php echo get_the_title(); ?></h2>
                    <?php the_content(); ?>
                </div>
                <div class="col-md-3">
                    <div class="single-img">
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php echo get_the_title(); ?>">
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>
<?php get_footer(); ?>