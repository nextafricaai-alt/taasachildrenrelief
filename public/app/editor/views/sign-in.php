<?php $title = 'Sign in'; $body_class = 'door'; require __DIR__ . '/head.php'; ?>
<main class="door__card">
	<img src="<?= e( asset( 'img/logo-dark.png' ) ) ?>" alt="Taasa Children Relief" width="350" height="100">
	<h1>Sign in to edit the website</h1>
	<form method="post" action="/editor">
		<label for="password">Password</label>
		<input id="password" name="password" type="password" autocomplete="current-password" required autofocus<?= $error ? ' aria-invalid="true" aria-describedby="error"' : '' ?>>
		<?php if ( $error ) : ?><p class="error" id="error" role="alert"><?= e( $error ) ?></p><?php endif; ?>
		<button class="main" type="submit">Sign in</button>
	</form>
	<details>
		<summary>Forgot the password?</summary>
		<p>In Hostinger’s File Manager, open <b>public_html/app/data</b> and delete <b>account.json</b>. Then reload this page to choose a new password. Your website content stays as it is.</p>
	</details>
</main>
</body>
</html>
