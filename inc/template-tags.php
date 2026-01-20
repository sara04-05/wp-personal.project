<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package Medical_Clinic_Theme
 */

if ( ! function_exists( 'medical_clinic_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function medical_clinic_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = sprintf(
			/* translators: %s: post date. */
			esc_html_x( 'Posted on %s', 'post date', 'medical-clinic' ),
			'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
		);

		echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'medical_clinic_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function medical_clinic_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html_x( 'by %s', 'post author', 'medical-clinic' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'medical_clinic_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function medical_clinic_entry_footer() {
		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$categories_list = get_the_category_list( esc_html__( ', ', 'medical-clinic' ) );
			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'medical-clinic' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'medical-clinic' ) );
			if ( $tags_list ) {
				/* translators: 1: list of tags. */
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'medical-clinic' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				sprintf(
					wp_kses(
						/* translators: %s: post title */
						__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'medical-clinic' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				)
			);
			echo '</span>';
		}
	}
endif;

if ( ! function_exists( 'medical_clinic_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function medical_clinic_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) :
			?>

			<div class="post-thumbnail">
				<?php the_post_thumbnail(); ?>
			</div><!-- .post-thumbnail -->

		<?php else : ?>

			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
					the_post_thumbnail(
						'post-thumbnail',
						array(
							'alt' => the_title_attribute(
								array(
									'echo' => false,
								)
							),
						)
					);
				?>
			</a>

			<?php
		endif; // End is_singular().
	}
endif;

if ( ! function_exists( 'wp_body_open' ) ) :
	/**
	 * Shim for sites older than 5.2.
	 *
	 * @link https://core.trac.wordpress.org/ticket/12563
	 */
	function wp_body_open() {
		do_action( 'wp_body_open' );
	}
endif;

/**
 * Medical Clinic specific template tags
 */

/**
 * Display clinic hours
 */
function medical_clinic_display_clinic_hours() {
	$hours = medical_clinic_get_clinic_hours();
	if (!empty($hours) && is_array($hours)) {
		echo '<ul class="clinic-hours">';
		foreach ($hours as $day => $time) {
			echo '<li><strong>' . esc_html($day) . ':</strong> ' . esc_html($time) . '</li>';
		}
		echo '</ul>';
	}
}

/**
 * Get emergency contact information
 */
function medical_clinic_emergency_contact() {
	$phone = get_theme_mod('clinic_emergency_phone', '(555) 911-0000');
	return '<a href="tel:' . esc_attr($phone) . '" class="emergency-contact">' . esc_html($phone) . '</a>';
}

/**
 * Display social sharing buttons for posts
 */
function medical_clinic_social_share() {
	if (!is_single()) return;

	$url = urlencode(get_permalink());
	$title = urlencode(get_the_title());
	$thumbnail = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');

	$share_links = array(
		'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $url,
		'twitter' => 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title,
		'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url,
		'whatsapp' => 'https://wa.me/?text=' . $title . ' ' . $url,
	);

	echo '<div class="social-share">';
	echo '<h4>' . esc_html__('Share this article:', 'medical-clinic') . '</h4>';
	echo '<div class="share-buttons">';

	foreach ($share_links as $platform => $link) {
		echo '<a href="' . esc_url($link) . '" target="_blank" rel="noopener" class="share-btn share-' . esc_attr($platform) . '">';
		echo '<i class="fab fa-' . esc_attr($platform) . '"></i>';
		echo '<span class="screen-reader-text">' . esc_html__('Share on ', 'medical-clinic') . ucfirst($platform) . '</span>';
		echo '</a>';
	}

	echo '</div>';
	echo '</div>';
}

/**
 * Display reading time for articles
 */
function medical_clinic_reading_time() {
	$content = get_post_field('post_content', get_the_ID());
	$word_count = str_word_count(strip_tags($content));
	$reading_time = ceil($word_count / 200); // Assuming 200 words per minute

	echo '<span class="reading-time">';
	echo '<i class="fas fa-clock"></i> ';
	echo sprintf(
		/* translators: %s: reading time in minutes */
		esc_html__('%s min read', 'medical-clinic'),
		$reading_time
	);
	echo '</span>';
}

/**
 * Display author bio for doctors
 */
function medical_clinic_doctor_bio() {
	if (get_post_type() !== 'doctor') return;

	$bio = get_the_content();
	if (!empty($bio)) {
		echo '<div class="doctor-bio">';
		echo '<h3>' . esc_html__('About', 'medical-clinic') . '</h3>';
		echo '<div class="bio-content">' . wp_kses_post($bio) . '</div>';
		echo '</div>';
	}
}

/**
 * Get service pricing display
 */
function medical_clinic_service_price($post_id = null) {
	if (!$post_id) $post_id = get_the_ID();

	$price = get_post_meta($post_id, '_service_price', true);
	if ($price) {
		return '<span class="service-price">$' . esc_html($price) . '</span>';
	}
	return '';
}

/**
 * Get service duration display
 */
function medical_clinic_service_duration($post_id = null) {
	if (!$post_id) $post_id = get_the_ID();

	$duration = get_post_meta($post_id, '_service_duration', true);
	if ($duration) {
		return '<span class="service-duration">' . esc_html($duration) . ' min</span>';
	}
	return '';
}