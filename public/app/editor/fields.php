<?php
/** Turns content into what the editor's form shows, and checks what comes back. */

declare(strict_types=1);

function value_at( array $data, string $at ): mixed {
	foreach ( explode( '.', $at ) as $key ) {
		$data = is_array( $data ) ? ( $data[ $key ] ?? null ) : null;
	}
	return $data;
}

function set_at( array &$data, string $at, mixed $value ): void {
	$place = &$data;
	foreach ( explode( '.', $at ) as $key ) {
		$place = &$place[ $key ];
	}
	$place = $value;
}

/** All content files a section uses, with these changes applied: array( 'about' => ... ). */
function section_files( array $section ): array {
	$files = array();
	foreach ( $section['fields'] as $field ) {
		$name           = explode( '.', $field['at'] )[0];
		$files[ $name ] = content( $name );
	}
	return $files;
}

/** The values of a section as the form needs them, by field. */
function section_values( array $section ): array {
	$files  = section_files( $section );
	$values = array();
	foreach ( $section['fields'] as $field ) {
		$values[ $field['at'] ] = form_value( $field, value_at( $files, $field['at'] ) );
	}
	return $values;
}

function form_value( array $field, mixed $value ): mixed {
	if ( 'photo' === $field['type'] ) {
		return array( 'file' => $value['file'] ?? '', 'alt' => $value['alt'] ?? '' ) + ( empty( $field['focus'] ) ? array() : array( 'focus' => $value['focus'] ?? '50% 50%' ) );
	}
	if ( 'list' !== $field['type'] ) {
		return (string) $value;
	}
	$items = array();
	foreach ( (array) $value as $n => $item ) {
		if ( isset( $field['item'] ) ) {
			$items[] = form_value( array( 'type' => $field['item'] ), $item );
			continue;
		}
		// "from" remembers which item this was, so settings the form does not show stay with it.
		$group = array( 'from' => $n );
		foreach ( $field['fields'] as $part ) {
			$group[ $part['at'] ] = form_value( $part, '' === $part['at'] ? $item : ( $item[ $part['at'] ] ?? null ) );
		}
		$items[] = $group;
	}
	return $items;
}

/** Changes when someone else publishes the same section. */
function section_version( array $section ): string {
	return sha1( to_json( section_values( $section ) ) );
}

/**
 * Put submitted values into the content files. Problems are added to $errors by field;
 * the returned files hold the best version of everything, which is what a preview shows.
 */
function apply_values( array $section, array $input, array &$errors ): array {
	$files = section_files( $section );
	foreach ( $section['fields'] as $field ) {
		$old = value_at( $files, $field['at'] );
		set_at( $files, $field['at'], read_value( $field, $input[ $field['at'] ] ?? null, $old, $field['at'], $errors ) );
	}
	return $files;
}

function read_value( array $field, mixed $in, mixed $old, string $where, array &$errors ): mixed {
	return match ( $field['type'] ) {
		'photo' => read_photo( $field, $in, $old, $where, $errors ),
		'list'  => read_list( $field, $in, $old, $where, $errors ),
		default => read_text( $field, $in, $where, $errors ),
	};
}

function read_text( array $field, mixed $in, string $where, array &$errors ): string {
	$text = is_string( $in ) && mb_check_encoding( $in, 'UTF-8' ) ? trim( (string) preg_replace( '/[\s\x00-\x1F\x7F]+/u', ' ', $in ) ) : '';
	$max  = $field['max'] ?? array( 'long' => 1500, 'url' => 500, 'email' => 254 )[ $field['type'] ] ?? 200;

	if ( '' === $text ) {
		if ( empty( $field['optional'] ) ) {
			$errors[ $where ] = 'Fill in this box.';
		}
	} elseif ( mb_strlen( $text ) > $max ) {
		$errors[ $where ] = "Shorten this to $max characters or fewer.";
	} elseif ( 'url' === $field['type'] && ( ! preg_match( '#^https://[^/\s]+\.[^\s]+$#', $text ) || ! filter_var( $text, FILTER_VALIDATE_URL ) ) ) {
		$errors[ $where ] = 'Enter the full address, starting with https://';
		return '';
	} elseif ( 'email' === $field['type'] && ! filter_var( $text, FILTER_VALIDATE_EMAIL ) ) {
		$errors[ $where ] = 'Enter a full email address, like name@example.com.';
	} elseif ( 'choice' === $field['type'] && ! isset( $field['options'][ $text ] ) ) {
		$errors[ $where ] = 'Choose one of the options.';
		return (string) array_key_first( $field['options'] );
	}
	return $text;
}

