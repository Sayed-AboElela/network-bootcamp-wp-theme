<?php

// Customized the comment form fields ( not the comment text area )
// Customized the comment form fields ( not the comment text area )
add_filter('comment_form_default_fields', 'my_comment_form_args');

// Customizes the text area - you have to do this here, rather than in comment_form_default_fields
add_filter('comment_form_field_comment', 'my_comment_form_field_comment');

// Customized the comment notes above the form fields
add_filter('comment_form_defaults', 'my_comment_form_defaults');

// Customize the comments title
add_filter('comment_form_defaults', 'my_comment_form_title');

// Show the comments count in the comments title ( Genesis Child Theme )
add_filter('genesis_title_comments', 'sp_genesis_title_comments');

/**
 * Customize the text prior to the comment form fields
 *
 * @param  array $defaults
 *
 * @return $defaults
 */
function my_comment_form_defaults($defaults)
{

    $defaults['comment_notes_before'] = '<p class="comment-notes">' . __('Your email address will not be published - Fields marked with a (*) are mandatory', THEME_ID) . '</p>';

    return $defaults;
}

/**
 * Customize the Comments form title
 *
 * @param array $args
 *
 * @return $args
 */
function my_comment_form_title($defaults)
{

    $defaults['title_reply'] = __('Leave a comment', THEME_ID);

    return $defaults;
}

/**
 * Modify the comment form input fields
 *
 * @param  $args http://codex.wordpress.org/Function_Reference/comment_form
 * $args['author']
 * $args['email']
 * $args['url']
 *
 * @return $args
 */
function my_comment_form_args($args)
{
    //	$args['author'] = '<div class="name comenter_name"><span class="input_label">' . __( 'Name', THEME_ID ) . '<span>*</span></span><input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="40" tabindex="1" aria-required="true"   required /><!-- .comment-form-author .form-section --></div>';
    //	$args['email']  = '<div class="email"><span class="input_label">' . __( 'Email', THEME_ID ) . '<span>*</span></span><input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="40" tabindex="2" aria-required="true"   required /><!-- .comment-form-email .form-section --></div>';


    return $args;
}

/**
 * Customize the comment form comment field
 *
 * @param  string $field
 *
 * @return string
 */
function my_comment_form_field_comment($field)
{

    $field = '<div class="infoInpts"><div class="postInput"><span class="input_label">' . __('Comment', THEME_ID) . '<span>*</span></span><textarea id="comment" name="comment" cols="45" rows="8" tabindex="4"  aria-required="true"></textarea></div></div>';

    return $field;
}

add_filter('comment_form_fields', function ($comment_fields) {
    $newcomment_fields = [];
    // $newcomment_fields['author'] = $comment_fields['author'];
    // $newcomment_fields['email'] = $comment_fields['email'];
    $newcomment_fields['infoInpts'] = '<div class="infoInpts">' . $comment_fields["author"] . $comment_fields["email"] . '</div>';
    $newcomment_fields['comment'] = '<div class="infoInpts">' . $comment_fields['comment'] . '</div>';


    return $newcomment_fields;

    // unset($comment_fields['name']);
    // return $comment_fields;
});

/**
 * Show how many comments there are in the commments title
 * @return string $title
 */
function sp_genesis_title_comments()
{

    global $post;
    $comment_count = wp_count_comments($post->ID)->approved;
    $title = '<p class="comments_title"><b>' . __('Comments', THEME_ID) . ' (' . $comment_count . ')</b></p>';

    return $title;
}

function wpsites_change_comment_form_submit_label($arg)
{
    $arg['label_submit'] = __('post comment', THEME_ID);
    return $arg;
}

add_filter('comment_form_defaults', 'wpsites_change_comment_form_submit_label');

function mytheme_comment($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment; ?>
    <li <?php comment_class(''); ?> id="li-comment-<?php comment_ID() ?>">
        <div id="comment-<?php comment_ID(); ?>">
            <div class="comment-author vcard">
                <?php echo get_avatar($comment, $size = '48', $default = '<path_to_url>'); ?>

                <?php printf(__('<cite class="fn">%s</cite> <span class="says">says:</span>'), get_comment_author_link()) ?>
            </div>
            <?php if ($comment->comment_approved == '0') : ?>
                <em><?php _e('Your comment is awaiting moderation.') ?></em>
                <br />
            <?php endif; ?>

            <div class="comment-meta commentmetadata">
                <a href="<?php echo htmlspecialchars(get_comment_link($comment->comment_ID)) ?>">
                    <?php printf(__('%1$s at %2$s'), get_comment_date(),  get_comment_time()) ?>
                </a>
                <?php edit_comment_link(__('(Edit)'), '  ', '') ?>
            </div>

            <?php comment_text() ?>

            <div class="reply">
                <?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?>
            </div>
        </div>
    <?php
}
