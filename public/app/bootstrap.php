<?php
/** Helpers shared by every page. */

declare(strict_types=1);

/** Escape text for HTML. */
function e( string $text ): string {
	return htmlspecialchars( $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}

/** Read app/content/<name>.json. All site wording comes through here. */
function content( string $name ): array {
	static $cache = array();
	if ( ! isset( $cache[ $name ] ) ) {
		$json           = file_get_contents( __DIR__ . "/content/$name.json" );
		$cache[ $name ] = json_decode( (string) $json, true, 512, JSON_THROW_ON_ERROR );
	}
	return $cache[ $name ];
}

/** URL of a file in /assets, versioned so browsers fetch new deploys. */
function asset( string $path ): string {
	$file = dirname( __DIR__ ) . "/assets/$path";
	return "/assets/$path?v=" . ( is_file( $file ) ? filemtime( $file ) : 0 );
}

/** Print a photo ({file, alt}) with its real dimensions. A full-width photo can add {small} for phones. */
function photo( array $photo, bool $eager = false ): void {
	$size = @getimagesize( dirname( __DIR__ ) . '/assets/img/' . $photo['file'] );
	$srcset = '';
	if ( $size && isset( $photo['small'] ) ) {
		$small  = getimagesize( dirname( __DIR__ ) . '/assets/img/' . $photo['small'] );
		$srcset = sprintf( 'srcset="%s %dw, %s %dw" sizes="100vw"', e( asset( 'img/' . $photo['small'] ) ), $small[0], e( asset( 'img/' . $photo['file'] ) ), $size[0] );
	}
	printf(
		'<img src="%s" %s alt="%s" %s decoding="async" %s>',
		e( asset( 'img/' . $photo['file'] ) ),
		$srcset,
		e( $photo['alt'] ),
		$size ? $size[3] : '',
		$eager ? 'fetchpriority="high"' : 'loading="lazy"'
	);
}

/** Link that opens an email to the charity with a subject filled in. */
function mail_link( string $subject ): string {
	return 'mailto:' . content( 'site' )['email'] . '?subject=' . rawurlencode( $subject );
}

/** Render app/views/<view>.php inside the shared header and footer. */
function render( string $view, array $data = array() ): void {
	$site        = content( 'site' );
	$title       = null;
	$description = $site['description'];
	extract( $data );

	$nav      = array(
		'/programmes'   => 'What we do',
		'/donate'       => 'Ways to give',
		'/get-involved' => 'Get involved',
		'/about'        => 'About us',
		'/contact'      => 'Contact',
	);
	$more_nav = array(
		'/gallery' => 'Gallery',
		'/faqs'    => 'Questions and answers',
	);
	$path     = '/' . trim( (string) parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ), '/' );

	header( 'Content-Type: text/html; charset=utf-8' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	// Keep the temporary address out of search results.
	if ( preg_match( '/\.hostingersite\.com$/i', $_SERVER['HTTP_HOST'] ?? '' ) ) {
		header( 'X-Robots-Tag: noindex, nofollow' );
	}

	require __DIR__ . '/views/header.php';
	require __DIR__ . "/views/$view.php";
	require __DIR__ . '/views/footer.php';
}
