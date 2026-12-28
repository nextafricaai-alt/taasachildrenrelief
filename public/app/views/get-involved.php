<?php
$heading = $page['title'];
$lead    = $page['text'];
require __DIR__ . '/page-head.php';
?>

<section class="section" id="ways">
	<div class="wrap">
		<ul class="ways">
			<?php foreach ( $page['ways'] as $n => $way ) : ?>
				<li class="way">
					<h2><?= e( $way['title'] ) ?></h2>
					<p><?= e( $way['text'] ) ?></p>
					<a class="btn btn--sun" href="/contact#message" data-open="way-<?= $n ?>"><?= e( $way['cta'] ) ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="give">
	<div class="wrap ask">
		<h2>Prefer to give money?</h2>
		<a class="btn btn--sun" href="/donate">See ways to give</a>
	</div>
</section>

<?php foreach ( $page['ways'] as $n => $way ) : ?>
	<?php $returned = $form['errors'] && $way['title'] === $form['values']['topic']; ?>
	<dialog class="form popup" id="way-<?= $n ?>" aria-labelledby="way-<?= $n ?>-title"<?= $returned ? ' data-show' : '' ?>>
		<button class="popup__close" type="button" aria-label="Close"></button>
		<h2 id="way-<?= $n ?>-title"><?= e( $way['form_title'] ) ?></h2>
		<?php
		$id        = "way-$n";
		$action    = '/get-involved#ways';
		$values    = $returned ? $form['values'] : array();
		$errors    = $returned ? $form['errors'] : array();
		$topic     = $way['title'];
		$questions = $way['fields'];
		require __DIR__ . '/form-fields.php';
		?>
	</dialog>
<?php endforeach; ?>
<?php if ( ! $form['errors'] && isset( $_GET['sent'] ) ) : ?>
	<dialog class="form popup" id="sent" aria-labelledby="sent-title" data-show>
		<button class="popup__close" type="button" aria-label="Close"></button>
		<h2 id="sent-title" tabindex="-1" data-focus>Thank you for offering to help</h2>
		<p>Your message has been sent. We will reply by email.</p>
	</dialog>
<?php endif; ?>
<script>
	// Cards open their form in a pop-up. Without JavaScript they lead to the contact page.
	document.querySelectorAll('[data-open]').forEach((link) => link.addEventListener('click', (event) => {
		if (event.ctrlKey || event.metaKey || event.shiftKey) return;
		event.preventDefault();
		document.getElementById(link.dataset.open).showModal();
	}));
	document.querySelectorAll('.popup').forEach((popup) => {
		popup.querySelector('.popup__close').addEventListener('click', () => popup.close());
		// Close on a press outside, but not when a text selection ends there.
		popup.addEventListener('mousedown', (event) => { if (event.target === popup) popup.close(); });
	});
	document.querySelector('.popup[data-show]')?.showModal();
	// Refreshing the page should not show the thank-you again.
	if (document.getElementById('sent')) history.replaceState(null, '', '/get-involved');
</script>
<?php require __DIR__ . '/form-script.php'; ?>
