<?php
/** Contact and "Get involved" forms: checks a message and emails it to "form_to" in content/site.json. */

declare(strict_types=1);

/**
 * Handle a submitted form. Returns what the page needs to show it again; on success it redirects to $back.
 * $extra lists each topic's own questions ({label, options}); forms with those can leave the message empty.
 */
function handle_contact_form( array $topics, string $back, array $extra = array() ): array {
	$field  = fn( string $key ): string => is_string( $_POST[ $key ] ?? null ) ? trim( $_POST[ $key ] ) : '';
	$values = array(
		'name'    => (string) preg_replace( '/[\x00-\x1F\x7F]+/', ' ', $field( 'name' ) ),
		'email'   => $field( 'email' ),
		'phone'   => (string) preg_replace( '/[\x00-\x1F\x7F]+/', ' ', $field( 'phone' ) ),
		'topic'   => $field( 'topic' ),
		'message' => str_replace( "\r\n", "\n", $field( 'message' ) ),
		'extra'   => array(),
	);
	$questions = $extra[ $values['topic'] ] ?? array();
	foreach ( $questions as $n => $question ) {
		$answer                = $_POST['extra'][ $n ] ?? null;
		$values['extra'][ $n ] = is_string( $answer ) ? trim( (string) preg_replace( '/[\x00-\x1F\x7F]+/', ' ', $answer ) ) : '';
	}

	// Only accept forms sent from this website.
	$origin = (string) parse_url( $_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST );
	if ( '' !== $origin && $origin !== parse_url( 'http://' . ( $_SERVER['HTTP_HOST'] ?? '' ), PHP_URL_HOST ) ) {
		http_response_code( 403 );
		return array( 'values' => $values, 'errors' => array( 'form' => 'We could not accept that message. Please try again from this page.' ) );
	}

	// People never see the "website" box, so anything in it comes from a robot. Pretend it worked.
	if ( '' !== $field( 'website' ) ) {
		contact_sent( $back );
	}

	$errors = array();
	if ( '' === $values['name'] || strlen( $values['name'] ) > 400 ) {
		$errors['name'] = 'Enter your name.';
	}
	if ( strlen( $values['email'] ) > 254 || ! filter_var( $values['email'], FILTER_VALIDATE_EMAIL ) ) {
		$errors['email'] = 'Enter a full email address, like name@example.com.';
	}
	if ( strlen( $values['phone'] ) > 60 ) {
		$errors['phone'] = 'Check the phone number.';
	}
	if ( ! in_array( $values['topic'], $topics, true ) ) {
		$errors['topic'] = 'Choose what your message is about.';
	}
	foreach ( $questions as $n => $question ) {
		$answer = $values['extra'][ $n ];
		if ( isset( $question['options'] ) ? ! in_array( $answer, $question['options'], true ) : '' === $answer || strlen( $answer ) > 1000 ) {
			$errors[ "extra-$n" ] = 'Please answer this question.';
		}
	}
	if ( '' === $values['message'] && ! $questions ) {
		$errors['message'] = 'Write your message.';
	} elseif ( strlen( $values['message'] ) > 20000 ) {
		$errors['message'] = 'Please shorten your message.';
	}
	if ( $errors ) {
		http_response_code( 422 );
		return array( 'values' => $values, 'errors' => $errors );
	}

	if ( contact_limit_reached() ) {
		http_response_code( 429 );
		return array( 'values' => $values, 'errors' => array( 'form' => 'You have sent several messages already. Please wait an hour, or call or email us instead.' ) );
	}
	if ( ! send_contact_email( $values, $questions ) ) {
		http_response_code( 500 );
		return array( 'values' => $values, 'errors' => array( 'form' => 'Sorry, your message could not be sent. Please email or call us instead.' ) );
	}
	contact_sent( $back );
}

/** Go to the thank-you message. A redirect stops a page refresh from sending the message twice. */
function contact_sent( string $back ): never {
	header( "Location: $back", true, 303 );
	exit;
}

/** Allow five messages an hour from one address. Only a scrambled form of the address is kept. */
function contact_limit_reached(): bool {
	$file   = sys_get_temp_dir() . '/taasa-form-' . hash( 'sha256', __DIR__ . ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$recent = array_filter( explode( "\n", (string) @file_get_contents( $file ) ), fn( $time ) => (int) $time > time() - 3600 );
	if ( count( $recent ) >= 5 ) {
		return true;
	}
	$recent[] = time();
	@file_put_contents( $file, implode( "\n", $recent ), LOCK_EX );
	return false;
}

function send_contact_email( array $values, array $questions ): bool {
	$site    = content( 'site' );
	$encode  = fn( string $text ): string => '=?UTF-8?B?' . base64_encode( $text ) . '?=';
	$subject = 'Website message: ' . $values['topic'];
	$details = "Name: {$values['name']}\nEmail: {$values['email']}\n" . ( '' === $values['phone'] ? '' : "Phone: {$values['phone']}\n" ) . "About: {$values['topic']}\n";
	foreach ( $questions as $n => $question ) {
		$details .= "\n{$question['label']}\n{$values['extra'][ $n ]}\n";
	}
	$body    = $details . ( '' === $values['message'] ? '' : "\n{$values['message']}\n" ) . "\n--\nSent from a form on the website. Press Reply to answer {$values['name']}.\n";
	$headers = array(
		'From'                      => $encode( $site['name'] . ' website' ) . " <{$site['form_from']}>",
		'Reply-To'                  => $values['email'],
		'MIME-Version'              => '1.0',
		'Content-Type'              => 'text/plain; charset=UTF-8',
		'Content-Transfer-Encoding' => 'base64',
	);

	// The local preview (scripts/dev.mjs) prints the message instead of sending it.
	if ( isset( $_SERVER['PREVIEW_MAIL'] ) ) {
		error_log( "PREVIEW MAIL to {$site['form_to']} | $subject | " . json_encode( $headers ) . "\n$body" );
		return true;
	}
	return @mail( $site['form_to'], $encode( $subject ), chunk_split( base64_encode( $body ) ), $headers );
}
