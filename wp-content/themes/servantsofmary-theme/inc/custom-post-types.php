<?php
/**
 * Custom post types: Success Stories, Campaigns, Hero Slides
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function som_register_post_types() {
	// Success Stories
	register_post_type( 'success_story', array(
		'labels' => array(
			'name'          => __( 'Success Stories', 'servantsofmary' ),
			'singular_name' => __( 'Success Story', 'servantsofmary' ),
		),
		'public'       => true,
		'has_archive'  => true,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'menu_icon'    => 'dashicons-star-filled',
	) );

	// Hero Slides
	register_post_type( 'hero_slide', array(
		'labels' => array(
			'name'          => __( 'Hero Slides', 'servantsofmary' ),
			'singular_name' => __( 'Hero Slide', 'servantsofmary' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'menu_icon'    => 'dashicons-format-gallery',
	) );

	// Testimonials
	register_post_type( 'testimonial', array(
		'labels' => array(
			'name'          => __( 'Testimonials', 'servantsofmary' ),
			'singular_name' => __( 'Testimonial', 'servantsofmary' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'menu_icon'    => 'dashicons-format-quote',
	) );
}
add_action( 'init', 'som_register_post_types' );

/**
 * Meta box for Hero Slide CTA
 */
function som_hero_slide_meta_box() {
	add_meta_box(
		'som_hero_slide_cta',
		__( 'Call to Action', 'servantsofmary' ),
		'som_hero_slide_cta_callback',
		'hero_slide',
		'normal'
	);
}

function som_hero_slide_cta_callback( $post ) {
	wp_nonce_field( 'som_hero_slide_cta', 'som_hero_slide_cta_nonce' );
	$cta_text = get_post_meta( $post->ID, '_som_cta_text', true ) ?: 'Learn More';
	$cta_url  = get_post_meta( $post->ID, '_som_cta_url', true ) ?: '#';
	?>
	<p>
		<label for="som_cta_text"><?php esc_html_e( 'Button Text', 'servantsofmary' ); ?></label>
		<input type="text" id="som_cta_text" name="som_cta_text" value="<?php echo esc_attr( $cta_text ); ?>" class="widefat" />
	</p>
	<p>
		<label for="som_cta_url"><?php esc_html_e( 'Button URL (optional)', 'servantsofmary' ); ?></label>
		<input type="text" id="som_cta_url" name="som_cta_url" value="<?php echo esc_attr( $cta_url ); ?>" class="widefat" placeholder="<?php esc_attr_e( 'Leave empty for image-only slide, or use # for no link', 'servantsofmary' ); ?>" />
	</p>
	<?php
}

function som_hero_slide_save_meta( $post_id ) {
	if ( ! isset( $_POST['som_hero_slide_cta_nonce'] ) || ! wp_verify_nonce( $_POST['som_hero_slide_cta_nonce'], 'som_hero_slide_cta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['som_cta_text'] ) ) {
		update_post_meta( $post_id, '_som_cta_text', sanitize_text_field( $_POST['som_cta_text'] ) );
	}
	if ( isset( $_POST['som_cta_url'] ) ) {
		update_post_meta( $post_id, '_som_cta_url', esc_url_raw( $_POST['som_cta_url'] ) );
	}
}

add_action( 'add_meta_boxes', 'som_hero_slide_meta_box' );
add_action( 'save_post_hero_slide', 'som_hero_slide_save_meta' );

/**
 * Meta box for Testimonial author
 */
function som_testimonial_meta_box() {
	add_meta_box(
		'som_testimonial_author',
		__( 'Author Info', 'servantsofmary' ),
		'som_testimonial_author_callback',
		'testimonial',
		'normal'
	);
}

function som_testimonial_author_callback( $post ) {
	wp_nonce_field( 'som_testimonial_author', 'som_testimonial_author_nonce' );
	$author   = get_post_meta( $post->ID, '_som_testimonial_author', true ) ?: '';
	$location = get_post_meta( $post->ID, '_som_testimonial_location', true ) ?: '';
	$rating   = get_post_meta( $post->ID, '_som_testimonial_rating', true ) ?: '5';
	?>
	<p>
		<label for="som_testimonial_author"><?php esc_html_e( 'Author Name', 'servantsofmary' ); ?></label>
		<input type="text" id="som_testimonial_author" name="som_testimonial_author" value="<?php echo esc_attr( $author ); ?>" class="widefat" />
	</p>
	<p>
		<label for="som_testimonial_location"><?php esc_html_e( 'Location', 'servantsofmary' ); ?></label>
		<input type="text" id="som_testimonial_location" name="som_testimonial_location" value="<?php echo esc_attr( $location ); ?>" class="widefat" />
	</p>
	<p>
		<label for="som_testimonial_rating"><?php esc_html_e( 'Star Rating (1–5)', 'servantsofmary' ); ?></label>
		<input type="number" id="som_testimonial_rating" name="som_testimonial_rating" value="<?php echo esc_attr( $rating ); ?>" min="1" max="5" class="small-text" />
	</p>
	<p class="description"><?php esc_html_e( 'Featured image: upload a donor/supporter portrait for the testimonial card.', 'servantsofmary' ); ?></p>
	<?php
}

function som_testimonial_save_meta( $post_id ) {
	if ( ! isset( $_POST['som_testimonial_author_nonce'] ) || ! wp_verify_nonce( $_POST['som_testimonial_author_nonce'], 'som_testimonial_author' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['som_testimonial_author'] ) ) {
		update_post_meta( $post_id, '_som_testimonial_author', sanitize_text_field( $_POST['som_testimonial_author'] ) );
	}
	if ( isset( $_POST['som_testimonial_location'] ) ) {
		update_post_meta( $post_id, '_som_testimonial_location', sanitize_text_field( $_POST['som_testimonial_location'] ) );
	}
	$rating = isset( $_POST['som_testimonial_rating'] ) ? absint( $_POST['som_testimonial_rating'] ) : 5;
	$rating = max( 1, min( 5, $rating ) );
	update_post_meta( $post_id, '_som_testimonial_rating', $rating );
}

add_action( 'add_meta_boxes', 'som_testimonial_meta_box' );
add_action( 'save_post_testimonial', 'som_testimonial_save_meta' );
