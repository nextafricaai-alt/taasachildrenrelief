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

	// The menu bar has no colour of its own. It takes a tint from the section behind it,
	// and its text turns white over dark sections and black over light ones.
	(function () {
		var bar = document.querySelector('.top');
		var sections = document.querySelectorAll('main > *, .foot');
		function update() {
			var line = bar.offsetHeight / 2, colour = getComputedStyle(document.body).backgroundColor;
			sections.forEach(function (section) {
				var box = section.getBoundingClientRect();
				if (box.top > line || box.bottom <= line) return;
				var own = getComputedStyle(section).backgroundColor;
				if (own !== 'rgba(0, 0, 0, 0)') colour = own;
			});
			var rgb = colour.match(/\d+/g);
			bar.style.setProperty('--under', colour);
			bar.classList.toggle('top--light', rgb[0] * 0.3 + rgb[1] * 0.59 + rgb[2] * 0.11 < 128);
			bar.classList.toggle('top--moved', scrollY > 8);
		}
		addEventListener('scroll', update, { passive: true });
		addEventListener('resize', update);
		update();
	})();
</script>
</body>
</html>
