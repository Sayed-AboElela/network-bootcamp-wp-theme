<?php /* Template Name:الافتراضي  */ ?>
<?php get_header(); ?>
    <!-- Start Page Content -->
    <section class="page-content">
        <?php while (have_posts()) : the_post(); ?>

            <div class="container">
                <h1 class="page-title fixall">
                    <?php echo get_the_title(); ?>
                </h1>
                <div class="single-course-img fixall">
                    <img src="<?php echo get_the_post_thumbnail_url(); ?>" class="img-fluid">
                </div>
            </div>
            <div class="page-rest">
                <div class="container">
                    <div class="food-desc">
                        <div class="desc-block">
                            <!--                            <h5 class="block-title fixall">-->
                            <!--                                عن النظام-->
                            <!--                            </h5>-->
                            <p class="block-p fixall">
                                <?php echo get_the_content(); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </section>
    <!-- End Page Content -->

<?php get_footer(); ?>