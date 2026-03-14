<?php
/**
 * Impact Stats Bar - By the numbers
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$years         = get_theme_mod( 'som_stats_years', '42+' );
$years_label   = get_theme_mod( 'som_stats_years_label', __( 'Years of Service', 'servantsofmary' ) );
$states        = get_theme_mod( 'som_stats_states', '5' );
$states_label  = get_theme_mod( 'som_stats_states_label', __( 'States in India', 'servantsofmary' ) );
$communities   = get_theme_mod( 'som_stats_communities', '100+' );
$communities_label = get_theme_mod( 'som_stats_communities_label', __( 'Communities Served', 'servantsofmary' ) );
$beneficiaries = get_theme_mod( 'som_stats_beneficiaries', __( 'Thousands', 'servantsofmary' ) );
$beneficiaries_label = get_theme_mod( 'som_stats_beneficiaries_label', __( 'Lives Touched', 'servantsofmary' ) );
?>
<section id="stats" class="section section--stats" aria-label="<?php esc_attr_e( 'Our impact in numbers', 'servantsofmary' ); ?>">
	<div class="container">
		<div class="stats-grid">
			<div class="stats-item">
				<span class="stats-item__number"><?php echo esc_html( $years ); ?></span>
				<span class="stats-item__label"><?php echo esc_html( $years_label ); ?></span>
			</div>
			<div class="stats-item">
				<span class="stats-item__number"><?php echo esc_html( $states ); ?></span>
				<span class="stats-item__label"><?php echo esc_html( $states_label ); ?></span>
			</div>
			<div class="stats-item">
				<span class="stats-item__number"><?php echo esc_html( $communities ); ?></span>
				<span class="stats-item__label"><?php echo esc_html( $communities_label ); ?></span>
			</div>
			<div class="stats-item">
				<span class="stats-item__number"><?php echo esc_html( $beneficiaries ); ?></span>
				<span class="stats-item__label"><?php echo esc_html( $beneficiaries_label ); ?></span>
			</div>
		</div>
	</div>
</section>
