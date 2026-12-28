<?php
/**
 * The boxes of a form. Expects:
 * $id        start of every id, so several forms can share a page
 * $action    address the form is sent to
 * $values, $errors  what the visitor typed and what needs fixing
 * $topics    list to choose from, or $topic when the form is about one thing
 * $questions this topic's own questions
 */
$state = fn( string $key ): string => isset( $errors[ $key ] ) ? 'aria-invalid="true" aria-describedby="' . $id . '-error-' . $key . '"' : '';
$error = function ( string $key ) use ( $errors, $id ): void {
	if ( isset( $errors[ $key ] ) ) {
		echo '<p class="form__error" id="' . $id . '-error-' . $key . '">' . e( $errors[ $key ] ) . '</p>';
	}
};
?>
<?php if ( $errors ) : ?>
	<p class="form__notice" role="alert" tabindex="-1" data-focus><?= e( $errors['form'] ?? 'Your message was not sent yet. Please check the boxes marked below.' ) ?></p>
<?php endif; ?>
<form method="post" action="<?= e( $action ) ?>" novalidate>
	<div class="form__row">
		<div>
			<label for="<?= $id ?>-name">Your name</label>
			<input id="<?= $id ?>-name" name="name" autocomplete="name" maxlength="100" required value="<?= e( $values['name'] ?? '' ) ?>" <?= $state( 'name' ) ?>>
			<?php $error( 'name' ); ?>
		</div>
		<div>
			<label for="<?= $id ?>-email">Your email</label>
			<input id="<?= $id ?>-email" name="email" type="email" autocomplete="email" maxlength="254" required value="<?= e( $values['email'] ?? '' ) ?>" <?= $state( 'email' ) ?>>
			<?php $error( 'email' ); ?>
		</div>
	</div>
	<?php if ( $questions ) : ?>
		<input type="hidden" name="topic" value="<?= e( $topic ) ?>">
		<div>
			<label for="<?= $id ?>-phone">Phone or WhatsApp (optional)</label>
			<input id="<?= $id ?>-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" value="<?= e( $values['phone'] ?? '' ) ?>" <?= $state( 'phone' ) ?>>
			<?php $error( 'phone' ); ?>
		</div>
		<?php foreach ( $questions as $n => $question ) : ?>
			<?php $answer = $values['extra'][ $n ] ?? ''; ?>
			<div>
				<label for="<?= "$id-extra-$n" ?>"><?= e( $question['label'] ) ?></label>
				<?php if ( isset( $question['options'] ) ) : ?>
					<select id="<?= "$id-extra-$n" ?>" name="extra[<?= $n ?>]" required <?= $state( "extra-$n" ) ?>>
						<?php foreach ( $question['options'] as $option ) : ?>
							<option<?= $option === $answer ? ' selected' : '' ?>><?= e( $option ) ?></option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<input id="<?= "$id-extra-$n" ?>" name="extra[<?= $n ?>]" maxlength="250" required value="<?= e( $answer ) ?>" <?= $state( "extra-$n" ) ?>>
				<?php endif; ?>
				<?php $error( "extra-$n" ); ?>
			</div>
		<?php endforeach; ?>
	<?php else : ?>
		<div>
			<label for="<?= $id ?>-topic">What is it about?</label>
			<select id="<?= $id ?>-topic" name="topic" required <?= $state( 'topic' ) ?>>
				<?php foreach ( $topics as $option ) : ?>
					<option<?= $option === ( $values['topic'] ?? '' ) ? ' selected' : '' ?>><?= e( $option ) ?></option>
				<?php endforeach; ?>
			</select>
			<?php $error( 'topic' ); ?>
		</div>
	<?php endif; ?>
	<div>
		<label for="<?= $id ?>-text"><?= $questions ? 'Anything else we should know? (optional)' : 'Your message' ?></label>
		<textarea id="<?= $id ?>-text" name="message" rows="<?= $questions ? 3 : 7 ?>" maxlength="5000" <?= $questions ? '' : 'required' ?> <?= $state( 'message' ) ?>><?= e( $values['message'] ?? '' ) ?></textarea>
		<?php $error( 'message' ); ?>
	</div>
	<div class="form__trap" aria-hidden="true">
		<label for="<?= $id ?>-website">Leave this box empty</label>
		<input id="<?= $id ?>-website" name="website" tabindex="-1" autocomplete="off">
	</div>
	<button class="btn btn--sun" type="submit">Send message</button>
</form>
