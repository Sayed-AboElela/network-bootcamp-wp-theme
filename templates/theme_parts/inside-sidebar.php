<div class="help-section">
    <p class="help-section-title">كيف يمكننا مساعدتك ؟</p>
    <p class="help-section-desc">سواء كان لديك سؤال حول الميزات أو التجارب أو الأسعار أو تحتاج إلى
        عرض توضيحي أو أي شيء آخر ،
        فإن فريقنا جاهز للإجابة على جميع أسئلتك</p>
    <a href="<?php echo home_url('اتصل بنا'); ?>" class="help-section-btn fixall">اتصل بنا</a>
</div>
<?php
$args = array(
    'post_type' => 'courses',
    'numberposts' => 1
);
$recent_course = wp_get_recent_posts($args, OBJECT);
?>
<div class="help-section recent-course-section">
    <p class="help-section-title">احدث الكورسات</p>
    <!--    <img src="--><?php //echo get_img_file('about2.png'); ?><!--">-->
    <img src="<?php echo get_the_post_thumbnail_url($recent_course[0]->ID) ?>">
    <p class="help-course-title"><?php echo get_the_title($recent_course[0]->ID) ?></p>
    <a href="<?php echo get_the_permalink($recent_course[0]->ID); ?>" class="help-section-btn fixall">احصل عليه الان</a>
</div>