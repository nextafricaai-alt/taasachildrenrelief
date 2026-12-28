<div class="form" id="message">
	<?php if ( ! $form['errors'] && isset( $_GET['sent'] ) ) : ?>
		<h2 tabindex="-1" data-focus>Thank you for writing to us</h2>
		<p>Your message has been sent. We will reply by email.</p>
		<p><a class="more" href="/contact#message">Send another message</a></p>
	<?php else : ?>
		<h2>Send us a message</h2>
		<?php
		$id        = 'contact';
		$action    = '/contact#message';
		$values    = $form['values'];
		$errors    = $form['errors'];
		$topics    = $page['topics'];
		$questions = array();
		require __DIR__ . '/form-fields.php';
		?>
	<?php endif; ?>
</div>
<?php require __DIR__ . '/form-script.php'; ?>
