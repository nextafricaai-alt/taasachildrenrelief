</main>

<footer class="foot">
	<div class="wrap foot__in">
		<div class="foot__about">
			<img src="<?= e( asset( 'img/logo-light.png' ) ) ?>" alt="Taasa Children Relief" width="350" height="100" loading="lazy">
			<p>Supporting vulnerable children and families in Uganda.</p>
			<a class="btn btn--sun" href="/donate">Donate</a>
			<?php require __DIR__ . '/social.php'; ?>
		</div>
		<nav aria-labelledby="foot-explore">
			<h2 id="foot-explore">Explore</h2>
			<?php foreach ( $nav + $more_nav as $url => $label ) : ?>
				<a href="<?= e( $url ) ?>"><?= e( $label ) ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="foot__pair">
			<nav aria-labelledby="foot-programmes">
				<h2 id="foot-programmes">Programmes</h2>
				<?php foreach ( content( 'programmes' ) as $slug => $item ) : ?>
					<a href="/programmes/<?= e( $slug ) ?>"><?= e( $item['title'] ) ?></a>
				<?php endforeach; ?>
			</nav>
			<nav aria-labelledby="foot-give">
				<h2 id="foot-give">Give</h2>
				<?php foreach ( content( 'campaigns' ) as $slug => $item ) : ?>
					<a href="/give/<?= e( $slug ) ?>"><?= e( $item['title'] ) ?></a>
				<?php endforeach; ?>
			</nav>
		</div>
		<address>
			<h2>Contact</h2>
			<a href="tel:<?= e( preg_replace( '/[^+0-9]/', '', $site['phone'] ) ) ?>"><?= e( $site['phone'] ) ?></a>
			<a href="mailto:<?= e( $site['email'] ) ?>"><?= e( $site['email'] ) ?></a>
			<span><?= e( $site['location'] ) ?></span>
		</address>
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
