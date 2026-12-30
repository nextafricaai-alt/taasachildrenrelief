<?php $title = 'Change password'; $current = 'password'; require __DIR__ . '/head.php'; ?>
<main class="plain">
	<h1>Change password</h1>
	<?php if ( $done ) : ?><p class="done" role="status">Your new password is saved. Every other device has been signed out.</p><?php endif; ?>
	<form method="post" action="/editor/password">
		<?php if ( $error ) : ?><p class="error" role="alert"><?= e( $error ) ?></p><?php endif; ?>
		<label for="current">Current password</label>
		<input id="current" name="current" type="password" autocomplete="current-password" required>
		<label for="password">New password</label>
		<input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required aria-describedby="hint">
		<p class="hint" id="hint">At least 12 characters. Three or four unrelated words work well.</p>
		<label for="again">New password again</label>
		<input id="again" name="again" type="password" autocomplete="new-password" minlength="12" required>
		<button class="main" type="submit">Change password</button>
	</form>
</main>
<?php require __DIR__ . '/foot.php'; ?>
