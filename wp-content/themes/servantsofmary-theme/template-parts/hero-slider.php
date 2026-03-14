<?php
/**
 * Hero Slider Section
 *
 * @package Servants_Of_Mary
 */

$slides = get_posts( array(
	'post_type'      => 'hero_slide',
	'posts_per_page' => 5,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'post_status'    => 'publish',
) );

if ( empty( $slides ) ) {
	$dummy_images = array(
		'https://picsum.photos/id/10/1920/800',
		'https://picsum.photos/id/11/1920/800',
		'https://picsum.photos/id/15/1920/800',
		'https://picsum.photos/id/16/1920/800',
		'https://picsum.photos/id/20/1920/800',
	);
	$slides = array(
		(object) array(
			'post_title'   => __( 'SERVANTS OF MARY – Empowering Women & Children', 'servantsofmary' ),
			'post_content' => __( 'Through Social work, Education, Care of the sick, and Pastoral work we create healthy and dignified families in society.', 'servantsofmary' ),
			'cta_text'     => __( 'Learn More', 'servantsofmary' ),
			'cta_url'      => '#about',
			'image_url'    => $dummy_images[0],
		),
		(object) array(
			'post_title'   => __( 'International Missionary Congregation', 'servantsofmary' ),
			'post_content' => __( 'Founded in 1842 in France. Serving in Tamil Nadu, Andhra, Karnataka, Chhattisgarh and Kerala.', 'servantsofmary' ),
			'cta_text'     => __( 'Our Work', 'servantsofmary' ),
			'cta_url'      => '#fields',
			'image_url'    => $dummy_images[1],
		),
		(object) array(
			'post_title'   => __( 'Care for the Aged & Marginalized', 'servantsofmary' ),
			'post_content' => __( 'We provide shelter, companionship, and holistic support for senior citizens and vulnerable families. Every life deserves dignity.', 'servantsofmary' ),
			'cta_text'     => __( 'Know More', 'servantsofmary' ),
			'cta_url'      => '#fields',
			'image_url'    => $dummy_images[2],
		),
		(object) array(
			'post_title'   => __( 'Education & Women Empowerment', 'servantsofmary' ),
			'post_content' => __( 'Quality education and skill development unlock potential. We champion inclusive learning and empowerment across our communities.', 'servantsofmary' ),
			'cta_text'     => __( 'Learn More', 'servantsofmary' ),
			'cta_url'      => '#fields',
			'image_url'    => $dummy_images[3],
		),
		(object) array(
			'post_title'   => __( 'Support Our Mission', 'servantsofmary' ),
			'post_content' => __( 'Your contribution helps us empower women and children through education, healthcare, and family apostolate.', 'servantsofmary' ),
			'cta_text'     => __( 'Contact Us', 'servantsofmary' ),
			'cta_url'      => home_url( '/contact' ),
			'image_url'    => $dummy_images[4],
		),
	);
}
?>
<section class="hero-slider" aria-label="<?php esc_attr_e( 'Hero slider', 'servantsofmary' ); ?>">
	<div class="hero-slider__track">
		<?php
		$i = 0;
		foreach ( $slides as $slide ) :
			$is_wp_post = is_object( $slide ) && isset( $slide->ID );
			$title      = $is_wp_post ? $slide->post_title : ( is_array( $slide ) ? ( $slide['post_title'] ?? '' ) : ( $slide->post_title ?? '' ) );
			$content    = $is_wp_post ? wp_strip_all_tags( $slide->post_content ?? '' ) : wp_strip_all_tags( is_array( $slide ) ? ( $slide['post_content'] ?? '' ) : ( $slide->post_content ?? '' ) );
			$cta_text   = __( 'Learn More', 'servantsofmary' );
			$cta_url    = '#';
			$image_url  = '';

			if ( $is_wp_post ) {
				$cta_text = get_post_meta( $slide->ID, '_som_cta_text', true ) ?: __( 'Learn More', 'servantsofmary' );
				$cta_url  = get_post_meta( $slide->ID, '_som_cta_url', true ) ?: '#';
				if ( has_post_thumbnail( $slide->ID ) ) {
					$image_url = get_the_post_thumbnail_url( $slide->ID, 'full' );
				}
			} else {
				$cta_text = is_array( $slide ) ? ( $slide['cta_text'] ?? __( 'Learn More', 'servantsofmary' ) ) : ( $slide->cta_text ?? __( 'Learn More', 'servantsofmary' ) );
				$cta_url  = is_array( $slide ) ? ( $slide['cta_url'] ?? '#' ) : ( $slide->cta_url ?? '#' );
				$image_url = is_array( $slide ) ? ( $slide['image_url'] ?? '' ) : ( $slide->image_url ?? '' );
			}
			?>
		<div class="hero-slide <?php echo 0 === $i ? 'is-active' : ''; ?>" data-index="<?php echo (int) $i; ?>" style="<?php echo $image_url ? 'background-image: url(' . esc_url( $image_url ) . ');' : ''; ?>">
			<div class="hero-slide__overlay"></div>
			<div class="hero-slide__content">
				<h2 class="hero-slide__title"><?php echo esc_html( $title ); ?></h2>
				<p class="hero-slide__desc"><?php echo esc_html( $content ); ?></p>
				<a href="<?php echo esc_url( $cta_url ); ?>" class="hero-slide__cta btn btn--gold"><?php echo esc_html( $cta_text ); ?></a>
			</div>
		</div>
			<?php
			$i++;
		endforeach;
		?>
	</div>
	<button type="button" class="hero-slider__prev" aria-label="<?php esc_attr_e( 'Previous slide', 'servantsofmary' ); ?>"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg></button>
	<button type="button" class="hero-slider__next" aria-label="<?php esc_attr_e( 'Next slide', 'servantsofmary' ); ?>"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
	<div class="hero-slider__nav">
		<div class="hero-slider__dots">
			<?php for ( $j = 0; $j < count( $slides ); $j++ ) : ?>
				<button type="button" class="hero-slider__dot <?php echo 0 === $j ? 'is-active' : ''; ?>" data-index="<?php echo (int) $j; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Go to slide %d', 'servantsofmary' ), $j + 1 ) ); ?>"></button>
			<?php endfor; ?>
		</div>
	</div>
</section>
