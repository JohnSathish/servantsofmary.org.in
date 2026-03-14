<?php
/**
 * Our Presence in India section
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$presence_title = get_theme_mod( 'som_presence_title', __( 'Our Presence in India', 'servantsofmary' ) );
$presence_intro = get_theme_mod( 'som_presence_intro', __( 'In India we are working in the states of Andhra, Tamil Nadu, Karnataka, Chhattisgarh and Kerala. We work for the welfare of the poor in the field of education, social work, health care, pastoral work, home for the aged and family apostolate.', 'servantsofmary' ) );
$presence_note  = get_theme_mod( 'som_presence_note', __( 'The congregation started in India in the diocese of Udagamandalam, Erode district, Tamil Nadu in the year 1982.', 'servantsofmary' ) );

$state_defaults = array(
	'tamil_nadu'     => array( 'name' => 'Tamil Nadu', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f6/India_Tamil_Nadu_location_map.svg/400px-India_Tamil_Nadu_location_map.svg.png', 'color' => 'teal' ),
	'andhra_pradesh' => array( 'name' => 'Andhra Pradesh', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/93/India_Andhra_Pradesh_location_map_%28current%29.svg/400px-India_Andhra_Pradesh_location_map_%28current%29.svg.png', 'color' => 'coral' ),
	'karnataka'      => array( 'name' => 'Karnataka', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/9c/India_Karnataka_location_map.svg/400px-India_Karnataka_location_map.svg.png', 'color' => 'green' ),
	'chhattisgarh'   => array( 'name' => 'Chhattisgarh', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6b/India_Chhattisgarh_location_map.svg/400px-India_Chhattisgarh_location_map.svg.png', 'color' => 'gold' ),
	'kerala'         => array( 'name' => 'Kerala', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6c/India_Kerala_location_map.svg/400px-India_Kerala_location_map.svg.png', 'color' => 'purple' ),
);
$states = array();
foreach ( $state_defaults as $key => $def ) {
	$name  = get_theme_mod( "som_presence_state_{$key}_name", $def['name'] );
	$image = get_theme_mod( "som_presence_state_{$key}_image", $def['image'] );
	if ( ! empty( $name ) ) {
		$states[] = array( 'name' => $name, 'image' => $image, 'color' => $def['color'], 'icon' => 'location' );
	}
}
if ( empty( $states ) ) {
	$states = array_map( function ( $d ) { return array_merge( $d, array( 'icon' => 'location' ) ); }, array_values( $state_defaults ) );
}

$location_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>';
?>
<section id="presence" class="section section--presence">
	<div class="container">
		<h2 class="section-title section-title--presence"><?php echo esc_html( $presence_title ); ?></h2>
		<div class="presence-intro">
			<p class="presence-intro__text"><?php echo esc_html( $presence_intro ); ?></p>
			<p class="presence-intro__note"><?php echo esc_html( $presence_note ); ?></p>
		</div>
		<div class="presence-states">
			<?php foreach ( $states as $state ) : ?>
				<div class="presence-state-card presence-state-card--<?php echo esc_attr( $state['color'] ); ?>">
					<div class="presence-state-card__image">
						<img src="<?php echo esc_url( $state['image'] ); ?>" alt="<?php echo esc_attr( $state['name'] ); ?>" loading="lazy">
						<span class="presence-state-card__icon" aria-hidden="true"><?php echo $location_icon; ?></span>
					</div>
					<div class="presence-state-card__body">
						<h3 class="presence-state-card__title"><?php echo esc_html( $state['name'] ); ?></h3>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
