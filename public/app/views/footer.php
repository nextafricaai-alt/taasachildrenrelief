</main>

<footer class="foot">
	<div class="wrap foot__in">
		<div class="foot__about">
			<img src="<?= e( asset( 'img/logo-light.png' ) ) ?>" alt="Taasa Children Relief" width="350" height="100" loading="lazy">
			<p>Supporting vulnerable children and families in Uganda.</p>
			<a class="btn" href="/donate">Donate</a>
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
				<?php foreach ( $support as $url => $label ) : ?>
					<a href="<?= e( $url ) ?>"><?= e( $label ) ?></a>
				<?php endforeach; ?>
			</nav>
			<nav aria-labelledby="foot-work">
				<h2 id="foot-work">Our work</h2>
				<?php foreach ( content( 'programmes' ) as $slug => $item ) : ?>
					<a href="/programmes/<?= e( $slug ) ?>"><?= e( $item['title'] ) ?></a>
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
	<p class="wrap foot__legal">&copy; <?= ( new DateTime( 'now', new DateTimeZone( 'Africa/Kampala' ) ) )->format( 'Y' ) ?> <?= e( $site['name'] ) ?></p>
</footer>
<script>
	// Close the mobile menu after choosing a section on this page.
	document.querySelectorAll('.menu a').forEach(function (a) {
		a.addEventListener('click', function () { a.closest('details').open = false; });
	});

	// The programmes list opens when pointed at. The arrow opens it with a tap or the keyboard.
	(function () {
		var drop = document.querySelector('.drop'), button = drop.querySelector('button');
		function show(open) {
			drop.classList.toggle('is-open', open);
			button.setAttribute('aria-expanded', open);
		}
		drop.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') show(true); });
		drop.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') show(false); });
		// With a mouse the list is already open, so a press on the arrow keeps it open.
		button.addEventListener('click', function (e) { show(e.pointerType === 'mouse' || !drop.classList.contains('is-open')); });
		drop.addEventListener('focusout', function (e) { if (e.relatedTarget && !drop.contains(e.relatedTarget)) show(false); });
		document.addEventListener('pointerdown', function (e) { if (!drop.contains(e.target)) show(false); });
		document.addEventListener('keydown', function (e) {
			if (e.key !== 'Escape' || !drop.classList.contains('is-open')) return;
			if (drop.contains(document.activeElement)) button.focus();
			show(false);
		});
	})();

	// The menu bar has no colour of its own. It takes a tint from the section behind it,
	// and its text turns white over dark sections and black over light ones.
	(function () {
		var bar = document.querySelector('.top');
		var sections = document.querySelectorAll('main > *, .foot');
		function update() {
			var line = bar.getBoundingClientRect().top + bar.offsetHeight / 2, colour = getComputedStyle(document.body).backgroundColor;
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
