<?php

class saa_Walker_Comment extends Walker_Comment
{
	protected function comment($comment, $depth, $args)
	{
		if ('div' == $args['style']) {
			$tag       = 'div';
			$add_below = 'comment';
		} else {
			$tag       = 'li';
			$add_below = 'div-comment';
		}
?>

		<<?php echo $tag; ?> <?php
								$user_avatar = get_user_meta($comment->user_id, 'wp_user_avatar', true);
								comment_class($this->has_children ? 'parent' : '', $comment); ?> id="comment-<?php comment_ID(); ?>">
			<?php if ('div' != $args['style']) : ?>
				<?php endif; ?>
				<div class="comment-author vcard comment-avatar">
					<?php

					if ($user_avatar) {
						echo "<img class='avatar avatar-56 photo' src='" .get_img_file('avatar.png') . "' />";
					} else {
						echo "<img class='avatar avatar-56 photo' src='" .get_img_file('avatar.png') . "' />";
					}
					?>


				</div>
				<div class="comment-meta commentmetadata comment-content">
					<?php
					/* translators: %s: comment author link */
					printf(sprintf('<h3 class="fn">%s</h3>', get_comment_author_link($comment)));
					?>

			
				<?php if ('0' == $comment->comment_approved) : ?>
					<em class="comment-awaiting-moderation"><?php _e('Your comment is awaiting moderation.') ?></em>
					<br />
				<?php endif; ?>


				<?php comment_text($comment, array_merge($args, array(
					'add_below' => $add_below,
					'depth'     => $depth,
					'max_depth' => $args['max_depth']
				))); ?>
				<span>
					<?php
					/* translators: 1: comment date, 2: comment time */
					printf(__('%1$s at %2$s'), get_comment_date('', $comment), get_comment_time());
					?></span>
					<?php edit_comment_link(__('(Edit)'), '&nbsp;&nbsp;', '');			?>
				<?php
				comment_reply_link(array_merge($args, array(
					'add_below' => $add_below,
					'depth'     => $depth,
					'max_depth' => $args['max_depth'],
					'before'    => '<div class="reply">',
					'after'     => '</div>'
				)));
				?>

				<?php if ('div' != $args['style']) : ?>
				</div>
			<?php endif; ?>
	<?php
	}
}

/**
 * The template for displaying comments
 *
 * The area of the page that contains both current comments
 * and the comment form.
 *
 * @package WordPress
 * @subpackage Twenty_Fifteen
 * @since Twenty Fifteen 1.0
 */
/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if (post_password_required()) {
	return;
}
	?>

	<div id="comments" class="comments-area">

		<?php if (have_comments()) : ?>
			<h2 class="comments-title">
				<?php
				$comments_number = get_comments_number();
				if ('1' === $comments_number) {
					/* translators: %s: post title */
					printf(_x('One thought on &ldquo;%s&rdquo;', 'comments title', 'twentyfifteen'), get_the_title());
				} else {
					printf(
						/* translators: 1: number of comments, 2: post title */
						_nx(
							'%1$s comment ',
							'%1$s comments ',
							$comments_number,
							'comments title',
							THEME_ID
						),
						number_format_i18n($comments_number),
						get_the_title()
					);
				}
				?>
			</h2>


			<ol class="comment-list">
				<?php
				wp_list_comments(array(
					'walker'      => new saa_Walker_Comment,
					'style'       => 'li',
					'short_ping'  => true,
					'avatar_size' => 56,
				));
				?>
			</ol><!-- .comment-list -->


		<?php endif; // have_comments() 
		?>

		<?php
		// If comments are closed and there are comments, let's leave a little note, shall we?
		if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) :
		?>
			<p class="no-comments"><?php _e('Comments are closed.', 'twentyfifteen'); ?></p>
		<?php endif; ?>

		<?php comment_form(array(
			'comment_notes_after'  => '',
			'logged_in_as'         => '',
			'url'         => ''
		)); ?>

	</div><!-- .comments-area -->