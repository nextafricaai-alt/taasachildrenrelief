<?php
/**
 * Taasa Children Relief child theme.
 */

defined( 'ABSPATH' ) || exit;

require_once get_stylesheet_directory() . '/inc/content.php';

/** True when we are showing the redesigned homepage (and not the Elementor editor). */
function taasa_is_redesigned_home() {
	if ( ! is_front_page() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return false;
	}
	return true;
}

/** URL of a theme asset, versioned by file time so browsers fetch new deploys. */
function taasa_asset( $path ) {
	$file = get_stylesheet_directory() . '/assets/' . $path;
	$ver  = file_exists( $file ) ? filemtime( $file ) : '1';
	return get_stylesheet_directory_uri() . '/assets/' . $path . '?v=' . $ver;
}

/** Find a published page by slug, whatever its parent, so links survive a domain or menu change. */
function taasa_page_url( $slug ) {
	static $cache = array();
	if ( ! isset( $cache[ $slug ] ) ) {
		$found          = get_posts(
			array(
				'name'        => $slug,
				'post_type'   => 'page',
				'post_status' => 'publish',
				'numberposts' => 1,
			)
		);
		$cache[ $slug ] = $found ? get_permalink( $found[0] ) : home_url( '/' );
	}
	return $cache[ $slug ];
}

/** Print a photo from assets/img with its real dimensions. */
function taasa_photo( $photo, $sizes, $eager = false ) {
	printf(
		'<img src="%s" alt="%s" width="%d" height="%d" sizes="%s" decoding="async" %s>',
		esc_url( taasa_asset( 'img/' . $photo['file'] ) ),
		esc_attr( $photo['alt'] ),
		(int) $photo['w'],
		(int) $photo['h'],
		esc_attr( $sizes ),
		$eager ? 'fetchpriority="high"' : 'loading="lazy"'
	);
}

// Runs after Elementor's own template filter (priority 11).
add_filter(
	'template_include',
	function ( $template ) {
		return taasa_is_redesigned_home() ? get_stylesheet_directory() . '/home-redesign.php' : $template;
	},
	99
);

// The new homepage uses only its own stylesheet; Lenity and Elementor assets stay on other pages.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! taasa_is_redesigned_home() ) {
			return;
		}
		$keep = array( 'admin-bar', 'dashicons' );
		foreach ( wp_styles()->queue as $handle ) {
			if ( ! in_array( $handle, $keep, true ) ) {
				wp_dequeue_style( $handle );
			}
		}
		foreach ( wp_scripts()->queue as $handle ) {
			if ( 'admin-bar' !== $handle ) {
				wp_dequeue_script( $handle );
			}
		}
		wp_enqueue_style( 'taasa-home', taasa_asset( 'css/home.css' ), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters
	},
	PHP_INT_MAX
);

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		return taasa_is_redesigned_home() ? 'Taasa Children Relief | Support for vulnerable children in Uganda' : $title;
	},
	99
);

add_action(
	'wp_head',
	function () {
		if ( ! taasa_is_redesigned_home() ) {
			return;
		}
		$description = 'Taasa Children Relief supports vulnerable children and families in Uganda through education, health and nutrition, and climate action.';
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
		printf( "<meta property=\"og:title\" content=\"Taasa Children Relief\">\n<meta property=\"og:type\" content=\"website\">\n" );
		printf( "<meta property=\"og:description\" content=\"%s\">\n", esc_attr( $description ) );
		printf( "<meta property=\"og:url\" content=\"%s\">\n", esc_url( home_url( '/' ) ) );
		printf( "<meta property=\"og:image\" content=\"%s\">\n", esc_url( taasa_asset( 'img/share.jpg' ) ) );
		foreach ( array( 'onest', 'inter' ) as $font ) {
			printf(
				"<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n",
				esc_url( get_stylesheet_directory_uri() . "/assets/fonts/$font-latin-wght-normal.woff2" )
			);
		}
	},
	2
);
