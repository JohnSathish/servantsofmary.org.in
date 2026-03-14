<?php
/**
 * Awards and Recognitions section
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$awards_title       = get_theme_mod( 'som_awards_title', __( 'Awards & Recognitions', 'servantsofmary' ) );
$awards_intro       = get_theme_mod( 'som_awards_intro', __( 'Recognition for our work in education, health care, social work and community development continues to reflect our commitment to serving the poor and marginalised.', 'servantsofmary' ) );
$awards_placeholder  = get_theme_mod( 'som_awards_placeholder', __( 'Awards and recognitions will be displayed here as they are received.', 'servantsofmary' ) );
$trophy_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 21h8M12 17v4M7 4h10M7 4v12a4 4 0 0 0 4 4h2a4 4 0 0 0 4-4V4M7 4V2h10v2M12 7v4M9 11h6M8 5h8"/><path d="M12 7a4 4 0 0 0-4 4v1h8v-1a4 4 0 0 0-4-4z"/><path d="M5 8h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1zM17 8h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/></svg>';
?>
<section id="awards" class="section section--awards">
	<div class="container">
		<h2 class="section-title section-title--awards"><?php echo esc_html( $awards_title ); ?></h2>
		<p class="awards-intro"><?php echo esc_html( $awards_intro ); ?></p>
		<div class="awards-content">
			<div class="awards-placeholder-card">
				<span class="awards-placeholder-icon" aria-hidden="true"><?php echo $trophy_icon; ?></span>
				<p class="awards-placeholder-text"><?php echo esc_html( $awards_placeholder ); ?></p>
			</div>
		</div>
	</div>
</section>
