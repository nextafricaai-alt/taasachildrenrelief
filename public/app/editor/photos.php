<?php
/** The photo library: the photos that come with the site and the ones uploaded in the editor. */

declare(strict_types=1);

const PHOTO_DIR = __DIR__ . '/../../assets/img';

/** Every photo that can be chosen, newest uploads first. */
function photo_files(): array {
	static $files = null;
	if ( null === $files ) {
		$names = fn( string $folder ): array => array_values( array_filter( array_map( 'basename', glob( PHOTO_DIR . "/$folder*.webp" ) ?: array() ), fn( $name ) => ! preg_match( '/-small\.webp$|^(sign|video-poster)\.webp$/', $name ) ) );
		$own   = $names( 'uploads/' );
		usort( $own, fn( $a, $b ) => filemtime( PHOTO_DIR . "/uploads/$b" ) <=> filemtime( PHOTO_DIR . "/uploads/$a" ) );
		$files = array_merge( array_map( fn( $name ) => "uploads/$name", $own ), $names( '' ) );
	}
	return $files;
}

function small_photo( string $file ): ?string {
	$small = str_replace( '.webp', '-small.webp', $file );
	return $small !== $file && is_file( PHOTO_DIR . "/$small" ) ? $small : null;
}

/** What the editor's photo picker needs. */
function photo_library(): array {
	return array_map(
		fn( string $file ): array => array( 'file' => $file, 'url' => asset( "img/$file" ), 'thumb' => asset( 'img/' . ( small_photo( $file ) ?? $file ) ), 'own' => str_starts_with( $file, 'uploads/' ) ),
		photo_files()
	);
}

/**
 * Save an uploaded photo. It is redrawn as a new WebP file, which removes everything else in it,
 * such as the place it was taken. Returns the new file name, or throws DomainException with a message to show.
 */
function save_photo( string $bytes, string $name ): string {
	$info = $bytes ? @getimagesizefromstring( $bytes ) : false;
	if ( ! $info || ! in_array( $info[2], array( IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP ), true ) ) {
		throw new DomainException( 'That file is not a photo we can use. Choose a JPG, PNG or WebP file.' );
	}
	if ( $info[0] * $info[1] > 26000000 ) {
		throw new DomainException( 'That photo is too large. Make it smaller first.' );
	}
	if ( max( $info[0], $info[1] ) < 400 ) {
		throw new DomainException( 'That photo is too small to look sharp. Choose one with a longest side of at least 400 pixels.' );
	}
	@ini_set( 'memory_limit', '512M' );
	$image = @imagecreatefromstring( $bytes );
	if ( ! $image ) {
		throw new DomainException( 'That photo could not be opened. Try another one.' );
	}

	$name = trim( (string) preg_replace( '/[^a-z0-9]+/', '-', strtolower( pathinfo( $name, PATHINFO_FILENAME ) ) ), '-' );
	$name = trim( substr( $name, 0, 40 ), '-' ) ?: 'photo';
	$base = 'uploads/' . preg_replace( '/-small$/', '', $name ) . '-' . bin2hex( random_bytes( 4 ) );
	foreach ( array( '-small' => 900, '' => 1920 ) as $suffix => $longest ) {
		$scale  = min( 1, $longest / max( $info[0], $info[1] ) );
		$width  = max( 1, (int) round( $info[0] * $scale ) );
		$height = max( 1, (int) round( $info[1] * $scale ) );
		$copy   = imagecreatetruecolor( $width, $height );
		imagefill( $copy, 0, 0, imagecolorallocate( $copy, 255, 255, 255 ) );
		imagecopyresampled( $copy, $image, 0, 0, 0, 0, $width, $height, $info[0], $info[1] );
		ob_start();
		$done = imagewebp( $copy, null, 80 );
		$webp = (string) ob_get_clean();
		if ( ! $done || '' === $webp ) {
			throw new RuntimeException( 'Could not make a WebP photo' );
		}
		write_file( PHOTO_DIR . "/$base$suffix.webp", $webp );
	}
	return "$base.webp";
}

/** Titles of the screens that use a photo. */
function photo_used_in( string $file ): array {
	$used = array();
	foreach ( editor_sections() as $section ) {
		if ( str_contains( to_json( section_values( $section ) ), to_json( $file ) ) ) {
			$used[] = $section['title'];
		}
	}
	return $used;
}

/** Delete an uploaded photo for good. */
function delete_photo( string $file ): void {
	if ( ! str_starts_with( $file, 'uploads/' ) || ! in_array( $file, photo_files(), true ) ) {
		throw new DomainException( 'Only photos you uploaded here can be deleted.' );
	}
	$used = photo_used_in( $file );
	if ( $used ) {
		throw new DomainException( 'This photo is still used in: ' . implode( ', ', $used ) . '. Replace it there first.' );
	}
	$small = small_photo( $file );
	unlink( PHOTO_DIR . "/$file" );
	if ( $small ) {
		unlink( PHOTO_DIR . "/$small" );
	}
}

/** Photos these changes use that no longer exist. */
function missing_photos( array $edits ): array {
	$missing = array();
	array_walk_recursive(
		$edits,
		function ( $value, $key ) use ( &$missing ): void {
			if ( 'file' === $key && str_starts_with( (string) $value, 'uploads/' ) && ! is_file( PHOTO_DIR . "/$value" ) ) {
				$missing[] = $value;
			}
		}
	);
	return $missing;
}
