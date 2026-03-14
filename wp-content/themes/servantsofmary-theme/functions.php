<?php
/**
 * Servants of Mary Theme Functions
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SOM_THEME_VERSION', '1.0' );
define( 'SOM_THEME_DIR', get_template_directory() );
define( 'SOM_THEME_URI', get_template_directory_uri() );

/**
 * Theme setup
 */
function som_theme_setup() {
	load_theme_textdomain( 'servantsofmary', SOM_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 180,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'servantsofmary' ),
		'footer'  => __( 'Footer Menu', 'servantsofmary' ),
	) );
}
add_action( 'after_setup_theme', 'som_theme_setup' );

/**
 * Enqueue scripts and styles
 */
function som_enqueue_assets() {
	wp_enqueue_style(
		'som-main',
		SOM_THEME_URI . '/assets/css/main.css',
		array(),
		SOM_THEME_VERSION
	);

	wp_enqueue_script(
		'som-hero-slider',
		SOM_THEME_URI . '/assets/js/hero-slider.js',
		array(),
		SOM_THEME_VERSION,
		true
	);

	wp_enqueue_script(
		'som-main',
		SOM_THEME_URI . '/assets/js/main.js',
		array(),
		SOM_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'som_enqueue_assets' );

/**
 * Get SVG icon for field of work
 *
 * @param string $icon Icon key (education, people, health, pastoral, aged, family)
 * @return string SVG markup
 */
function som_get_field_icon( $icon ) {
	$icons = array(
		'education' => '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/></svg>',
		'people'    => '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>',
		'health'    => '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 11h-4v4h-4v-4H6v-4h4V6h4v4h4v4z"/></svg>',
		'pastoral'  => '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>',
		'aged'      => '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>',
		'family'    => '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A2.01 2.01 0 0 0 18.06 7h-.12a2 2 0 0 0-1.9 1.37l-.86 2.58c1.08.6 1.82 1.73 1.82 3.05v5h2zm-7.5-4.5c0 1.11-.9 2-2 2s-2-.89-2-2 .9-2 2-2 2 .89 2 2zM5.5 6c1.11 0 2-.89 2-2s-.89-2-2-2-2 .89-2 2 .89 2 2 2zm2 16v-7H9V9c0-1.1.9-2 2-2h2c1.1 0 2 .9 2 2v6h-1.5v7h-5z"/></svg>',
	);
	return isset( $icons[ $icon ] ) ? $icons[ $icon ] : '';
}

/**
 * Site visitor counter - increments on each front-end page view
 */
function som_increment_visitor_count() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	$count = (int) get_option( 'som_visitor_count', 0 );
	$count++;
	update_option( 'som_visitor_count', $count );
}
add_action( 'template_redirect', 'som_increment_visitor_count', 1 );

/**
 * Get visitor count for display (returns integer; format in template)
 */
function som_get_visitor_count() {
	return (int) get_option( 'som_visitor_count', 0 );
}

/**
 * Create "News and Updates" category on theme activation
 */
function som_create_news_updates_category() {
	$cat = get_term_by( 'slug', 'news-updates', 'category' );
	if ( ! $cat ) {
		wp_insert_term(
			__( 'News and Updates', 'servantsofmary' ),
			'category',
			array( 'slug' => 'news-updates', 'description' => __( 'Posts in this category appear in the News & Updates section on the homepage.', 'servantsofmary' ) )
		);
	}
}
add_action( 'after_switch_theme', 'som_create_news_updates_category' );
add_action( 'init', 'som_create_news_updates_category', 999 );

/**
 * Include theme components
 */
require_once SOM_THEME_DIR . '/inc/customizer.php';
require_once SOM_THEME_DIR . '/inc/front-page-sections.php';
require_once SOM_THEME_DIR . '/inc/custom-post-types.php';
require_once SOM_THEME_DIR . '/inc/seo.php';
