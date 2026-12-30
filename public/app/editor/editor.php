<?php
/**
 * The website editor at /editor. Changes are saved in app/data (see store.php), on top of the content files.
 * To choose a new password when the old one is lost, delete app/data/account.json on the server.
 */

declare(strict_types=1);

require __DIR__ . '/store.php';
require __DIR__ . '/fields.php';
require __DIR__ . '/photos.php';
require __DIR__ . '/schema.php';

/** Stop with a JSON answer. */
function answer( array $data, int $status = 200 ): never {
	http_response_code( $status );
	header( 'Content-Type: application/json; charset=utf-8' );
	echo json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE );
	exit;
}

function go_to( string $address ): never {
	header( "Location: $address", true, 303 );
	exit;
}

/** Show app/editor/views/<view>.php. */
function editor_view( string $view, array $data = array() ): never {
	extract( $data );
	header( 'Content-Type: text/html; charset=utf-8' );
	require __DIR__ . "/views/$view.php";
	exit;
}

/** Browsers always say which website a form or script was sent from. Refuse anything that is not this one. */
function sent_from_here(): bool {
	$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
	return '' !== $origin && preg_replace( '#^https?://#', '', $origin ) === ( $_SERVER['HTTP_HOST'] ?? '' );
}

function start_editor_session(): void {
	$folder = DATA_DIR . '/sessions';
	if ( ! is_dir( $folder ) ) {
		@mkdir( $folder, 0700, true );
	}
	$local = (bool) preg_match( '/^(localhost|127\.0\.0\.1)(:\d+)?$/', $_SERVER['HTTP_HOST'] ?? '' );
	session_save_path( $folder );
	session_name( 'taasa_editor' );
	session_start(
		array(
			'cookie_path'      => '/editor',
			'cookie_httponly'  => true,
			'cookie_secure'    => ! $local,
			'cookie_samesite'  => 'Strict',
			'use_strict_mode'  => true,
			'use_only_cookies' => true,
			'gc_maxlifetime'   => 43200,
			'gc_probability'   => 1,
			'gc_divisor'       => 50,
			'cache_limiter'    => '',
		)
	);
}

/** Signed in, less than 12 hours ago, and the password has not changed since. */
function signed_in(): bool {
	$account = account();
	return $account && ( $_SESSION['account'] ?? '' ) === sha1( $account['password'] ) && ( $_SESSION['since'] ?? 0 ) > time() - 43200;
}

function sign_in(): void {
	session_regenerate_id( true );
	$_SESSION = array( 'account' => sha1( account()['password'] ), 'since' => time() );
}

