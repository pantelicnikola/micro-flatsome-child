<?php
/**
 * Flatsome Child Theme — funkcije
 *
 * Ovde idu prilagođene PHP funkcije za micro.rs.
 * Glavna (parent) Flatsome tema sama učitava svoj CSS i JS;
 * mi samo dodajemo učitavanje child style.css-a (sa prioritetom 100,
 * da se učita posle parent stilova i može da ih nadjača).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Bez direktnog pristupa.
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'flatsome-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);
}, 100 );
