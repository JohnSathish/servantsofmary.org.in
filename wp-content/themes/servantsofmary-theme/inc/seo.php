<?php
/**
 * SEO - Meta tags, Open Graph, Twitter Cards, JSON-LD Schema
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output meta description
 */
function som_seo_meta_description() {
	$desc = '';
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post && isset( $post->post_content ) ) {
			$desc = get_post_meta( $post->ID, '_som_meta_description', true );
			if ( ! $desc ) {
				$desc = wp_trim_words( wp_strip_all_tags( $post->post_content ), 30 );
			}
		}
	}
	if ( ! $desc ) {
		$desc = get_theme_mod( 'som_meta_description', '' );
	}
	if ( ! $desc ) {
		$desc = get_bloginfo( 'description' );
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
}

/**
 * Output meta keywords
 */
function som_seo_meta_keywords() {
	$keywords = get_theme_mod( 'som_meta_keywords', '' );
	if ( $keywords ) {
		echo '<meta name="keywords" content="' . esc_attr( $keywords ) . '">' . "\n";
	}
}

/**
 * Output Open Graph and Twitter Card meta tags
 */
function som_seo_social_meta() {
	$title = wp_get_document_title();
	if ( is_singular() ) {
		$url = get_permalink( get_queried_object() );
	} elseif ( is_home() && 'page' === get_option( 'show_on_front' ) ) {
		$url = get_permalink( (int) get_option( 'page_for_posts' ) );
	} else {
		$url = home_url( '/' );
	}
	$type       = is_singular() ? 'article' : 'website';
	$image      = '';
	$desc       = '';

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post && has_post_thumbnail( $post->ID ) ) {
			$img_id = get_post_thumbnail_id( $post->ID );
			$image  = wp_get_attachment_image_url( $img_id, 'large' );
		}
		$desc = get_post_meta( $post->ID, '_som_meta_description', true );
		if ( ! $desc && isset( $post->post_content ) ) {
			$desc = wp_trim_words( wp_strip_all_tags( $post->post_content ), 30 );
		}
	}
	if ( ! $image && has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		if ( $logo_id ) {
			$image = wp_get_attachment_image_url( $logo_id, 'large' );
		}
	}
	if ( ! $image ) {
		$image = get_theme_mod( 'som_og_image', '' );
	}
	if ( ! $image && file_exists( SOM_THEME_DIR . '/assets/images/logo.png' ) ) {
		$image = SOM_THEME_URI . '/assets/images/logo.png';
	}
	if ( ! $desc ) {
		$desc = get_theme_mod( 'som_meta_description', get_bloginfo( 'description' ) );
	}
	if ( ! $desc ) {
		$desc = get_bloginfo( 'name' ) . ' - ' . __( 'Society of Servants of Mary, NGO in Tamil Nadu, India', 'servantsofmary' );
	}

	$site_name = get_bloginfo( 'name' );
	?>
	<meta property="og:locale" content="<?php echo esc_attr( get_locale() ); ?>">
	<meta property="og:type" content="<?php echo esc_attr( $type ); ?>">
	<meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $desc ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $url ); ?>">
	<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
	<?php if ( $image ) : ?>
	<meta property="og:image" content="<?php echo esc_url( $image ); ?>">
	<?php endif; ?>

	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( $desc ); ?>">
	<?php if ( $image ) : ?>
	<meta name="twitter:image" content="<?php echo esc_url( $image ); ?>">
	<?php endif; ?>
	<?php
}

/**
 * Output JSON-LD structured data
 */
function som_seo_schema() {
	$phone   = get_theme_mod( 'som_phone', '' );
	$email   = get_theme_mod( 'som_email', '' );
	$address = get_theme_mod( 'som_address', '' );
	$addr   = array_filter( array_map( 'trim', explode( "\n", $address ) ) );

	$organization = array(
		'@context' => 'https://schema.org',
		'@type'   => 'Organization',
		'name'    => get_bloginfo( 'name' ),
		'url'     => home_url( '/' ),
	);
	if ( $phone ) {
		$organization['telephone'] = $phone;
	}
	if ( $email ) {
		$organization['email'] = $email;
	}
	if ( ! empty( $addr ) ) {
		$organization['address'] = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => implode( ', ', $addr ),
			'addressLocality' => 'Thalavadi',
			'addressRegion'   => 'Tamil Nadu',
			'addressCountry'  => 'IN',
		);
	}
	if ( has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		if ( $logo_id ) {
			$organization['logo'] = wp_get_attachment_image_url( $logo_id, 'large' );
		}
	}

	$website = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'WebSite',
		'name'           => get_bloginfo( 'name' ),
		'url'            => home_url( '/' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array( 'type' => 'EntryPoint', 'urlTemplate' => home_url( '/?s={search_term_string}' ) ),
			'query-input' => 'required name=search_term_string',
		),
	);

	if ( is_singular( 'post' ) ) {
		$post = get_queried_object();
		$article = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'Article',
			'headline'         => get_the_title(),
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
			'author'           => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
			),
			'publisher'        => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
			),
		);
		$img = get_the_post_thumbnail_url( $post->ID, 'large' );
		if ( $img ) {
			$article['image'] = $img;
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $article ) . '</script>' . "\n";
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $organization ) . '</script>' . "\n";
	echo '<script type="application/ld+json">' . wp_json_encode( $website ) . '</script>' . "\n";
}

/**
 * Hook SEO output into wp_head
 */
function som_seo_wp_head() {
	som_seo_meta_description();
	som_seo_meta_keywords();
	som_seo_social_meta();
	som_seo_schema();
}
add_action( 'wp_head', 'som_seo_wp_head', 2 );

/**
 * Add SEO meta box for posts and pages
 */
function som_seo_meta_box() {
	add_meta_box( 'som_seo', __( 'SEO', 'servantsofmary' ), 'som_seo_meta_box_cb', array( 'post', 'page' ), 'normal', 'low' );
}
function som_seo_meta_box_cb( $post ) {
	wp_nonce_field( 'som_seo_meta', 'som_seo_meta_nonce' );
	$desc = get_post_meta( $post->ID, '_som_meta_description', true );
	?>
	<p>
		<label for="som_meta_description"><?php esc_html_e( 'Meta Description', 'servantsofmary' ); ?></label><br>
		<textarea name="som_meta_description" id="som_meta_description" rows="3" class="large-text" maxlength="160"><?php echo esc_textarea( $desc ); ?></textarea>
		<span class="description"><?php esc_html_e( 'Optional. Overrides auto-generated description for search results (~150 characters).', 'servantsofmary' ); ?></span>
	</p>
	<?php
}
function som_seo_meta_box_save( $post_id ) {
	if ( ! isset( $_POST['som_seo_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['som_seo_meta_nonce'] ) ), 'som_seo_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['som_meta_description'] ) ) {
		update_post_meta( $post_id, '_som_meta_description', sanitize_textarea_field( wp_unslash( $_POST['som_meta_description'] ) ) );
	}
}
add_action( 'add_meta_boxes', 'som_seo_meta_box' );
add_action( 'save_post', 'som_seo_meta_box_save' );
