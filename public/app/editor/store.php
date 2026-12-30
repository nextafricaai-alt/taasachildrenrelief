<?php
/** The editor's files in app/data: changes, history, password, sign-in attempts. */

declare(strict_types=1);

const HISTORY_KEPT = 60;

/** Changing these needs the password again, because they decide where donors' money goes. */
const PAYMENT_KEYS = array( 'donate_url', 'bank' );

/** Write a file in one step, so visitors never read a half-written one. */
function write_file( string $file, string $text ): void {
	if ( ! is_dir( dirname( $file ) ) && ! @mkdir( dirname( $file ), 0755, true ) && ! is_dir( dirname( $file ) ) ) {
		throw new RuntimeException( 'Could not create ' . dirname( $file ) );
	}
	$part = $file . '.' . bin2hex( random_bytes( 4 ) ) . '.part';
	if ( strlen( $text ) !== file_put_contents( $part, $text ) || ! rename( $part, $file ) ) {
		@unlink( $part );
		throw new RuntimeException( "Could not write $file" );
	}
}

function to_json( mixed $value ): string {
	return json_encode( $value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR );
}

/** Run $work while no other request can save. */
function while_locked( callable $work ): mixed {
	if ( ! is_dir( DATA_DIR ) ) {
		@mkdir( DATA_DIR, 0755, true );
	}
	$lock = fopen( DATA_DIR . '/lock', 'c' );
	if ( ! $lock || ! flock( $lock, LOCK_EX ) ) {
		throw new RuntimeException( 'Could not lock app/data' );
	}
	try {
		return $work();
	} finally {
		flock( $lock, LOCK_UN );
		fclose( $lock );
	}
}

/** Publish new changes and keep the previous ones in the history. $what says which screen was changed. */
function publish_edits( array $edits, string $what ): void {
	// Microseconds keep the order right when two saves follow each other quickly.
	$id = gmdate( 'Ymd-His' ) . substr( sprintf( '%.6F', fmod( microtime( true ), 1 ) ), 1 ) . '-' . bin2hex( random_bytes( 2 ) );
	write_file( DATA_DIR . "/history/$id.json", to_json( array( 'time' => time(), 'what' => $what, 'edits' => Content::edits() ) ) );
	write_file( DATA_DIR . '/edits.json', to_json( $edits ) );
	Content::use( $edits );
	foreach ( array_slice( history_files(), HISTORY_KEPT ) as $old ) {
		unlink( $old );
	}
}

/** Newest first. */
function history_files(): array {
	$files = glob( DATA_DIR . '/history/*.json' ) ?: array();
	rsort( $files );
	return $files;
}

function history(): array {
	$entries = array();
	foreach ( history_files() as $file ) {
		$entry = json_decode( (string) file_get_contents( $file ), true );
		if ( is_array( $entry ) ) {
			$entries[ basename( $file, '.json' ) ] = $entry;
		}
	}
	return $entries;
}

/** The payment details as visitors would see them with these changes. */
function payment_details( array $edits ): array {
	return array_intersect_key( Content::merge( Content::shipped( 'site' ), $edits['site'] ?? array() ), array_flip( PAYMENT_KEYS ) );
}

function account(): ?array {
	$file = DATA_DIR . '/account.json';
	$data = is_file( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null;
	return is_array( $data ) && is_string( $data['password'] ?? null ) ? $data : null;
}

/** Why a new password is not good enough, or null when it is fine. */
function password_problem( string $password, string $again ): ?string {
	if ( mb_strlen( $password ) < 12 ) {
		return 'Use at least 12 characters. Three or four unrelated words work well.';
	}
	// bcrypt ignores everything after 72 bytes.
	if ( strlen( $password ) > 72 || str_contains( $password, "\0" ) ) {
		return 'That password is too long. Use at most 72 characters.';
	}
	return $password === $again ? null : 'The two passwords are not the same.';
}

function set_password( string $password ): void {
	write_file( DATA_DIR . '/account.json', to_json( array( 'password' => password_hash( $password, PASSWORD_BCRYPT, array( 'cost' => 12 ) ) ) ) );
	@unlink( DATA_DIR . '/setup-code.txt' );
}

/** The one-time code for choosing the first password. Only someone with access to the hosting account can read it. */
function setup_code(): string {
	$file = DATA_DIR . '/setup-code.txt';
	if ( ! is_file( $file ) ) {
		$letters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
		$code    = '';
		for ( $i = 0; $i < 12; $i++ ) {
			$code .= ( $i && 0 === $i % 4 ? '-' : '' ) . $letters[ random_int( 0, 31 ) ];
		}
		write_file( $file, $code );
	}
	return trim( (string) file_get_contents( $file ) );
}

/**
 * Check a secret, allowing eight wrong tries in fifteen minutes from one address.
 * Each try is counted before the check, so many at the same moment cannot slip past.
 * Returns true, false, or null when there were too many tries.
 */
function check_secret( callable $matches ): ?bool {
	$who     = hash( 'sha256', DATA_DIR . ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$file    = DATA_DIR . '/attempts.json';
	$read    = function () use ( $file ): array {
		$all = is_file( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array();
		$all = array_map( fn( $times ) => array_values( array_filter( (array) $times, fn( $time ) => $time > time() - 900 ) ), is_array( $all ) ? $all : array() );
		return array_filter( $all );
	};
	$allowed = while_locked(
		function () use ( $read, $file, $who ): bool {
			$all = $read();
			if ( count( $all[ $who ] ?? array() ) >= 8 ) {
				return false;
			}
			$all[ $who ][] = time();
			write_file( $file, to_json( $all ) );
			return true;
		}
	);
	if ( ! $allowed ) {
		return null;
	}
	if ( ! $matches() ) {
		return false;
	}
	while_locked(
		function () use ( $read, $file, $who ): void {
			$all = $read();
			unset( $all[ $who ] );
			write_file( $file, to_json( $all ) );
		}
	);
	return true;
}

function check_password( string $password ): ?bool {
	return check_secret( fn(): bool => password_verify( $password, account()['password'] ?? '' ) );
}
