<?php
/** Front controller: every page request arrives here (see .htaccess). */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/contact-form.php';
require __DIR__ . '/app/pages.php';

$path = trim( rawurldecode( (string) parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) ), '/' );

// Addresses used by the two old WordPress sites (this domain and sparkytours.com, which forwards here).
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
	'testimonials'                                          => '/about',
	'testimonial'                                           => '/about',
	'about-ieyawe-uganda'                                   => '/about',
	'porfolio'                                              => '/projects',
	'contact-2'                                             => '/contact',
	'faq'                                                   => '/faqs',
	'become-a-volunteer'                                    => '/get-involved',
	'our-programs'                                          => '/programmes',
	'our-programs/girl-child-support'                       => '/programmes',
	'our-programs/youth-skilling'                           => '/programmes',
	'our-programs/women-empowerment'                        => '/programmes',
	'campaigns'                                             => '/donate',
	'campaigns-grid'                                        => '/donate',
	'donor-dashboard'                                       => '/donate',
	'donation-failed'                                       => '/donate',
	'donation-confirmation'                                 => '/donate',
	'donor-dashboard-2'                                     => '/donate',
	'donation-failed-2'                                     => '/donate',
	'donation-confirmation-2'                               => '/donate',
	'home'                                                  => '/',
	'home-1'                                                => '/',
	'home-2'                                                => '/',
	'home-3'                                                => '/',
	'home-edit'                                             => '/',
	'home-slider'                                           => '/',
	'home-video'                                            => '/',
	'elementor-17303'                                       => '/',
	'blog'                                                  => '/',
	'news'                                                  => '/',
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

if ( 'sitemap.xml' === $path ) {
	show_sitemap();
	exit;
}

show_page( $path );
