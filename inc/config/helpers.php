<?php

function v_print($expression)
{
    echo '<pre dir="ltr">';
    print_r($expression);
    echo '</pre>';
    die;
}

function header_loader()
{
    if (isset(CONFIG['active-header']) && !empty(CONFIG['active-header'])) :
        get_template_part('templates/headers/' . CONFIG['active-header']);
    endif;
}

function get_contact_option($option)
{
    return cmb2_get_option('theme_contact_options_key', $option, true);
}

function get_branches_option($option)
{
    return cmb2_get_option('theme_branches_options_key', $option, true);
}

function get_home_option($option)
{
    return cmb2_get_option('theme_home_options_key', $option, true);
}

function custom_theme_option($option)
{
    return cmb2_get_option('theme_options_key', $option, true);
}

function header_page_loader()
{
    if (isset(CONFIG['active-header-page']) && !empty(CONFIG['active-header-page'])) :
        get_template_part('templates/headers/' . CONFIG['active-header-page']);
    endif;
}

function footer_loader()
{
    if (isset(CONFIG['active-footer']) && !empty(CONFIG['active-footer'])) :
        get_template_part('templates/footers/' . CONFIG['active-footer']);
    endif;
}

function menu_loader()
{
    if (isset(CONFIG['active-menu']) && !empty(CONFIG['active-menu'])) :
        get_template_part('templates/menus/' . CONFIG['active-menu']);
    endif;
}

function get_css_file($file)
{
    return get_template_directory_uri() . '/assets/css/' . $file . '.css';
}

function get_js_file($file)
{
    return get_template_directory_uri() . '/assets/js/' . $file . '.js';
}

function get_img_file($file)
{
    return get_template_directory_uri() . '/assets/images/' . $file;
}

function theme_admin_post_form_start($action, $class = '', $id = '')
{
    ?>
<form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" id="<?php echo $id ?>"
      class="<?php echo $class ?>" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?php echo $action ?>">
    <?php
}

function theme_admin_post_form_end()
{
    echo '</form>';
}

function theme_languages_list($class = '')
{
    $languages = icl_get_languages('skip_missing=0&orderby=code');
    if (!empty($languages)) {
        foreach ($languages as $l) {
            if (!$l['active']) {
                $code = ($l['language_code'] == 'ar') ? 'العربية' : 'English';
                echo "<a class='" . $class . "' href='" . $l['url'] . "'>" . $code . "</a>";
            }
        }
    }
}

function theme_languages_list_mobile($class = '')
{
    $languages = icl_get_languages('skip_missing=0&orderby=code');
    if (!empty($languages)) {
        foreach ($languages as $l) {
            if (!$l['active']) {
                $code = ($l['code'] == 'ar') ? 'العربية' : 'English';
                $flag = ($l['code'] == 'ar') ? 'flag-2.png' : 'flag-1.png';
                echo "<a class='" . $class . "' href='" . $l['url'] . "'><img src='" . get_img_file($flag) . "' />" . $code . "</a>";
            }
        }
    }
}

function custom_pagination($post_type_loop)
{
    $max_num_pages = $post_type_loop->max_num_pages;
    $big = 999999999;
    $next_text = is_rtl() ? 'left' : 'right';
    $prev_text = is_rtl() ? 'right' : 'left';
    $pages = paginate_links(array(
        'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format' => '?page=%#%',
        'current' => max(1, get_query_var('paged')),
        'total' => $max_num_pages,
        //            'prev_next' => false,
        'type' => 'array',
        //            'prev_next' => TRUE,
        'prev_text' => '<i class="fas fa-chevron-' . $prev_text . '"></i>',
        'next_text' => '<i class="fas fa-chevron-' . $next_text . '"></i>',
    ));
    if (is_array($pages)) {
        $current_page = (get_query_var('paged') == 0) ? 1 : get_query_var('paged');
        echo '<ul class="pagination-pg list-unstyled">';
        foreach ($pages as $i => $page) {
            if ($current_page == 1 && $i == 0) {
                echo "<li class='active'>$page</li>";
            } else {
                if ($current_page != 1 && $current_page == $i) {
                    echo "<li class='active'>$page</li>";
                } else {
                    echo "<li>$page</li>";
                }
            }
        }
        echo '</ul>';
    }
}

