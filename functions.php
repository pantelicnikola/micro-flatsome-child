<?php
/**
 * Flatsome Child Theme — funkcije
 *
 * Ovde idu prilagođene PHP funkcije za micro.rs.
 * Glavna (parent) Flatsome tema sama učitava svoj CSS i JS;
 * mi samo dodajemo učitavanje child style.css-a (sa prioritetom 100,
 * da se učita posle parent stilova i može da ih nadjаča).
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

// Postavi custom placeholder za hero search box
add_action( 'wp_footer', function () {
	?>
	<script>
	if (typeof jQuery !== 'undefined') {
		jQuery(document).ready(function($) {
			var sel = '.hero-search input, .ux-banner input[type="search"], .banner-inner input[type="search"]';
			$(sel).attr('placeholder', 'Pretraži po nazivu, modelu ili šifri');
		});
	}
	</script>
	<?php
} );
