<?php
/**
 * Footer template
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone       = get_theme_mod( 'som_phone', '8300952864' );
$email       = get_theme_mod( 'som_email', '' );
$address     = get_theme_mod( 'som_address', "The Society of Servants of Mary\nPanakahalli P.O\nThalavadi-638461\nErode (Dt), Tamil Nadu, S. India" );
$donate_url  = get_permalink( get_page_by_path( 'donate' ) ) ?: home_url( '/donate/' );
$contact_url = get_permalink( get_page_by_path( 'contact' ) ) ?: home_url( '/contact/' );
$support_url = $donate_url ?: $contact_url;
?>
	</main><!-- #content -->

	<footer id="colophon" class="site-footer">
		<div class="footer-main">
			<div class="container">
				<div class="footer-grid">
					<div class="footer-col footer-about">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo-link">
							<?php if ( has_custom_logo() ) : ?>
								<?php the_custom_logo(); ?>
							<?php elseif ( file_exists( SOM_THEME_DIR . '/assets/images/logo.png' ) ) : ?>
								<img src="<?php echo esc_url( SOM_THEME_URI . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="footer-logo" width="160">
							<?php else : ?>
								<span class="site-name"><?php bloginfo( 'name' ); ?></span>
							<?php endif; ?>
						</a>
						<p class="footer-tagline"><?php esc_html_e( 'Society of Servants of Mary', 'servantsofmary' ); ?></p>
					</div>
					<div class="footer-col footer-contact">
						<h4><?php esc_html_e( 'Contact', 'servantsofmary' ); ?></h4>
						<?php if ( $phone ) : ?>
							<p><a href="tel:<?php echo esc_attr( preg_replace( '/\D/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<p><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
						<?php endif; ?>
					</div>
					<div class="footer-col footer-address">
						<h4><?php esc_html_e( 'Address', 'servantsofmary' ); ?></h4>
						<p><?php echo nl2br( esc_html( $address ) ); ?></p>
					</div>
					<div class="footer-col footer-links">
						<h4><?php esc_html_e( 'Quick Links', 'servantsofmary' ); ?></h4>
						<?php
						wp_nav_menu( array(
							'theme_location' => 'footer',
							'container'      => false,
							'fallback_cb'    => 'som_footer_menu_fallback',
						) );
						?>
					</div>
				</div>
			</div>
		</div>
		<div class="footer-bottom">
			<div class="container">
				<p class="copyright">
					&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> | <?php esc_html_e( 'All Rights Reserved', 'servantsofmary' ); ?>
					<span class="footer-powered"> <?php esc_html_e( '| Powered By:', 'servantsofmary' ); ?> <a href="https://www.binaryexpertsystems.com/" target="_blank" rel="noopener noreferrer" class="footer-powered__link" style="color:#D4AF37;"><?php echo esc_html( 'Binary Expert Systems' ); ?></a></span>
				</p>
				<p class="footer-visitors"><?php echo esc_html( sprintf( __( 'Visitors: %s', 'servantsofmary' ), number_format_i18n( som_get_visitor_count() ) ) ); ?></p>
			</div>
		</div>
	</footer>

	<a href="<?php echo esc_url( $support_url ); ?>" class="floating-cta floating-cta--support" title="<?php esc_attr_e( 'Support Us', 'servantsofmary' ); ?>">
		<?php esc_html_e( 'Support Us', 'servantsofmary' ); ?>
	</a>

	<button type="button" class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'servantsofmary' ); ?>" title="<?php esc_attr_e( 'Back to top', 'servantsofmary' ); ?>">
		<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 15l-6-6-6 6"/></svg>
	</button>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>

<?php
function som_footer_menu_fallback() {
	echo '<ul class="footer-menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'servantsofmary' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About', 'servantsofmary' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'servantsofmary' ) . '</a></li>';
	echo '</ul>';
}
