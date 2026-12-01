<?php
/**
 * Digital Stride theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DIGITALSTRIDE_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function digitalstride_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'digitalstride' ),
			'footer'  => __( 'Footer Menu', 'digitalstride' ),
		)
	);
}
add_action( 'after_setup_theme', 'digitalstride_setup' );

/**
 * Enqueue styles and scripts.
 */
function digitalstride_assets() {
	wp_enqueue_style( 'digitalstride-style', get_stylesheet_uri(), array(), DIGITALSTRIDE_VERSION );
	wp_enqueue_style( 'digitalstride-main', get_template_directory_uri() . '/assets/css/main.css', array( 'digitalstride-style' ), DIGITALSTRIDE_VERSION );
	wp_enqueue_script( 'digitalstride-main', get_template_directory_uri() . '/assets/js/main.js', array(), DIGITALSTRIDE_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'digitalstride_assets' );
