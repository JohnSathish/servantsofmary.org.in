<?php
/**
 * Template Name: Contact Us
 *
 * @package Servants_Of_Mary
 */

get_header();

$phone   = get_theme_mod( 'som_phone', '8300952864' );
$email   = get_theme_mod( 'som_email', '' );
$address = get_theme_mod( 'som_address', "The Society of Servants of Mary\nPanakahalli P.O\nThalavadi-638461\nErode (Dt), Tamil Nadu, S. India" );
?>

<main id="main" class="site-main template-contact">
	<section class="contact-page-content">
		<div class="container">
			<h1 class="page-title"><?php the_title(); ?></h1>
			<div class="contact-grid">
				<div class="contact-block">
					<h3><?php esc_html_e( 'Office Address', 'servantsofmary' ); ?></h3>
					<address><?php echo nl2br( esc_html( $address ) ); ?></address>
				</div>
				<div class="contact-block">
					<h3><?php esc_html_e( 'Phone', 'servantsofmary' ); ?></h3>
					<p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
				</div>
				<?php if ( $email ) : ?>
				<div class="contact-block">
					<h3><?php esc_html_e( 'Email', 'servantsofmary' ); ?></h3>
					<p><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
				</div>
				<?php endif; ?>
			</div>
			<?php
			while ( have_posts() ) {
				the_post();
				the_content();
			}
			?>
		</div>
	</section>
</main>

<?php
get_footer();
