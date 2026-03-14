<?php
/**
 * Front Page Template
 *
 * @package Servants_Of_Mary
 */

get_header();
?>

	<?php
	get_template_part( 'template-parts/hero-slider' );
	get_template_part( 'template-parts/section-welcome-title' );
	get_template_part( 'template-parts/section-stats' );
	get_template_part( 'template-parts/section-about' );
	get_template_part( 'template-parts/section-fields' );
	get_template_part( 'template-parts/section-presence' );
	get_template_part( 'template-parts/section-success-stories' );
	get_template_part( 'template-parts/section-awards' );
	get_template_part( 'template-parts/section-campaigns' );
	get_template_part( 'template-parts/section-blog' );
	get_template_part( 'template-parts/section-newsletter' );
	get_template_part( 'template-parts/section-take-action' );
	get_template_part( 'template-parts/section-testimonials' );
	get_template_part( 'template-parts/section-faq' );
	?>

<?php
get_footer();
