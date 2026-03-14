<?php
/**
 * Success Stories section
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$stories = get_posts( array(
	'post_type'      => 'success_story',
	'posts_per_page' => 4,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'post_status'    => 'publish',
) );

$archive_url = get_post_type_archive_link( 'success_story' ) ?: '#';

if ( empty( $stories ) ) {
	$stories = array(
		(object) array(
			'ID'         => 0,
			'post_title' => __( 'Empowering Women Through Education', 'servantsofmary' ),
			'post_excerpt' => __( 'Through our education programmes, we have enabled countless women and girls to pursue their dreams. Quality education unlocks potential and builds dignified futures.', 'servantsofmary' ),
			'permalink'  => '#',
			'thumbnail'  => '',
		),
		(object) array(
			'ID'         => 0,
			'post_title' => __( 'Healthcare for the Marginalized', 'servantsofmary' ),
			'post_excerpt' => __( 'Our health initiatives reach underserved communities. Together with local partnerships, we provide care for the sick and support for vulnerable families.', 'servantsofmary' ),
			'permalink'  => '#',
			'thumbnail'  => '',
		),
		(object) array(
			'ID'         => 0,
			'post_title' => __( 'Dignity in Later Years', 'servantsofmary' ),
			'post_excerpt' => __( 'Our Home for the Aged offers shelter, companionship, and holistic care for senior citizens. Every life deserves dignity and respect.', 'servantsofmary' ),
			'permalink'  => '#',
			'thumbnail'  => '',
		),
		(object) array(
			'ID'         => 0,
			'post_title' => __( 'Building Strong Families', 'servantsofmary' ),
			'post_excerpt' => __( 'Through family apostolate, we create healthy and dignified families. Supporting households to thrive with hope and resilience.', 'servantsofmary' ),
			'permalink'  => '#',
			'thumbnail'  => '',
		),
	);
}

$success_stories_title = get_theme_mod( 'som_success_stories_title', __( 'SUCCESS STORIES', 'servantsofmary' ) );
$success_stories_intro = get_theme_mod( 'som_success_stories_intro', __( 'Our interventions have empowered countless marginalised individuals to transform their own lives. From rural communities to urban areas, we have witnessed stories of triumph in the face of adversity—empowering women, caring for the sick, and supporting families to thrive with dignity and hope.', 'servantsofmary' ) );
?>
<section class="section section--success-stories" id="success-stories">
	<div class="container">
		<h2 class="section-title"><?php echo esc_html( $success_stories_title ); ?></h2>
		<p class="success-stories-intro"><?php echo esc_html( $success_stories_intro ); ?></p>
		<div class="success-stories-grid">
			<?php foreach ( $stories as $story ) : ?>
				<?php
				$is_real = isset( $story->ID ) && $story->ID > 0;
				$permalink = $is_real ? get_permalink( $story->ID ) : ( $story->permalink ?? '#' );
				$title    = $is_real ? get_the_title( $story->ID ) : ( $story->post_title ?? '' );
				$excerpt   = $is_real ? get_the_excerpt( $story->ID ) : ( $story->post_excerpt ?? '' );
				$thumb    = '';
				if ( $is_real && has_post_thumbnail( $story->ID ) ) {
					$thumb = get_the_post_thumbnail( $story->ID, 'medium' );
				} elseif ( ! $is_real && ! empty( $story->thumbnail ) ) {
					$thumb = '<img src="' . esc_url( $story->thumbnail ) . '" alt="">';
				}
				if ( empty( $thumb ) && ! empty( $story->thumbnail ) ) {
					$thumb = '<img src="' . esc_url( $story->thumbnail ) . '" alt="">';
				}
				?>
				<article class="success-story-card">
					<?php if ( $thumb ) : ?>
						<a href="<?php echo esc_url( $permalink ); ?>" class="success-story-card__image">
							<?php echo $thumb; ?>
						</a>
					<?php else : ?>
						<a href="<?php echo esc_url( $permalink ); ?>" class="success-story-card__image success-story-card__image--placeholder">
							<span class="success-story-card__placeholder-icon">★</span>
						</a>
					<?php endif; ?>
					<div class="success-story-card__body">
						<h3 class="success-story-card__title">
							<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
						</h3>
						<div class="success-story-card__excerpt">
							<?php echo wp_kses_post( wpautop( $excerpt ) ); ?>
						</div>
						<a href="<?php echo esc_url( $permalink ); ?>" class="success-story-card__read-more">
							<?php esc_html_e( 'Read more', 'servantsofmary' ); ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="success-stories-cta">
			<a href="<?php echo esc_url( $archive_url ); ?>" class="btn btn--primary">
				<?php esc_html_e( 'Read More Stories', 'servantsofmary' ); ?>
			</a>
		</div>
	</div>
</section>
