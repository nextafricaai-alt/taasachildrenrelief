<?php
/** Helpers shared by every page. */

declare(strict_types=1);

/** Escape text for HTML. */
function e( string $text ): string {
	return htmlspecialchars( $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}

/** Everything the website editor saves: changes, history and the password. Deploys never touch this folder. */
const DATA_DIR = __DIR__ . '/data';

/** All site wording comes through here: app/content/<name>.json, with the editor's changes on top. */
function content( string $name ): array {
	return Content::get( $name );
}

final class Content {
	private static ?array $edits = null;
	private static array $cache  = array();

	public static function get( string $name ): array {
		return self::$cache[ $name ] ??= self::merge( self::shipped( $name ), self::edits()[ $name ] ?? array() );
	}

	/** The content as it comes with the site, without the editor's changes. */
	public static function shipped( string $name ): array {
		return json_decode( (string) file_get_contents( __DIR__ . "/content/$name.json" ), true, 512, JSON_THROW_ON_ERROR );
	}

	/** The editor's changes: only the parts that differ from the shipped content. */
	public static function edits(): array {
		if ( null === self::$edits ) {
			$file        = DATA_DIR . '/edits.json';
			$edits       = is_file( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array();
			self::$edits = is_array( $edits ) ? $edits : array();
			if ( ! is_array( $edits ) ) {
				error_log( 'Taasa: app/data/edits.json could not be read, showing the shipped content' );
			}
		}
		return self::$edits;
	}

	/** Read the changes from disk again, after waiting for another save to finish. */
	public static function reload(): void {
		self::$edits = null;
		self::$cache = array();
	}

	/** Use these changes for the rest of this request, for a preview or straight after saving. */
	public static function use( array $edits ): void {
		self::$edits = $edits;
		self::$cache = array();
	}

	/** Lists and photos are replaced whole; everything else is combined key by key. */
	public static function merge( array $base, array $edits ): array {
		if ( self::is_whole( $base ) || self::is_whole( $edits ) ) {
			return $edits ?: $base;
		}
		foreach ( $edits as $key => $value ) {
			$base[ $key ] = is_array( $value ) && is_array( $base[ $key ] ?? null ) && ! self::is_whole( $value ) ? self::merge( $base[ $key ], $value ) : $value;
		}
		return $base;
	}

	/** The parts of $new that differ from $base, so merge( $base, diff ) gives $new. */
	public static function diff( array $base, array $new ): array {
		if ( self::is_whole( $base ) || self::is_whole( $new ) ) {
			return $base === $new ? array() : $new;
		}
		$changes = array();
		foreach ( $new as $key => $value ) {
			$old = $base[ $key ] ?? null;
			if ( $old === $value ) {
				continue;
			}
			if ( is_array( $value ) && is_array( $old ) && ! self::is_whole( $value ) && ! self::is_whole( $old ) ) {
				$value = self::diff( $old, $value );
				if ( ! $value ) {
					continue;
				}
			}
			$changes[ $key ] = $value;
		}
		return $changes;
	}

	private static function is_whole( array $value ): bool {
		return array_is_list( $value ) || isset( $value['alt'] );
	}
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

/** The programmes that need support, listed under "Programmes" in the menu: address => name. */
function support_programmes(): array {
	$list = array();
	foreach ( content( 'campaigns' ) as $slug => $campaign ) {
		if ( ! empty( $campaign['programme'] ) ) {
			$list[ "/give/$slug" ] = $campaign['title'];
		}
	}
	return $list;
}

/** Render app/views/<view>.php inside the shared header and footer. */
function render( string $view, array $data = array() ): void {
	$site        = content( 'site' );
	$title       = null;
	$description = $site['description'];
	extract( $data );

	$nav      = array(
		'/programmes'   => 'Programmes',
		'/projects'     => 'Done projects',
		'/donate'       => 'Ways to give',
		'/get-involved' => 'Get involved',
		'/about'        => 'About us',
		'/contact'      => 'Contact',
	);
	$support  = support_programmes();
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
