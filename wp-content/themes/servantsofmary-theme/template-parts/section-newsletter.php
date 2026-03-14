<?php
/**
 * Newsletter Signup section
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$newsletter_title   = get_theme_mod( 'som_newsletter_title', __( 'Stay Connected', 'servantsofmary' ) );
$newsletter_intro   = get_theme_mod( 'som_newsletter_intro', __( 'Subscribe to our newsletter for updates on our mission, stories of impact, and ways you can help.', 'servantsofmary' ) );
$newsletter_success = get_theme_mod( 'som_newsletter_success', __( 'Thank you for subscribing!', 'servantsofmary' ) );
?>
<section id="newsletter" class="section section--newsletter" aria-label="<?php esc_attr_e( 'Subscribe to our newsletter', 'servantsofmary' ); ?>">
	<div class="container">
		<div class="newsletter-inner">
			<h2 class="section-title section-title--newsletter"><?php echo esc_html( $newsletter_title ); ?></h2>
			<p class="newsletter-intro"><?php echo esc_html( $newsletter_intro ); ?></p>
			<form class="newsletter-form" action="#" method="post" novalidate>
				<label for="newsletter-email" class="screen-reader-text"><?php esc_html_e( 'Email address', 'servantsofmary' ); ?></label>
				<input type="email" id="newsletter-email" name="newsletter_email" placeholder="<?php esc_attr_e( 'Enter your email', 'servantsofmary' ); ?>" required class="newsletter-form__input">
				<button type="submit" class="btn newsletter-form__btn"><?php esc_html_e( 'Subscribe', 'servantsofmary' ); ?></button>
			</form>
			<p class="newsletter-success" role="status" aria-live="polite" hidden><?php echo esc_html( $newsletter_success ); ?></p>
		</div>
	</div>
</section>
