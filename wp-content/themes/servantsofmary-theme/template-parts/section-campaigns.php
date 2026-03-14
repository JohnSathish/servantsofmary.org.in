<?php
/**
 * Ongoing Campaigns / Support section
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact_url = get_permalink( get_page_by_path( 'contact' ) ) ?: home_url( '/contact/' );
$donate_url  = get_permalink( get_page_by_path( 'donate' ) ) ?: home_url( '/donate/' );
$support_url = $donate_url ?: $contact_url;

$campaigns_title = get_theme_mod( 'som_campaigns_title', __( 'Ongoing Campaigns Which Need Your Support', 'servantsofmary' ) );
$campaigns = array(
	array(
		'title'    => get_theme_mod( 'som_campaign_1_title', __( 'Support Education', 'servantsofmary' ) ),
		'desc'     => get_theme_mod( 'som_campaign_1_desc', __( "Education empowers every future. Support quality learning for children in underserved communities. Together, let's ensure no child is left behind.", 'servantsofmary' ) ),
		'url'      => get_theme_mod( 'som_campaign_1_url', '' ) ?: $support_url,
		'category' => get_theme_mod( 'som_campaign_1_category', __( 'Education', 'servantsofmary' ) ),
		'icon'     => 'education',
		'color'    => 'teal',
	),
	array(
		'title'    => get_theme_mod( 'som_campaign_2_title', __( 'Support Healthcare', 'servantsofmary' ) ),
		'desc'     => get_theme_mod( 'som_campaign_2_desc', __( 'Help us provide healthcare and nutrition to those in need. Our initiatives reach the poor and sick in rural and urban areas.', 'servantsofmary' ) ),
		'url'      => get_theme_mod( 'som_campaign_2_url', '' ) ?: $support_url,
		'category' => get_theme_mod( 'som_campaign_2_category', __( 'Health', 'servantsofmary' ) ),
		'icon'     => 'health',
		'color'    => 'rose',
	),
	array(
		'title'    => get_theme_mod( 'som_campaign_3_title', __( 'General Donation', 'servantsofmary' ) ),
		'desc'     => get_theme_mod( 'som_campaign_3_desc', __( 'Your support allows us to reach more people in need. Choose how you would like to make a difference through social work, pastoral care, or family apostolate.', 'servantsofmary' ) ),
		'url'      => get_theme_mod( 'som_campaign_3_url', '' ) ?: $support_url,
		'category' => get_theme_mod( 'som_campaign_3_category', __( 'General', 'servantsofmary' ) ),
		'icon'     => 'heart',
		'color'    => 'gold',
	),
);

$campaign_icons = array(
	'education' => '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M12 6v6"/><path d="M9 9h6"/></svg>',
	'health'    => '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 11h-4v4h-4v-4H6v-4h4V6h4v4h4v4z"/></svg>',
	'heart'     => '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
);
?>
<section id="campaigns" class="section section--campaigns">
	<div class="container">
		<h2 class="section-title section-title--campaigns"><?php echo esc_html( $campaigns_title ); ?></h2>
		<div class="campaigns-grid">
			<?php foreach ( $campaigns as $camp ) : ?>
				<div class="campaign-card campaign-card--<?php echo esc_attr( $camp['color'] ); ?>">
					<span class="campaign-card__icon" aria-hidden="true"><?php echo isset( $campaign_icons[ $camp['icon'] ] ) ? $campaign_icons[ $camp['icon'] ] : ''; ?></span>
					<span class="campaign-card__category"><?php echo esc_html( $camp['category'] ); ?></span>
					<h3 class="campaign-card__title"><?php echo esc_html( $camp['title'] ); ?></h3>
					<p class="campaign-card__desc"><?php echo esc_html( $camp['desc'] ); ?></p>
					<a href="<?php echo esc_url( $camp['url'] ); ?>" class="btn btn--primary campaign-card__cta">
						<?php esc_html_e( 'Support Now', 'servantsofmary' ); ?>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
