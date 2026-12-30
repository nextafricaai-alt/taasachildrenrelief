<?php $title = 'Choose a password'; $body_class = 'door'; require __DIR__ . '/head.php'; ?>
<main class="door__card">
	<img src="<?= e( asset( 'img/logo-dark.png' ) ) ?>" alt="Taasa Children Relief" width="350" height="100">
	<h1>Choose the editor’s password</h1>
	<p>First, prove that this website is yours:</p>
	<ol>
		<li>In Hostinger, open <b>File Manager</b>.</li>
		<li>Go to <b>public_html</b>, then <b>app</b>, then <b>data</b>.</li>
		<li>Open <b>setup-code.txt</b> and copy the code.</li>
	</ol>
	<form method="post" action="/editor">
		<?php if ( $error ) : ?><p class="error" id="error" role="alert"><?= e( $error ) ?></p><?php endif; ?>
		<label for="code">Code from the file</label>
		<input id="code" name="code" autocomplete="off" spellcheck="false" required value="<?= e( posted( 'code' ) ) ?>">
		<label for="password">New password</label>
		<input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required aria-describedby="hint">
		<p class="hint" id="hint">At least 12 characters. Three or four unrelated words work well.</p>
		<label for="again">New password again</label>
		<input id="again" name="again" type="password" autocomplete="new-password" minlength="12" required>
		<button class="main" type="submit">Save and open the editor</button>
	</form>
</main>
</body>
</html>
