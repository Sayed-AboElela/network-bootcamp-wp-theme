<?php
function theme_enqueue_scripts()
{
    wp_enqueue_style('landing-page-main-css', get_stylesheet_directory_uri() . '/assets/css/main.css');
    wp_enqueue_script('jquery-min', get_stylesheet_directory_uri() . '/assets/js/jquery.min.js', array('jquery'), null, true);
    wp_enqueue_script('jquery-validate', get_stylesheet_directory_uri() . '/assets/js/jquery.validate.min.js', array('jquery'), null, true);
    wp_enqueue_script('additional-methods', get_stylesheet_directory_uri() . '/assets/js/additional-methods.min.js', array('jquery', 'jquery-validate'), null, true);
    wp_enqueue_script('custom-validation', get_stylesheet_directory_uri() . '/assets/js/customValidation.js', array('jquery', 'jquery-validate'), null, true);
    wp_enqueue_script('custom-js', get_stylesheet_directory_uri() . '/assets/js/custom.js', array('jquery'), null, true);
}


function save_data_post($data, $post_type)
{
    if (!isset($data['data'])) {
        return;
    }

    $serialized_data = $data['data'];
    $unserialize_data = array();

    parse_str($serialized_data, $unserialize_data);

    if (empty($unserialize_data['name'])) {
        return;
    }

    $post_args = array(
        'post_title'  => sanitize_text_field($unserialize_data['name']),
        'post_type'   => $post_type,
        'post_status' => 'publish',
        'meta_input'  => array(),
    );

    foreach ($unserialize_data as $key => $value) {
        if ($key === 'email') {
            $post_args['meta_input'][$key] = sanitize_email($value);
        } else {
            $post_args['meta_input'][$key] = sanitize_text_field($value);
        }
    }

    wp_insert_post($post_args);
}

function applications()
{
    save_data_post($_POST, 'applications');

    $body = json_encode([
        "name"        => $_POST['name'],
        "email"       => $_POST['email'],
        "education"   => $_POST['education'],
        "phoneNumber" => $_POST['phone'],
        "appointment" => $_POST['time'],
        "typeCourse"  => $_POST['mode'],
    ], JSON_UNESCAPED_UNICODE);

    $response = wp_remote_post("https://bootcamp.abadnet.com/api/Camps/register-Network-camp", [
        'headers' => [
            'Content-Type' => 'application/json',
            'Content-Length' => strlen($body),
        ],
        'body'    => $body,
        'timeout' => 20,
        'method'  => 'POST',
    ]);
    $redirect_url = '';

    if (is_wp_error($response)) {
        error_log("Error sending data to external API: " . $response->get_error_message());
    } else {
        $body = wp_remote_retrieve_body($response);
        $result = json_decode($body, true);

        if (isset($result['redirectUrl'])) {
            $redirect_url = esc_url_raw($result['redirectUrl']);
        }

        error_log("API Response: " . $body);
    }

    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'redirect_url' => $redirect_url,
    ]);

    wp_die();
}

add_action('wp_ajax_applications', 'applications');
add_action('wp_ajax_nopriv_applications', 'applications');

add_action('admin_menu', 'network_bootcamp_add_export_page');
function network_bootcamp_add_export_page()
{
    add_management_page(
        'تصدير بيانات الطلبات',
        'تصدير بيانات الطلبات',
        'manage_options',
        'network-bootcamp-export-applications',
        'network_bootcamp_export_applications_page_content'
    );
}

function network_bootcamp_export_applications_page_content()
{
?>
    <div class="wrap">
        <h1>تصدير بيانات الطلبات</h1>
        <p>اضغط على زر التصدير لتصدير جميع بيانات الطلبات إلى ملف CSV.</p>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="export_applications_data_csv">
            <?php wp_nonce_field('export_applications_nonce', 'network_bootcamp_export_nonce'); ?>
            <input type="submit" class="button button-primary" value="تصدير">
        </form>

    </div>
<?php
}

add_action('admin_post_export_applications_data_csv', 'network_bootcamp_export_applications_data_to_csv');
add_action('admin_post_nopriv_export_applications_data_csv', 'network_bootcamp_export_applications_data_to_csv');

function network_bootcamp_export_applications_data_to_csv()
{
    if (! isset($_POST['network_bootcamp_export_nonce']) || ! wp_verify_nonce($_POST['network_bootcamp_export_nonce'], 'export_applications_nonce')) {
        wp_die('Security check failed. Nonce verification failed.');
    }

    $filename = 'applications_data_' . date('Y-m-d') . '.csv';

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');

    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
    $headers = array(
        'ID',
        'الاسم بالكامل',
        'البريد الالكتروني',
        'المؤهل العلمي',
        'رقم الجوال',
        'حضور الدورة (أونلاين/حضوري)',
        'موعد الدورة',
        'تاريخ الطلب'
    );
    fputcsv($output, $headers);

    $args = array(
        'post_type'      => 'applications',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'order'          => 'DESC',
        'orderby'        => 'date'
    );
    $applications_query = new WP_Query($args);

    if ($applications_query->have_posts()) {
        while ($applications_query->have_posts()) {
            $applications_query->the_post();
            global $post;

            $post_id    = get_the_ID();
            $post_title = get_the_title();

            $email     = get_post_meta($post_id, 'email', true);
            $education = get_post_meta($post_id, 'education', true);
            $phone = get_post_meta($post_id, 'phone', true);
            $mode      = get_post_meta($post_id, 'mode', true);
            $time      = get_post_meta($post_id, 'time', true);

            $submission_date = get_the_date('Y-m-d H:i:s');

            $row = array(
                $post_id,
                $post_title,
                $email,
                $education,
                $phone,
                $mode,
                $time,
                $submission_date
            );
            fputcsv($output, $row);
        }
        wp_reset_postdata();
    }

    fclose($output);
    die;
}