function run_editor( string $page ): void {
	// Warnings go to the server's log, not into the answers. The local preview shows them.
	if ( ! isset( $_SERVER['PREVIEW_MAIL'] ) ) {
		ini_set( 'display_errors', '0' );
	}
	header( 'Cache-Control: no-store' );
	header( 'X-Robots-Tag: noindex, nofollow' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: same-origin' );
	header( "Content-Security-Policy: frame-ancestors 'none'; object-src 'none'; base-uri 'none'; form-action 'self'" );

	$post = 'POST' === $_SERVER['REQUEST_METHOD'];
	$json = in_array( $page, array( 'save', 'preview', 'upload', 'delete-photo', 'restore' ), true );
	if ( $post && ! sent_from_here() ) {
		http_response_code( 403 );
		exit( 'This request did not come from the editor.' );
	}

	try {
		start_editor_session();
		if ( ! account() ) {
			$json ? answer( array( 'signed_out' => true ), 401 ) : first_password( $post );
		}
		if ( ! signed_in() ) {
			$json ? answer( array( 'signed_out' => true ), 401 ) : sign_in_page( $post );
		}
		if ( $post ) {
			match ( $page ) {
				'save'         => save_section( request_data() ),
				'preview'      => preview( request_data() ),
				'upload'       => upload(),
				'delete-photo' => remove_photo( request_data() ),
				'restore'      => restore( request_data() ),
				'password'     => change_password(),
				'sign-out'     => sign_out(),
				default        => go_to( '/editor' ),
			};
		}
		if ( 'history' === $page ) {
			editor_view( 'history', array( 'entries' => history() ) );
		}
		if ( 'password' === $page ) {
			editor_view( 'password', array( 'error' => null, 'done' => isset( $_GET['done'] ) ) );
		}
		if ( 'copy' === $page ) {
			download_copy();
		}
		$sections = editor_sections();
		$page     = '' === $page ? 'home' : $page;
		if ( ! isset( $sections[ $page ] ) ) {
			go_to( '/editor' );
		}
		editor_view( 'section', array( 'key' => $page, 'section' => $sections[ $page ] ) );
	} catch ( RuntimeException $problem ) {
		error_log( 'Taasa editor: ' . $problem->getMessage() );
		$message = 'The website could not save that on the server. Nothing was changed. Please try again.';
		if ( $json ) {
			answer( array( 'message' => $message ), 500 );
		}
		http_response_code( 500 );
		exit( e( $message ) );
	}
}

function request_data(): array {
	$data = json_decode( (string) file_get_contents( 'php://input' ), true, 32 );
	return is_array( $data ) ? $data : array();
}

function text_in( array $data, string $key ): string {
	return is_string( $data[ $key ] ?? null ) ? $data[ $key ] : '';
}

function posted( string $key ): string {
	return text_in( $_POST, $key );
}

const TOO_MANY_TRIES = 'Too many wrong tries. Wait 15 minutes, then try again.';

function first_password( bool $post ): never {
	$code  = setup_code();
	$error = null;
	if ( $post ) {
		$clean = fn( string $text ): string => (string) preg_replace( '/[^A-Z0-9]/', '', strtoupper( $text ) );
		$right = check_secret( fn(): bool => hash_equals( $clean( $code ), $clean( posted( 'code' ) ) ) );
		$error = match ( $right ) {
			null    => TOO_MANY_TRIES,
			false   => 'That code is not right. Copy it again from the file on Hostinger.',
			default => password_problem( posted( 'password' ), posted( 'again' ) ),
		};
		if ( ! $error ) {
			set_password( posted( 'password' ) );
			sign_in();
			go_to( '/editor' );
		}
		http_response_code( 422 );
	}
	editor_view( 'first-password', array( 'error' => $error ) );
}

function sign_in_page( bool $post ): never {
	$error = null;
	if ( $post && isset( $_POST['password'] ) ) {
		$right = check_password( posted( 'password' ) );
		if ( $right ) {
			sign_in();
			go_to( '/editor' );
		}
		$error = null === $right ? TOO_MANY_TRIES : 'That password is not right.';
		http_response_code( null === $right ? 429 : 422 );
	}
	editor_view( 'sign-in', array( 'error' => $error ) );
}

function sign_out(): never {
	$_SESSION = array();
	session_destroy();
	go_to( '/editor' );
}

function change_password(): never {
	$right = check_password( posted( 'current' ) );
	$error = match ( $right ) {
		null    => TOO_MANY_TRIES,
		false   => 'Your current password is not right.',
		default => password_problem( posted( 'password' ), posted( 'again' ) ),
	};
	if ( $error ) {
		http_response_code( 422 );
		editor_view( 'password', array( 'error' => $error, 'done' => false ) );
	}
	set_password( posted( 'password' ) );
	sign_in();
	go_to( '/editor/password?done=1' );
}

/** True when the right password came with the request, false when none did. Wrong passwords stop here. */
function password_confirmed( array $data ): bool {
	if ( ! is_string( $data['password'] ?? null ) ) {
		return false;
	}
	$right = check_password( $data['password'] );
	if ( ! $right ) {
		answer( array( 'needs_password' => true, 'message' => null === $right ? TOO_MANY_TRIES : 'That password is not right.' ), 403 );
	}
	return true;
}

/** Publish, unless the payment details would change without the password. Call it while locked. */
function publish_checked( array $edits, string $what, bool $confirmed ): void {
	if ( ! $confirmed && payment_details( $edits ) !== payment_details( Content::edits() ) ) {
		answer( array( 'needs_password' => true ), 403 );
	}
	publish_edits( $edits, $what );
}

/** The site's changes with these content files put in. */
function edits_with( array $files ): array {
	$edits = Content::edits();
	foreach ( $files as $name => $content ) {
		$edits[ $name ] = Content::diff( Content::shipped( $name ), $content );
	}
	return array_filter( $edits );
}

function save_section( array $data ): never {
	$confirmed = password_confirmed( $data );
	while_locked(
		function () use ( $data, $confirmed ): void {
			Content::reload();
			$section = editor_sections()[ text_in( $data, 'section' ) ] ?? null;
			if ( ! $section ) {
				answer( array( 'message' => 'That page is not there any more. Reload the editor.' ), 404 );
			}
			if ( section_version( $section ) !== ( $data['version'] ?? null ) ) {
				answer( array( 'message' => 'Someone changed this page in another window after you opened it. Copy your new words somewhere safe, then reload this screen.' ), 409 );
			}
			$errors = array();
			$files  = apply_values( $section, (array) ( $data['values'] ?? array() ), $errors );
			if ( $errors ) {
				answer( array( 'errors' => $errors ), 422 );
			}
			$edits = edits_with( $files );
			if ( to_json( $edits ) !== to_json( Content::edits() ) ) {
				publish_checked( $edits, $section['title'], $confirmed );
			}
		}
	);
	$section = editor_sections()[ $data['section'] ];
	answer( array( 'values' => section_values( $section ), 'version' => section_version( $section ), 'title' => $section['title'] ) );
}

/** The real page with changes that are not published yet. */
function preview( array $data ): never {
	session_write_close();
	$section = editor_sections()[ text_in( $data, 'section' ) ] ?? null;
	if ( ! $section ) {
		answer( array(), 404 );
	}
	$errors = array();
	Content::use( edits_with( apply_values( $section, (array) ( $data['values'] ?? array() ), $errors ) ) );
	$_SERVER['REQUEST_URI']    = $section['page'];
	$_SERVER['REQUEST_METHOD'] = 'GET';
	$_GET                      = array();
	$_POST                     = array();
	show_page( trim( $section['page'], '/' ) );
	exit;
}

function upload(): never {
	session_write_close();
	try {
		$bytes = (string) file_get_contents( 'php://input', false, null, 0, 15000001 );
		if ( strlen( $bytes ) > 15000000 ) {
			throw new DomainException( 'That photo is larger than 15 MB. Make it smaller first.' );
		}
		$file = save_photo( $bytes, is_string( $_GET['name'] ?? null ) ? $_GET['name'] : '' );
	} catch ( DomainException $problem ) {
		answer( array( 'message' => $problem->getMessage() ), 422 );
	}
	answer( array( 'photo' => array( 'file' => $file, 'url' => asset( "img/$file" ), 'thumb' => asset( 'img/' . small_photo( $file ) ), 'own' => true ) ) );
}

function remove_photo( array $data ): never {
	try {
		while_locked(
			function () use ( $data ): void {
				Content::reload();
				delete_photo( text_in( $data, 'file' ) );
			}
		);
	} catch ( DomainException $problem ) {
		answer( array( 'message' => $problem->getMessage() ), 422 );
	}
	answer( array( 'deleted' => true ) );
}

function restore( array $data ): never {
	$confirmed = password_confirmed( $data );
	while_locked(
		function () use ( $data, $confirmed ): void {
			Content::reload();
			$entry = history()[ text_in( $data, 'id' ) ] ?? null;
			if ( ! $entry ) {
				answer( array( 'message' => 'That version is not kept any more.' ), 404 );
			}
			if ( missing_photos( $entry['edits'] ) ) {
				answer( array( 'message' => 'That version uses a photo that has been deleted, so it cannot be brought back.' ), 422 );
			}
			publish_checked( $entry['edits'], 'An earlier version was brought back', $confirmed );
		}
	);
	answer( array( 'restored' => true ) );
}

/** All words and settings in one file, to keep somewhere safe. */
function download_copy(): never {
	$copy = array();
	foreach ( glob( __DIR__ . '/../content/*.json' ) ?: array() as $file ) {
		$name          = basename( $file, '.json' );
		$copy[ $name ] = content( $name );
	}
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="taasa-website-' . date( 'Y-m-d' ) . '.json"' );
	echo to_json( $copy );
	exit;
}
