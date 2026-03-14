<?php
/**
 * Blog / News section
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$news_cat = get_term_by( 'slug', 'news-updates', 'category' );
$cat_id   = $news_cat ? (int) $news_cat->term_id : 0;
$args     = array(
	'post_type'      => 'post',
	'posts_per_page' => 12,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'post_status'    => 'publish',
);
if ( $cat_id > 0 ) {
	$args['cat'] = $cat_id;
}
$posts = get_posts( $args );

$has_posts         = ! empty( $posts );
$blog_section_title = get_theme_mod( 'som_blog_title', __( 'News & Updates', 'servantsofmary' ) );
?>
<section id="blog" class="section section--blog">
	<div class="container">
		<h2 class="section-title section-title--blog"><?php echo esc_html( $blog_section_title ); ?></h2>
		<div class="blog-carousel" role="region" aria-label="<?php esc_attr_e( 'News and updates', 'servantsofmary' ); ?>">
			<div class="blog-carousel__viewport">
				<div class="blog-carousel__track">
					<?php if ( $has_posts ) : ?>
						<?php foreach ( $posts as $post ) : setup_postdata( $post ); ?>
							<div class="blog-carousel__slide">
								<article class="blog-card">
									<?php if ( has_post_thumbnail() ) : ?>
										<a href="<?php the_permalink(); ?>" class="blog-card__image">
											<?php the_post_thumbnail( 'medium' ); ?>
										</a>
									<?php else : ?>
										<a href="<?php the_permalink(); ?>" class="blog-card__image blog-card__image--placeholder">
											<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
										</a>
									<?php endif; ?>
									<div class="blog-card__body">
										<h3 class="blog-card__title">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h3>
										<div class="blog-card__excerpt"><?php the_excerpt(); ?></div>
										<a href="<?php the_permalink(); ?>" class="blog-card__link"><?php esc_html_e( 'Read more', 'servantsofmary' ); ?></a>
									</div>
								</article>
							</div>
						<?php endforeach; wp_reset_postdata(); ?>
					<?php else : ?>
						<div class="blog-carousel__slide">
							<article class="blog-card blog-card--placeholder">
								<div class="blog-card__image blog-card__image--placeholder">
									<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
								</div>
								<div class="blog-card__body">
									<h3 class="blog-card__title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Welcome', 'servantsofmary' ); ?></a></h3>
									<div class="blog-card__excerpt"><p><?php esc_html_e( 'News and updates will be displayed here as they are published.', 'servantsofmary' ); ?></p></div>
									<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="blog-card__link"><?php esc_html_e( 'Read more', 'servantsofmary' ); ?></a>
								</div>
							</article>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( $has_posts && count( $posts ) > 1 ) : ?>
				<button type="button" class="blog-carousel__prev" aria-label="<?php esc_attr_e( 'Previous news', 'servantsofmary' ); ?>">&larr;</button>
				<button type="button" class="blog-carousel__next" aria-label="<?php esc_attr_e( 'Next news', 'servantsofmary' ); ?>">&rarr;</button>
				<div class="blog-carousel__dots" role="tablist"></div>
			<?php endif; ?>
		</div>
	</div>
</section>