function custom_send_email($email, $subject, $link)
{
    $to = $email;
    $subject = $subject;
    $body = "";
    $body .= "<html><body style='text-align: center'>";
    $body .= "<div style='margin-bottom: 15px;width:100%;text-align: center'><img style='width: 40%;' src='" . get_img_file('logo.png') . "'' alt='Fitz Training Center Logo'/></div>";
    $body .= "<h2  style='text-align: center'>تم تفعيل الاشتراك بنجاح يمكنمك الدخول من ه</h2>";
    $body .= "<p style='text-align: center'>
                    <a style='text-decoration:underline;color:#00aa00;' href='" . $link . "'>هنا</a>
                        الآن لمتابعة حسابك
                      </p>";
    $body .= "</body></html>";
    $headers = array('Content-Type: text/html; charset=UTF-8');

    wp_mail($to, $subject, $body, $headers);
}


function fitz_send_mail_reset($mail_to, $_subject, $link)
{
    $_site_url = site_url();
    $to = $mail_to;
    $subject = $_subject;
    $body = "";
    $body .= "<html><body style='text-align: center'>";
    $body .= "<div style='margin-bottom: 15px;width:100%;text-align: center'><img style='width: 40%;' src='" . get_img_file('logo.png') . "'' alt='Fitz Training Center Logo'/></div>";
    $body .= "<h2  style='text-align: center'>استعادة كلمة مرورك في مركز تدريب فيتز</h2>";
    $body .= "<p style='text-align: center'>
                    <a style='text-decoration:underline;color:#00aa00;' href='" . $link . "'>هنا</a>
                      لكتابة كلمة مرور جديدة
                      </p>";
    $body .= "</body></html>";
    $headers = array('Content-Type: text/html; charset=UTF-8');
    return wp_mail($to, $subject, $body, $headers);
}


