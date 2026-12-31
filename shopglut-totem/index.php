<?php
/**
 * Posts, pages and archives.
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="sgwt-page">
	<?php
	if ( have_posts() ) {
		if ( is_archive() ) {
			the_archive_title( '<h1>', '</h1>' );
		} elseif ( is_search() ) {
			echo '<h1>' . esc_html( 'Search: ' . get_search_query() ) . '</h1>';
		}
		while ( have_posts() ) {
			the_post();
			echo '<article ';
			post_class();
			echo '>';
			if ( is_singular() ) {
				the_title( '<h1>', '</h1>' );
				the_post_thumbnail( 'large' );
				the_content();
				wp_link_pages();
				if ( is_single() && ( comments_open() || get_comments_number() ) ) {
					comments_template();
				}
			} else {
				the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' );
				the_excerpt();
			}
			echo '</article>';
		}
		the_posts_pagination();
	} else {
		echo '<h1>Nothing found</h1>';
		get_search_form();
	}
	?>
</div>
<?php
get_footer();
