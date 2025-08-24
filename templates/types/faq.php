<div class="panel faq-panel">
    <div class="faq-title">
        <a data-toggle="collapse" href="#faq-answer-<?php echo get_the_ID() ?>" data-parent="#faq-accordion">
            <?php echo get_the_title(); ?>
        </a>
    </div>
    <div class="faq-desc collapse " id="faq-answer-<?php echo get_the_ID() ?>">
        <p><?php echo get_the_content(); ?></p>
    </div>
</div>