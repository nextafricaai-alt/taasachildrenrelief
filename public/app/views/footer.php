</main>

<footer class="foot">
	<div class="wrap foot__in">
		<img src="<?= e( asset( 'img/logo-light.png' ) ) ?>" alt="Taasa Children Relief" width="350" height="100" loading="lazy">
		<address>
			<a href="tel:<?= e( preg_replace( '/[^+0-9]/', '', $site['phone'] ) ) ?>"><?= e( $site['phone'] ) ?></a>
			<a href="mailto:<?= e( $site['email'] ) ?>"><?= e( $site['email'] ) ?></a>
			<span><?= e( $site['location'] ) ?></span>
		</address>
		<nav aria-label="Footer">
			<?php foreach ( $nav + $more_nav as $url => $label ) : ?>
				<a href="<?= e( $url ) ?>"><?= e( $label ) ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
	<p class="wrap foot__legal">&copy; <?= date( 'Y' ) ?> <?= e( $site['name'] ) ?></p>
</footer>
<script>
	// Close the mobile menu after choosing a section on this page.
	document.querySelectorAll('.menu a').forEach(function (a) {
		a.addEventListener('click', function () { a.closest('details').open = false; });
	});
</script>
</body>
</html>