function read_photo( array $field, mixed $in, mixed $old, string $where, array &$errors ): array {
	$old   = is_array( $old ) ? $old : array();
	$in    = is_array( $in ) ? $in : array();
	$photo = $old;
	$file  = $in['file'] ?? '';
	if ( '' === $file && ! empty( $field['optional'] ) ) {
		return array();
	}
	if ( ! is_string( $file ) || ! in_array( $file, photo_files(), true ) ) {
		$errors[ $where ] = 'Choose a photo.';
		$file             = $old['file'] ?? 'logo-dark.png';
	}
	$photo['file'] = $file;
	// A portrait has the person's name beside it, so it needs no description.
	$photo['alt']  = false === ( $field['describe'] ?? true ) ? '' : read_text( array( 'type' => 'text', 'max' => 250 ), $in['alt'] ?? null, "$where/alt", $errors );
	if ( isset( $errors[ "$where/alt" ] ) && '' === $photo['alt'] ) {
		$errors[ "$where/alt" ] = 'Describe the photo, for people who cannot see it.';
	}

	$same_file = $file === ( $old['file'] ?? null );
	if ( ! $same_file ) {
		unset( $photo['small'] );
		$small = small_photo( $file );
		if ( ! empty( $field['wide'] ) && $small ) {
			$photo['small'] = $small;
		}
	}
	if ( empty( $field['focus'] ) ) {
		return $photo;
	}
	$focus = $in['focus'] ?? null;
	if ( $same_file && $focus === ( $old['focus'] ?? null ) ) {
		return $photo;
	}
	// A new photo or a new middle point: the settings made for the old one no longer fit.
	if ( ! is_string( $focus ) || ! preg_match( '/^(100|\d{1,2})% (100|\d{1,2})%$/', $focus ) ) {
		$focus = '50% 50%';
	}
	$photo['focus'] = $focus;
	foreach ( array( 'focus_tablet', 'focus_phone' ) as $key ) {
		if ( isset( $photo[ $key ] ) ) {
			$photo[ $key ] = $focus;
		}
	}
	foreach ( array( 'zoom', 'zoom_phone' ) as $key ) {
		if ( isset( $photo[ $key ] ) && ! $same_file ) {
			$photo[ $key ] = 1;
		}
	}
	return $photo;
}

function read_list( array $field, mixed $in, mixed $old, string $where, array &$errors ): array {
	$in    = is_array( $in ) ? array_values( $in ) : array();
	$old   = is_array( $old ) ? $old : array();
	$count = count( $in );
	if ( $count < $field['min'] ) {
		$errors[ $where ] = 1 === $field['min'] ? "Add at least one {$field['one']}." : "This needs {$field['min']}.";
	} elseif ( $count > $field['max'] ) {
		$errors[ $where ] = "Use at most {$field['max']}.";
		$in               = array_slice( $in, 0, $field['max'] );
	}

	$items = array();
	foreach ( $in as $n => $item ) {
		if ( isset( $field['item'] ) ) {
			$before = null;
			if ( 'photo' === $field['item'] ) {
				foreach ( $old as $photo ) {
					$before = $photo['file'] === ( $item['file'] ?? null ) ? $photo : $before;
				}
			}
			$items[] = read_value( array( 'type' => $field['item'] ), $item, $before, "$where/$n", $errors );
			continue;
		}
		$item  = is_array( $item ) ? $item : array();
		$group = is_int( $item['from'] ?? null ) ? ( $old[ $item['from'] ] ?? array() ) : array();
		foreach ( $field['fields'] as $part ) {
			$key = $part['at'];
			if ( '' === $key ) {
				$group = read_value( $part, $item[ $key ] ?? null, $group, "$where/$n/", $errors );
				continue;
			}
			$value = read_value( $part, $item[ $key ] ?? null, $group[ $key ] ?? null, "$where/$n/$key", $errors );
			if ( array() === $value && ! empty( $part['optional'] ) ) {
				unset( $group[ $key ] );
			} else {
				$group[ $key ] = $value;
			}
		}
		$items[] = $group;
	}
	if ( isset( $field['unique'] ) ) {
		$names = array_column( $items, $field['unique'] );
		foreach ( $names as $n => $name ) {
			if ( array_search( $name, $names, true ) !== $n ) {
				$errors[ "$where/$n/{$field['unique']}" ] ??= 'Use a different name for each one.';
			}
		}
	}
	return $items;
}
