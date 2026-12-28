<?php
$values = $form['values'];
$errors = $form['errors'];
$sent   = ! $errors && isset( $_GET['sent'] );
// Link a field to its error message for screen readers.
$state  = fn( string $key ): string => isset( $errors[ $key ] ) ? 'aria-invalid="true" aria-describedby="error-' . $key . '"' : '';
$error  = function ( string $key ) use ( $errors ): void {
	if ( isset( $errors[ $key ] ) ) {
		echo '<p class="form__error" id="error-' . $key . '">' . e( $errors[ $key ] ) . '</p>';
	}
};
?>
<div class="form" id="message">
	<?php if ( $sent ) : ?>
		<h2 tabindex="-1" data-focus>Thank you for writing to us</h2>
		<p>Your message has been sent. We will reply by email.</p>
		<p><a class="more" href="/contact#message">Send another message</a></p>
	<?php else : ?>
		<h2>Send us a message</h2>
		<?php if ( $errors ) : ?>
			<p class="form__notice" role="alert" tabindex="-1" data-focus><?= e( $errors['form'] ?? 'Your message was not sent yet. Please check the boxes marked below.' ) ?></p>
		<?php endif; ?>
		<form method="post" action="/contact#message" novalidate>
			<div class="form__row">
				<div>
					<label for="name">Your name</label>
					<input id="name" name="name" autocomplete="name" maxlength="100" required value="<?= e( $values['name'] ?? '' ) ?>" <?= $state( 'name' ) ?>>
					<?php $error( 'name' ); ?>
				</div>
				<div>
					<label for="email">Your email</label>
					<input id="email" name="email" type="email" autocomplete="email" maxlength="254" required value="<?= e( $values['email'] ?? '' ) ?>" <?= $state( 'email' ) ?>>
					<?php $error( 'email' ); ?>
				</div>
			</div>
			<div>
				<label for="topic">What is it about?</label>
				<select id="topic" name="topic" required <?= $state( 'topic' ) ?>>
					<?php foreach ( $page['topics'] as $topic ) : ?>
						<option<?= $topic === ( $values['topic'] ?? '' ) ? ' selected' : '' ?>><?= e( $topic ) ?></option>
					<?php endforeach; ?>
				</select>
				<?php $error( 'topic' ); ?>
			</div>
			<div>
				<label for="text">Your message</label>
				<textarea id="text" name="message" rows="7" maxlength="5000" required <?= $state( 'message' ) ?>><?= e( $values['message'] ?? '' ) ?></textarea>
				<?php $error( 'message' ); ?>
			</div>
			<div class="form__trap" aria-hidden="true">
				<label for="website">Leave this box empty</label>
				<input id="website" name="website" tabindex="-1" autocomplete="off">
			</div>
			<button class="btn btn--sun" type="submit">Send message</button>
		</form>
	<?php endif; ?>
</div>
<script>
	// After the page has jumped to the form, so the jump does not take the focus away again.
	addEventListener('load', () => setTimeout(() => document.querySelector('.form [data-focus]')?.focus({ preventScroll: true })));
	document.querySelector('.form form')?.addEventListener('submit', (event) => {
		const button = event.target.querySelector('button');
		button.disabled = true;
		button.textContent = 'Sending…';
	});
	// Coming back with the browser's Back button: make the form usable again.
	addEventListener('pageshow', (event) => {
		const button = event.persisted && document.querySelector('.form button');
		if (button) { button.disabled = false; button.textContent = 'Send message'; }
	});
</script>
