<div class="article-item">
    <a href="<?php echo get_the_permalink(); ?>" class="article-thumb">
        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php echo get_the_title(); ?>">
    </a>
    <div class="article-desc">
        <span class="article-date"><?php echo get_the_date(); ?></span>
        <a class="article-title"><?php echo get_the_title(); ?></a>
        <p class="article-content"><?php echo get_the_content(); ?></p>
    </div>
</div>