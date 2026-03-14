<?php
/**
 * Testimonials / What Donor Says section
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$testimonials = get_posts( array(
	'post_type'      => 'testimonial',
	'posts_per_page' => 4,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'post_status'    => 'publish',
) );

if ( empty( $testimonials ) ) {
	$testimonials = array(
		(object) array(
			'ID'           => 0,
			'post_content' => __( 'I truly appreciate the Society of Servants of Mary for the incredible work they do in standing up for those in need. It\'s heartening to see how small acts of kindness can bring real change. When each of us contributes in our own way, we help build a more caring and united world. Thank you to the entire team for your dedication to this beautiful cause.', 'servantsofmary' ),
			'_author'      => __( 'Community Supporter', 'servantsofmary' ),
			'_location'    => __( 'Tamil Nadu', 'servantsofmary' ),
			'_rating'      => 5,
			'_thumbnail'   => '',
		),
		(object) array(
			'ID'           => 0,
			'post_content' => __( 'It\'s a simple contribution from my end, but it brings me immense happiness and fulfillment. I truly admire the heartfelt efforts of your organization in uplifting women and children in need. Your selfless service is inspiring, and I hope more people come forward to support this cause. Wishing the Society of Servants of Mary continued strength and success.', 'servantsofmary' ),
			'_author'      => __( 'Donor', 'servantsofmary' ),
			'_location'    => __( 'Karnataka', 'servantsofmary' ),
			'_rating'      => 5,
			'_thumbnail'   => '',
		),
	);
}
$testimonials_title = get_theme_mod( 'som_testimonials_title', __( 'WHAT DONOR SAYS', 'servantsofmary' ) );
$testimonials_intro = get_theme_mod( 'som_testimonials_intro', __( 'Donors and supporters across the country share our commitment to empowering women, children, and families. Here you can read inspiring words about how they value investing in education, healthcare, and dignity for the marginalized. Through their words, you will discover that every contribution and every person matters in our common journey towards a better tomorrow.', 'servantsofmary' ) );
?>
<section class="section section--testimonials" id="testimonials">
	<div class="container">
		<h2 class="section-title section-title--testimonials"><?php echo esc_html( $testimonials_title ); ?></h2>
		<p class="testimonials-intro"><?php echo esc_html( $testimonials_intro ); ?></p>
		<div class="testimonials-carousel" role="region" aria-label="<?php esc_attr_e( 'Donor testimonials', 'servantsofmary' ); ?>">
			<div class="testimonials-carousel__viewport">
				<div class="testimonials-carousel__track">
					<?php foreach ( $testimonials as $t ) : ?>
				<?php
				$is_real    = isset( $t->ID ) && $t->ID > 0;
				$quote      = $is_real ? $t->post_content : ( $t->post_content ?? '' );
				$author     = $is_real ? get_post_meta( $t->ID, '_som_testimonial_author', true ) : ( $t->_author ?? '' );
				$location   = $is_real ? get_post_meta( $t->ID, '_som_testimonial_location', true ) : ( $t->_location ?? '' );
				$rating     = $is_real ? (int) ( get_post_meta( $t->ID, '_som_testimonial_rating', true ) ?: 5 ) : ( (int) ( $t->_rating ?? 5 ) );
				$rating     = max( 1, min( 5, $rating ) );
				$has_thumb  = $is_real && has_post_thumbnail( $t->ID );
				$thumb_html = $has_thumb ? get_the_post_thumbnail( $t->ID, 'thumbnail' ) : '';
				?>
				<div class="testimonials-carousel__slide">
				<div class="testimonial-donor-card">
					<span class="testimonial-donor-card__quote-open" aria-hidden="true">"</span>
					<?php if ( $thumb_html ) : ?>
						<div class="testimonial-donor-card__avatar">
							<?php echo $thumb_html; ?>
						</div>
					<?php else : ?>
						<div class="testimonial-donor-card__avatar testimonial-donor-card__avatar--placeholder">
							<span class="testimonial-donor-card__avatar-initial"><?php echo esc_html( mb_substr( $author, 0, 1 ) ?: '?' ); ?></span>
						</div>
					<?php endif; ?>
					<div class="testimonial-donor-card__stars" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'servantsofmary' ), $rating ) ); ?>">
						<?php for ( $i = 0; $i < 5; $i++ ) : ?>
							<span class="testimonial-donor-card__star <?php echo $i < $rating ? 'filled' : ''; ?>">★</span>
						<?php endfor; ?>
					</div>
					<blockquote class="testimonial-donor-card__quote">
						<?php echo wp_kses_post( wpautop( $quote ) ); ?>
					</blockquote>
					<footer class="testimonial-donor-card__footer">
						<cite class="testimonial-donor-card__author"><?php echo esc_html( $author ); ?></cite>
						<?php if ( $location ) : ?>
							<span class="testimonial-donor-card__location"><?php echo esc_html( $location ); ?></span>
						<?php endif; ?>
					</footer>
					<span class="testimonial-donor-card__quote-close" aria-hidden="true">"</span>
				</div>
				</div>
			<?php endforeach; ?>
				</div>
			</div>
			<button type="button" class="testimonials-carousel__prev" aria-label="<?php esc_attr_e( 'Previous', 'servantsofmary' ); ?>">&larr;</button>
			<button type="button" class="testimonials-carousel__next" aria-label="<?php esc_attr_e( 'Next', 'servantsofmary' ); ?>">&rarr;</button>
			<div class="testimonials-carousel__dots" role="tablist"></div>
		</div>
	</div>
</section>
