<div class="col-md-3">
    <a href="<?php echo get_the_permalink(); ?>" class="service-item">
        <div class="service-icon">
            <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php echo get_the_title(); ?>">
        </div>
        <h3 class="service-name"><?php echo get_the_title(); ?></h3>
    </a>
</div>