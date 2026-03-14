<?php
/**
 * Take Action section
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact_url = get_permalink( get_page_by_path( 'contact' ) ) ?: home_url( '/contact/' );
$donate_url  = get_permalink( get_page_by_path( 'donate' ) ) ?: home_url( '/donate/' );
$take_action_title   = get_theme_mod( 'som_take_action_title', __( 'Take Action', 'servantsofmary' ) );
$take_action_intro   = get_theme_mod( 'som_take_action_intro', __( 'Join us in making a difference. Your support transforms lives and builds stronger communities.', 'servantsofmary' ) );
$take_action_btn_support = get_theme_mod( 'som_take_action_btn_support', __( 'Become a Supporter', 'servantsofmary' ) );
$take_action_btn_contact = get_theme_mod( 'som_take_action_btn_contact', __( 'Contact Us', 'servantsofmary' ) );
?>
<section id="take-action" class="section section--take-action">
	<div class="container">
		<h2 class="section-title section-title--take-action"><?php echo esc_html( $take_action_title ); ?></h2>
		<p class="take-action-intro"><?php echo esc_html( $take_action_intro ); ?></p>
		<div class="take-action-buttons">
			<a href="<?php echo esc_url( $donate_url ?: $contact_url ); ?>" class="btn btn-gold take-action-btn"><?php echo esc_html( $take_action_btn_support ); ?></a>
			<a href="<?php echo esc_url( $contact_url ); ?>" class="btn btn--outline take-action-btn take-action-btn--outline"><?php echo esc_html( $take_action_btn_contact ); ?></a>
		</div>
	</div>
</section>
