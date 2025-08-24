<div class="news-item">
    <div class="news-date"><span><?php echo get_the_date('j'); ?></span><?php echo get_the_date('F'); ?></div>
    <div class="news-content">
        <a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?>ً</a>
        <p><?php echo wp_strip_all_tags(get_the_content()); ?></p>
    </div>
</div>