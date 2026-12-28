<?php
/** Front controller: every page request arrives here (see .htaccess). */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/contact-form.php';

$path = trim( rawurldecode( (string) parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) ), '/' );
$slug = basename( $path );

// Addresses used by the old WordPress site.
$moved = array(
	'about-us1'                                             => '/about',
	'contact-us1'                                           => '/contact',
	'donation'                                              => '/donate',
	'donate-to-educate-a-child'                             => '/give/back-to-school',
	'donate-to-education'                                   => '/give/back-to-school',
	'image-gallery'                                         => '/gallery',
	'video-gallery'                                         => '/gallery',
	'what-we-do'                                            => '/programmes',
	'back-to-school-campaign'                               => '/give/back-to-school',
	'feed-a-vulnerable-child'                               => '/give/feed-a-child',
	'clean-water-valley-dams-campaign'                      => '/give/clean-water',
	'what-we-do__trashed/education-for-vulnerable-children' => '/programmes/education',
	'what-we-do__trashed/health-and-nutrition-program'      => '/programmes/health-and-nutrition',
	'what-we-do__trashed/climate-resilient-program'         => '/programmes/climate',
);
if ( isset( $moved[ $path ] ) ) {
	header( 'Location: ' . $moved[ $path ], true, 301 );
	exit;
}

if ( '' === $path ) {
	render( 'home', array( 'home' => content( 'home' ) ) );
} elseif ( 'about' === $path ) {
	render( 'about', array( 'about' => content( 'about' ), 'hero' => content( 'about' )['hero'], 'title' => 'About us' ) );
} elseif ( in_array( $path, array( 'programmes', 'donate', 'get-involved', 'gallery', 'faqs', 'contact' ), true ) ) {
	$page = content( 'pages' )[ str_replace( '-', '_', $path ) ];
	$form = array( 'values' => array(), 'errors' => array() );
	if ( 'POST' === $_SERVER['REQUEST_METHOD'] && 'contact' === $path ) {
		$form = handle_contact_form( $page['topics'], '/contact?sent=1#message' );
	} elseif ( 'POST' === $_SERVER['REQUEST_METHOD'] && 'get-involved' === $path ) {
		$questions = array_column( $page['ways'], 'fields', 'title' );
		$form      = handle_contact_form( array_keys( $questions ), '/get-involved?sent=1#ways', $questions );
	}
	render( $path, array( 'form' => $form, 'page' => $page, 'hero' => $page['hero'], 'title' => $page['title'], 'description' => $page['text'] ) );
} elseif ( "programmes/$slug" === $path && isset( content( 'programmes' )[ $slug ] ) ) {
	$programme = content( 'programmes' )[ $slug ];
	render( 'programme', array( 'slug' => $slug, 'programme' => $programme, 'hero' => $programme['hero'], 'title' => $programme['title'], 'description' => $programme['summary'] ) );
} elseif ( "give/$slug" === $path && isset( content( 'campaigns' )[ $slug ] ) ) {
	$campaign = content( 'campaigns' )[ $slug ];
	render( 'campaign', array( 'campaign' => $campaign, 'hero' => $campaign['hero'], 'title' => $campaign['heading'], 'description' => $campaign['intro'] ) );
} else {
	http_response_code( 404 );
	render( 'not-found', array( 'title' => 'Page not found' ) );
}
