<?php get_header(); ?>

<?php
$s = get_search_query();
$args = array(
    's' => $s
);
// The Query
$the_query = new WP_Query($args);
?>

<?php if (!is_front_page()) : ?>
    <div class="breadcrumb-sec">
        <div class="container">
            <?php theme_breadcrumbs(); ?>
        </div>
    </div>
<?php endif; ?>

    <div class="page-title">
        <div class="container">
            <h1><?php echo post_type_archive_title() ?></h1>
        </div>
    </div>

    <section class="product-page">
        <div class="container">
            <?php if ($the_query->have_posts()) : ?>
                <div class="products-grid">
                    <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
                        <?php $product_images = get_post_meta(get_the_ID(), 'product_images', true) ?>
                        <?php if (isset($product_images)): ?>
                            <div class="gird-item">
                                <div class="product-item">
                                    <div class="owl-carousel imgs-slider">
                                        <?php foreach ($product_images as $product_image): ?>
                                            <div class="item">
                                                <a href="<?php echo get_the_permalink(); ?>" class="product-img">
                                                    <img src="<?php echo $product_image; ?>" class="img-fluid"
                                                         alt="<?php echo get_the_title() ?>"/>
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <a href="<?php echo get_the_permalink(); ?>"
                                       class="product-name"><?php echo get_the_title() ?></a>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            <?php else: ?>
                <h2 style='color:#333333;margin-bottom: 25px;  text-align: center;'><?php echo __('No results Found') ?></h2>
            <?php endif; ?>

        </div>
    </section>
<?php get_footer(); ?>