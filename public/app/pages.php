<?php
/** Which page belongs to which address. Used by visitors and by the editor's preview. */

declare(strict_types=1);

/** Show the page at $path, for example "about" or "give/clean-water". */
function show_page( string $path ): void {
	$slug = basename( $path );

	if ( '' === $path ) {
		render( 'home', array( 'home' => content( 'home' ) ) );
	} elseif ( 'about' === $path ) {
		render( 'about', array( 'about' => content( 'about' ), 'hero' => content( 'about' )['hero'], 'title' => 'About us' ) );
	} elseif ( in_array( $path, array( 'programmes', 'projects', 'donate', 'get-involved', 'gallery', 'faqs', 'contact' ), true ) ) {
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
		$form     = array( 'values' => array(), 'errors' => array() );
		if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $campaign['form'] ) ) {
			$form = handle_contact_form( array( $campaign['title'] ), "/$path?sent=1#message", array( $campaign['title'] => $campaign['form']['fields'] ) );
		}
		render( 'campaign', array( 'form' => $form, 'campaign' => $campaign, 'hero' => $campaign['hero'], 'title' => $campaign['heading'], 'description' => $campaign['intro'] ) );
	} else {
		http_response_code( 404 );
		render( 'not-found', array( 'title' => 'Page not found' ) );
	}
}

/** The list of pages that search engines read. */
function show_sitemap(): void {
	$pages = array( '/', '/about', '/programmes', '/projects', '/donate', '/get-involved', '/gallery', '/faqs', '/contact' );
	foreach ( array_keys( content( 'programmes' ) ) as $slug ) {
		$pages[] = "/programmes/$slug";
	}
	foreach ( array_keys( content( 'campaigns' ) ) as $slug ) {
		$pages[] = "/give/$slug";
	}
	header( 'Content-Type: application/xml; charset=utf-8' );
	echo '<?xml version="1.0" encoding="UTF-8"?>', "\n", '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
	foreach ( $pages as $page ) {
		echo '<url><loc>', e( content( 'site' )['url'] . $page ), "</loc></url>\n";
	}
	echo "</urlset>\n";
}
