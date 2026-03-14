<?php
/**
 * Fields of Work Section - 6 items in a row (icon + label)
 *
 * @package Servants_Of_Mary
 */

$fields_section_title = get_theme_mod( 'som_fields_section_title', __( 'Our Fields of Work', 'servantsofmary' ) );
$fields = array(
	array(
		'title' => get_theme_mod( 'som_field_education_title', __( 'Education', 'servantsofmary' ) ),
		'icon'  => 'education',
		'link'  => get_theme_mod( 'som_field_education_link', '#' ),
		'color' => 'teal',
	),
	array(
		'title' => get_theme_mod( 'som_field_social_work_title', __( 'Social Work', 'servantsofmary' ) ),
		'icon'  => 'people',
		'link'  => get_theme_mod( 'som_field_social_work_link', '#' ),
		'color' => 'pink',
	),
	array(
		'title' => get_theme_mod( 'som_field_health_care_title', __( 'Health Care', 'servantsofmary' ) ),
		'icon'  => 'health',
		'link'  => get_theme_mod( 'som_field_health_care_link', '#' ),
		'color' => 'rose',
	),
	array(
		'title' => get_theme_mod( 'som_field_pastoral_work_title', __( 'Pastoral Work', 'servantsofmary' ) ),
		'icon'  => 'pastoral',
		'link'  => get_theme_mod( 'som_field_pastoral_work_link', '#' ),
		'color' => 'gold',
	),
	array(
		'title' => get_theme_mod( 'som_field_home_aged_title', __( 'Home for the Aged', 'servantsofmary' ) ),
		'icon'  => 'aged',
		'link'  => get_theme_mod( 'som_field_home_aged_link', '#' ),
		'color' => 'green',
	),
	array(
		'title' => get_theme_mod( 'som_field_family_apostolate_title', __( 'Family Apostolate', 'servantsofmary' ) ),
		'icon'  => 'family',
		'link'  => get_theme_mod( 'som_field_family_apostolate_link', '#' ),
		'color' => 'purple',
	),
);
?>
<section id="fields" class="section section--fields section--fields-row">
	<div class="container">
		<h2 class="section-title section-title--fields"><?php echo esc_html( $fields_section_title ); ?></h2>
		<div class="fields-row">
			<?php foreach ( $fields as $field ) : ?>
				<a href="<?php echo esc_url( $field['link'] ); ?>" class="field-item field-item--<?php echo esc_attr( $field['color'] ); ?>">
					<span class="field-item__icon">
						<?php echo som_get_field_icon( $field['icon'] ); ?>
					</span>
					<span class="field-item__label"><?php echo esc_html( $field['title'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
