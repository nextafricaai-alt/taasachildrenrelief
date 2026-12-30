<?php
/** Front controller: every page request arrives here (see .htaccess). */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/contact-form.php';
require __DIR__ . '/app/pages.php';

$path = trim( rawurldecode( (string) parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) ), '/' );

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

if ( 'editor' === $path || str_starts_with( $path, 'editor/' ) ) {
	require __DIR__ . '/app/editor/editor.php';
	run_editor( substr( $path, 7 ) );
	exit;
}

show_page( $path );
