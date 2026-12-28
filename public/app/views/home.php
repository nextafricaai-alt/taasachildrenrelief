<section class="hero">
	<div class="slides" role="group" aria-label="Photos of our work">
		<?php foreach ( $home['hero']['photos'] as $n => $photo ) : ?>
			<div class="slide<?= 0 === $n ? ' is-on' : '' ?>" style="--focus: <?= e( $photo['focus'] ) ?>; --focus-phone: <?= e( $photo['focus_phone'] ) ?>"><?php photo( $photo, 0 === $n ); ?></div>
		<?php endforeach; ?>
	</div>
	<div class="wrap hero__in">
		<h1><?= e( $home['hero']['title'] ) ?></h1>
		<p><?= e( $home['hero']['text'] ) ?></p>
		<div class="actions">
			<a class="btn btn--sun" href="/donate">Donate today</a>
			<a class="btn btn--light" href="#programmes">Explore our programmes</a>
		</div>
		<div class="slides__controls" hidden>
			<?php foreach ( $home['hero']['photos'] as $n => $photo ) : ?>
				<button type="button" class="slides__dot" aria-label="Show photo <?= $n + 1 ?>"></button>
			<?php endforeach; ?>
			<button type="button" class="slides__pause">Pause</button>
		</div>
	</div>
</section>

<section class="impact" aria-label="Our impact so far">
	<div class="wrap">
		<dl class="impact__in">
			<?php foreach ( $home['figures'] as $figure ) : ?>
				<div>
					<dt><?= e( $figure['label'] ) ?></dt>
					<dd><?= e( $figure['number'] ) ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section class="about">
	<div class="wrap about__in">
		<div class="about__text">
			<h2><?= e( $home['about']['title'] ) ?></h2>
			<p class="about__lead"><?= e( $home['about']['lead'] ) ?></p>
			<p><?= e( $home['about']['text'] ) ?></p>
			<a class="more" href="/about">Read our story</a>
		</div>
		<div class="sign">
			<div class="sign__face"><?php photo( $home['about']['photo'] ); ?></div>
		</div>
	</div>
</section>

<section class="programmes" id="programmes">
	<div class="wrap">
		<h2><?= e( $home['programmes_title'] ) ?></h2>
		<?php require __DIR__ . '/programme-list.php'; ?>
	</div>
</section>

<section class="give" id="donate">
	<div class="wrap">
		<div class="give__head">
			<h2><?= e( $home['give']['title'] ) ?></h2>
			<p><?= e( $home['give']['text'] ) ?></p>
		</div>
		<?php require __DIR__ . '/campaign-list.php'; ?>
	</div>
</section>

<section class="partner">
	<div class="wrap partner__in">
		<div>
			<h2><?= e( $home['partner']['title'] ) ?></h2>
			<p><?= e( $home['partner']['text'] ) ?></p>
			<ul>
				<?php foreach ( $home['partner']['reasons'] as $reason ) : ?>
					<li><?= e( $reason ) ?></li>
				<?php endforeach; ?>
			</ul>
			<a class="btn btn--ink" href="/get-involved">Get involved</a>
		</div>
		<?php photo( $home['partner']['photo'] ); ?>
	</div>
</section>

<script>
	// The menu bar is see-through over the hero photo and turns yellow once the page scrolls.
	(function () {
		var bar = document.querySelector('.top');
		function update() { bar.classList.toggle('top--clear', scrollY < 8); }
		addEventListener('scroll', update, { passive: true });
		update();
	})();

	// Hero slideshow. Without JavaScript the first photo simply stays in place.
	(function () {
		var box = document.querySelector('.hero');
		var slides = box.querySelectorAll('.slide');
		var dots = box.querySelectorAll('.slides__dot');
		var pause = box.querySelector('.slides__pause');
		var now = 0, timer = null;
		if (slides.length < 2) return;

		function show(n) {
			now = n % slides.length;
			slides.forEach(function (slide, i) {
				slide.classList.toggle('is-on', i === now);
				slide.setAttribute('aria-hidden', i !== now);
			});
			dots.forEach(function (dot, i) {
				if (i === now) dot.setAttribute('aria-current', 'true'); else dot.removeAttribute('aria-current');
			});
		}
		function play(on) {
			clearInterval(timer);
			timer = on ? setInterval(function () { show(now + 1); }, 6000) : null;
			pause.textContent = on ? 'Pause' : 'Play';
		}
		pause.addEventListener('click', function () { play(!timer); });
		dots.forEach(function (dot, i) { dot.addEventListener('click', function () { show(i); play(false); }); });

		box.querySelector('.slides__controls').hidden = false;
		show(0);
		play(!matchMedia('(prefers-reduced-motion: reduce)').matches);
	})();
</script>
