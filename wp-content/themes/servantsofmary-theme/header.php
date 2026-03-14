<?php
/**
 * Header template - Top bar, logo, navigation
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone         = get_theme_mod( 'som_phone', '8300952864' );
$email         = get_theme_mod( 'som_email', 'contact@servantsofmary.org.in' );
$reg_no        = get_theme_mod( 'som_reg_no', 'S.9/1982' );
$founding_year = get_theme_mod( 'som_founding_year', '1982' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'servantsofmary' ); ?></a>

<div id="page" class="site">

	<!-- Top Bar -->
	<div class="top-bar-strip"></div>
	<div class="top-bar">
		<div class="container">
			<div class="top-bar-inner">
				<div class="top-bar-left">
					<?php if ( $phone || $email ) : ?>
						<?php if ( $phone ) : ?>
							<span class="top-bar-contact-item">
								<a href="tel:<?php echo esc_attr( preg_replace( '/\D/', '', $phone ) ); ?>" class="top-bar-phone">
									<svg class="top-bar-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
									<?php echo esc_html( $phone ); ?>
								</a>
							</span>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<span class="top-bar-contact-item">
								<a href="mailto:<?php echo esc_attr( $email ); ?>" class="top-bar-link">
									<svg class="top-bar-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
									<?php echo esc_html( $email ); ?>
								</a>
							</span>
						<?php endif; ?>
					<?php endif; ?>
				</div>
				<div class="top-bar-right">
					<p class="top-bar-line">
						<?php if ( $reg_no ) : ?>
							<span class="top-bar-trust-item"><?php esc_html_e( 'Registered No.', 'servantsofmary' ); ?> <?php echo esc_html( $reg_no ); ?></span>
						<?php endif; ?>
						<?php if ( $founding_year ) : ?>
							<span class="top-bar-trust-item top-bar-trust-item--since"><?php echo esc_html( sprintf( __( 'Serving since %s', 'servantsofmary' ), $founding_year ) ); ?></span>
						<?php endif; ?>
					</p>
				</div>
			</div>
		</div>
	</div>

	<!-- Header Branding Strip: Logo + Address -->
	<?php
	$address_raw = get_theme_mod( 'som_address', "The Society of Servants of Mary\nPanakahalli. P.O, Thalavadi - 638 461\nErode (Dt), Tamil Nadu, S. India" );
	$address_lines = array_filter( array_map( 'trim', explode( "\n", $address_raw ) ) );
	$header_title = ! empty( $address_lines ) ? array_shift( $address_lines ) : 'The Society of Servants of Mary';
	?>
	<div class="header-branding-strip">
		<div class="container">
			<div class="header-branding-inner">
				<button type="button" class="menu-toggle menu-toggle--mobile" aria-label="<?php esc_attr_e( 'Toggle menu', 'servantsofmary' ); ?>" aria-controls="primary-menu" aria-expanded="false">
					<span class="menu-toggle-bar"></span>
					<span class="menu-toggle-bar"></span>
					<span class="menu-toggle-bar"></span>
				</button>
				<div class="header-branding-logo">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-link">
							<?php if ( file_exists( SOM_THEME_DIR . '/assets/images/logo.png' ) ) : ?>
								<img src="<?php echo esc_url( SOM_THEME_URI . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="site-logo">
							<?php else : ?>
								<span class="site-name"><?php bloginfo( 'name' ); ?></span>
							<?php endif; ?>
						</a>
					<?php endif; ?>
				</div>
				<div class="header-branding-info">
					<h2 class="header-branding-title"><?php echo esc_html( $header_title ); ?></h2>
					<?php if ( ! empty( $address_lines ) ) : ?>
						<address class="header-branding-address">
							<svg class="header-address-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
							<span class="header-address-text">
								<?php foreach ( $address_lines as $line ) : ?>
									<span class="header-address-line"><?php echo esc_html( $line ); ?></span>
								<?php endforeach; ?>
							</span>
						</address>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<!-- Main Header (Navigation) -->
	<header id="masthead" class="site-header">
		<div class="container">
			<div class="header-inner">
				<nav id="site-navigation" class="main-navigation">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'nav-primary',
						'container'      => false,
						'depth'          => 2,
						'fallback_cb'    => 'som_default_menu',
					) );
					?>
				</nav>
			</div>
		</div>
	</header>

	<main id="content" class="site-main">

<?php
/**
 * Default menu when no menu is set
 */
function som_default_menu() {
	echo '<ul id="primary-menu" class="nav-primary">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'servantsofmary' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About', 'servantsofmary' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/donate/' ) ) . '">' . esc_html__( 'Support Us', 'servantsofmary' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'servantsofmary' ) . '</a></li>';
	echo '</ul>';
}
