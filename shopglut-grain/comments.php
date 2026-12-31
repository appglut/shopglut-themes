<?php
/**
 * Comments of a post.
 */

defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	return;
}
echo '<section id="comments" class="sgwt-comments">';
if ( have_comments() ) {
	echo '<h2>' . esc_html( get_comments_number_text() ) . '</h2><ol class="comment-list">';
	wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 40 ) );
	echo '</ol>';
	the_comments_pagination();
}
comment_form();
echo '</section>';
