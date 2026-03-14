<?php
/**
 * Template Name: Donate / Support
 *
 * @package Servants_Of_Mary
 */

get_header();
?>

<main id="main" class="site-main template-donate">
	<section class="donate-page-content">
		<div class="container">
			<h1 class="page-title"><?php the_title(); ?></h1>
			<?php
			while ( have_posts() ) {
				the_post();
				the_content();
			}
			?>
			<?php get_template_part( 'template-parts/section-campaigns' ); ?>
			<div class="donate-cta">
				<p><?php esc_html_e( 'To contribute or support our mission, please contact us.', 'servantsofmary' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-gold"><?php esc_html_e( 'Contact Us', 'servantsofmary' ); ?></a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
