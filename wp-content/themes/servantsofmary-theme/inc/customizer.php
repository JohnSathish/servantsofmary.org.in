<?php
/**
 * Theme Customizer - Hero slides, contact info, hero settings
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function som_customize_register( $wp_customize ) {

	// Panel: Front Page Content (created here so Contact/Stats can use it; extended in front-page-sections.php)
	$wp_customize->add_panel( 'som_front_page', array(
		'title'       => __( 'Front Page Sections', 'servantsofmary' ),
		'description' => __( 'Edit or update all content displayed on the homepage.', 'servantsofmary' ),
		'priority'    => 50,
	) );

	// Hero Slider Section (slides managed via Hero Slides CPT in admin menu)
	$wp_customize->add_section( 'som_hero', array(
		'title'       => __( 'Hero Slider', 'servantsofmary' ),
		'panel'       => 'som_front_page',
		'priority'    => 5,
		'description' => __( 'Hero slides are managed via Hero Slides in the admin menu. Add or edit slides there.', 'servantsofmary' ),
	) );

	$wp_customize->add_setting( 'som_hero_slides', array(
		'default'           => '',
		'sanitize_callback' => 'absint',
	) );

	// Contact Section
	$wp_customize->add_section( 'som_contact', array(
		'title'    => __( 'Contact & Society Info', 'servantsofmary' ),
		'panel'    => 'som_front_page',
		'priority' => 8,
	) );

	$wp_customize->add_setting( 'som_phone', array(
		'default'           => '8300952864',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'som_phone', array(
		'label'   => __( 'Phone', 'servantsofmary' ),
		'section' => 'som_contact',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'som_email', array(
		'default'           => 'contact@servantsofmary.org.in',
		'sanitize_callback' => 'sanitize_email',
	) );

	$wp_customize->add_control( 'som_email', array(
		'label'   => __( 'Email', 'servantsofmary' ),
		'section' => 'som_contact',
		'type'    => 'email',
	) );

	$wp_customize->add_setting( 'som_address', array(
		'default'           => "The Society of Servants of Mary\nPanakahalli. P.O, Thalavadi - 638 461\nErode (Dt), Tamil Nadu, S. India",
		'sanitize_callback' => 'sanitize_textarea_field',
	) );

	$wp_customize->add_control( 'som_address', array(
		'label'   => __( 'Office Address', 'servantsofmary' ),
		'section' => 'som_contact',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'som_reg_no', array(
		'default'           => 'S.9/1982',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'som_reg_no', array(
		'label'   => __( 'Registration Number', 'servantsofmary' ),
		'section' => 'som_contact',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'som_founding_year', array(
		'default'           => '1982',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'som_founding_year', array(
		'label'   => __( 'Founded / Serving Since (Year)', 'servantsofmary' ),
		'section' => 'som_contact',
		'type'    => 'text',
	) );

	// Impact Stats Section
	$wp_customize->add_section( 'som_stats', array(
		'title'    => __( 'Impact Stats (By the Numbers)', 'servantsofmary' ),
		'panel'    => 'som_front_page',
		'priority' => 9,
	) );

	$stats_defaults = array(
		'som_stats_years'         => '42+',
		'som_stats_years_label'   => __( 'Years of Service', 'servantsofmary' ),
		'som_stats_states'        => '5',
		'som_stats_states_label'  => __( 'States in India', 'servantsofmary' ),
		'som_stats_communities'   => '100+',
		'som_stats_communities_label' => __( 'Communities Served', 'servantsofmary' ),
		'som_stats_beneficiaries' => 'Thousands',
		'som_stats_beneficiaries_label' => __( 'Lives Touched', 'servantsofmary' ),
	);
	foreach ( $stats_defaults as $key => $default ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $default,
			'sanitize_callback' => 'sanitize_text_field',
		) );
	}
	$wp_customize->add_control( 'som_stats_years', array( 'label' => __( 'Years number', 'servantsofmary' ), 'section' => 'som_stats', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_stats_years_label', array( 'label' => __( 'Years label', 'servantsofmary' ), 'section' => 'som_stats', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_stats_states', array( 'label' => __( 'States number', 'servantsofmary' ), 'section' => 'som_stats', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_stats_states_label', array( 'label' => __( 'States label', 'servantsofmary' ), 'section' => 'som_stats', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_stats_communities', array( 'label' => __( 'Communities number', 'servantsofmary' ), 'section' => 'som_stats', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_stats_communities_label', array( 'label' => __( 'Communities label', 'servantsofmary' ), 'section' => 'som_stats', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_stats_beneficiaries', array( 'label' => __( 'Beneficiaries number', 'servantsofmary' ), 'section' => 'som_stats', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_stats_beneficiaries_label', array( 'label' => __( 'Beneficiaries label', 'servantsofmary' ), 'section' => 'som_stats', 'type' => 'text' ) );

	// SEO Section
	$wp_customize->add_section( 'som_seo', array(
		'title'       => __( 'SEO Settings', 'servantsofmary' ),
		'description' => __( 'Meta description and keywords for search engines. Leave blank to use site tagline or auto-generated text.', 'servantsofmary' ),
		'priority'    => 60,
	) );

	$wp_customize->add_setting( 'som_meta_description', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'som_meta_description', array(
		'label'       => __( 'Site Meta Description', 'servantsofmary' ),
		'description' => __( 'Brief site description for search results (about 150 characters).', 'servantsofmary' ),
		'section'     => 'som_seo',
		'type'        => 'textarea',
		'input_attrs' => array( 'maxlength' => 160 ),
	) );

	$wp_customize->add_setting( 'som_meta_keywords', array(
		'default'           => 'Servants of Mary, NGO, Tamil Nadu, India, charity, Society of Servants of Mary',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'som_meta_keywords', array(
		'label'       => __( 'Meta Keywords', 'servantsofmary' ),
		'description' => __( 'Comma-separated keywords (optional; many search engines ignore this).', 'servantsofmary' ),
		'section'     => 'som_seo',
		'type'        => 'textarea',
	) );
}
add_action( 'customize_register', 'som_customize_register' );