function theme_breadcrumbs()
{
    $separator = '&gt;';
    $breadcrums_class = 'breadcrumb-list list-unstyled';
    $anchor_class = '';
    $home_title = __('Home', THEME_ID);


    global $post, $wp_query;

    if (!is_front_page()) {

        echo '<ul ' . ' class="' . $breadcrums_class . '">';

        echo '<li class="item-home"><a class="bread-link bread-home ' . $anchor_class . ' " href="' . get_home_url() . '" title="' . $home_title . '">' . __($home_title) . '</a></li>';

        if (is_archive() && !is_tax() && !is_category() && !is_tag()) {

            echo '<li class="item-current item-archive"><span class="bread-current aFixx bread-archive">' . post_type_archive_title('', false) . '</span></li>';
        } else if (is_archive() && is_tax() && !is_category() && !is_tag()) {

            $post_type = get_post_type();

//var_dump($post_type);
            if ($post_type != 'post' && $post_type) {

                $post_type_object = get_post_type_object($post_type);
                $post_type_archive = get_post_type_archive_link($post_type);
                echo '<li class="item-cat item-custom-post-type-' . $post_type . '"><a class="bread-cat  ' . $anchor_class . ' bread-custom-post-type-' . $post_type . '" href="' . $post_type_archive . '" title="' . $post_type_object->labels->name . '">' . $post_type_object->labels->name . '</a></li>';
            }

            $custom_tax_name = get_queried_object()->name;
            echo '<li class="item-current item-archive"><span class="bread-current aFixx bread-archive">' . $custom_tax_name . '</span></li>';
        } else if (is_single()) {

            $post_type = get_post_type();

            if ($post_type != 'post') {

                $post_type_object = get_post_type_object($post_type);
                $post_type_archive = get_post_type_archive_link($post_type);

                echo '<li class="item-cat item-custom-post-type-' . $post_type . '"><a class="bread-cat ' . $anchor_class . '  bread-custom-post-type-' . $post_type . '" href="' . $post_type_archive . '" title="' . $post_type_object->labels->name . '">' . $post_type_object->labels->name . '</a></li>';
            }

            $category = get_the_category();

            if (!empty($category)) {

                $last_category = end(array_values($category));

                $get_cat_parents = rtrim(get_category_parents($last_category->term_id, true, ','), ',');
                $cat_parents = explode(',', $get_cat_parents);

                $cat_display = '';
                foreach ($cat_parents as $parents) {
                    $cat_display .= '<li class="item-cat">' . $parents . '</li>';
                    $cat_display .= '<li class="separator"> ' . $separator . ' </li>';
                }
            }

            //			$taxonomy_exists = taxonomy_exists($custom_taxonomy);
            if (empty($last_category) && !empty($custom_taxonomy)) {

                $taxonomy_terms = get_the_terms($post->ID, $custom_taxonomy);
                $cat_id = $taxonomy_terms[0]->term_id;
                $cat_nicename = $taxonomy_terms[0]->slug;
                $cat_link = get_term_link($taxonomy_terms[0]->term_id, $custom_taxonomy);
                $cat_name = $taxonomy_terms[0]->name;
            }

            if (!empty($last_category)) {
                echo $cat_display;
                echo '<li class="item-current item-' . $post->ID . '"><span class="bread-current aFixx bread-' . $post->ID . '" title="' . get_the_title() . '">' . get_the_title() . '</span></li>';
            } else if (!empty($cat_id)) {

                echo '<li class="item-cat item-cat-' . $cat_id . ' item-cat-' . $cat_nicename . '"><a class="bread-cat  ' . $anchor_class . '  bread-cat-' . $cat_id . ' bread-cat-' . $cat_nicename . '" href="' . $cat_link . '" title="' . $cat_name . '">' . $cat_name . '</a></li>';
                echo '<li class="separator"> ' . $separator . ' </li>';
                echo '<li class="item-current item-' . $post->ID . '"><span class="bread-current aFixx bread-' . $post->ID . '" title="' . get_the_title() . '">' . get_the_title() . '</span></li>';
            } else {

                echo '<li class="item-current item-' . $post->ID . '"><span class="bread-current aFixx bread-' . $post->ID . '" title="' . get_the_title() . '">' . get_the_title() . '</span></li>';
            }
        } else if (is_category()) {

            echo '<li class="item-current item-cat"><span class="bread-current aFixx bread-cat">' . single_cat_title('', false) . '</span></li>';
        } else if (is_page()) {

            if ($post->post_parent) {

                $anc = get_post_ancestors($post->ID);

                $anc = array_reverse($anc);

                if (!isset($parents)) {
                    $parents = null;
                }
                foreach ($anc as $ancestor) {
                    $parents .= '<li class="item-parent item-parent-' . $ancestor . '"><a class="bread-parent  ' . $anchor_class . '  bread-parent-' . $ancestor . '" href="' . get_permalink($ancestor) . '" title="' . get_the_title($ancestor) . '">' . get_the_title($ancestor) . '</a></li>';
                    $parents .= '';
                }

                echo $parents;

                echo '<li class="item-current item-' . $post->ID . '"><span title="' . get_the_title() . '"> ' . get_the_title() . '</span></li>';
            } else {

                echo '<li class="item-current item-' . $post->ID . '"><span class="bread-current aFixx bread-' . $post->ID . '"> ' . get_the_title() . '</span></li>';
            }
        } else if (is_tag()) {

            $term_id = get_query_var('tag_id');
            $taxonomy = 'post_tag';
            $args = 'include=' . $term_id;
            $terms = get_terms($taxonomy, $args);
            $get_term_id = $terms[0]->term_id;
            $get_term_slug = $terms[0]->slug;
            $get_term_name = $terms[0]->name;

            echo '<li class="item-current item-tag-' . $get_term_id . ' item-tag-' . $get_term_slug . '"><span class="bread-current aFixx bread-tag-' . $get_term_id . ' bread-tag-' . $get_term_slug . '">' . $get_term_name . '</span></li>';
        } elseif (is_day()) {


            echo '<li class="item-year item-year-' . get_the_time('Y') . '"><a class="bread-year  ' . $anchor_class . '  bread-year-' . get_the_time('Y') . '" href="' . get_year_link(get_the_time('Y')) . '" title="' . get_the_time('Y') . '">' . get_the_time('Y') . ' Archives</a></li>';
            echo '<li class="separator separator-' . get_the_time('Y') . '"> ' . $separator . ' </li>';

            echo '<li class="item-month item-month-' . get_the_time('m') . '"><a class="bread-month  ' . $anchor_class . '  bread-month-' . get_the_time('m') . '" href="' . get_month_link(get_the_time('Y'), get_the_time('m')) . '" title="' . get_the_time('M') . '">' . get_the_time('M') . ' Archives</a></li>';
            echo '<li class="separator separator-' . get_the_time('m') . '"> ' . $separator . ' </li>';

            echo '<li class="item-current item-' . get_the_time('j') . '"><span class="bread-current aFixx bread-' . get_the_time('j') . '"> ' . get_the_time('jS') . ' ' . get_the_time('M') . ' Archives</span></li>';
        } else if (is_month()) {

            echo '<li class="item-year item-year-' . get_the_time('Y') . '"><a class="bread-year  ' . $anchor_class . '  bread-year-' . get_the_time('Y') . '" href="' . get_year_link(get_the_time('Y')) . '" title="' . get_the_time('Y') . '">' . get_the_time('Y') . ' Archives</a></li>';
            echo '<li class="separator separator-' . get_the_time('Y') . '"> ' . $separator . ' </li>';

            echo '<li class="item-month item-month-' . get_the_time('m') . '"><span class="bread-month aFixx bread-month-' . get_the_time('m') . '" title="' . get_the_time('M') . '">' . get_the_time('M') . ' Archives</span></li>';
        } else if (is_year()) {

            echo '<li class="item-current item-current-' . get_the_time('Y') . '"><span class="bread-current aFixx bread-current-' . get_the_time('Y') . '" title="' . get_the_time('Y') . '">' . get_the_time('Y') . ' Archives</span></li>';
        } else if (is_author()) {


            global $author;
            $userdata = get_userdata($author);

            echo '<li class="item-current item-current-' . $userdata->user_nicename . '"><span class="bread-current aFixx bread-current-' . $userdata->user_nicename . '" title="' . $userdata->display_name . '">' . 'Author: ' . $userdata->display_name . '</span></li>';
        } else if (get_query_var('paged')) {

            echo '<li class="item-current item-current-' . get_query_var('paged') . '"><span class="bread-current aFixx bread-current-' . get_query_var('paged') . '" title="Page ' . get_query_var('paged') . '">' . __('Page', THEME_ID) . ' ' . get_query_var('paged') . '</span></li>';
        } else if (is_search()) {

            echo '<li class="item-current item-current-' . get_search_query() . '"><span class="bread-current aFixx bread-current-' . get_search_query() . '" title="Search results for: ' . get_search_query() . '">' . __('Search results for: ', THEME_ID) . get_search_query() . ' </span ></li > ';
        } elseif (is_404()) {

            echo '<li > ' . 'Error 404' . ' </li > ';
        }

        echo '</ul > ';
    }
}

//    function profile_links($items, $args) {
//        $current_user = wp_get_current_user();
//        $is_in_role = is_user_logged_in();
//        if ($is_in_role && $args->menu->slug == 'header-menu-arabic') {
//            $homelink = '<li class=""><a href="'
//                    . site_url('/talent-register/') . '">'
//                    . __('Your Talent', THEME_ID) . '</a></li>';
//
//            $items = $items . $homelink;
//        }
//        if (!is_user_logged_in() && $args->menu->slug == 'header-menu-arabic') {
//            $homelink = '';
//            $items = $items . $homelink;
//        }
//
//        return $items;
//    }
