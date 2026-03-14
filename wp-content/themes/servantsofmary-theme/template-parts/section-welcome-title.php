<?php
/**
 * Welcome Title Section - Animated title after hero slider
 *
 * @package Servants_Of_Mary
 */

$welcome_text = get_theme_mod( 'som_welcome_text', __( 'Welcome to the Society of Servants of Mary', 'servantsofmary' ) );
?>
<section class="section section--welcome-title" aria-label="<?php esc_attr_e( 'Welcome', 'servantsofmary' ); ?>">
	<div class="container">
		<h2 class="welcome-title">
			<span class="welcome-title__typed" data-text="<?php echo esc_attr( $welcome_text ); ?>" aria-live="polite"></span>
			<span class="welcome-title__cursor" aria-hidden="true"></span>
		</h2>
	</div>
</section>
