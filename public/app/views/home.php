<section class="hero">
	<div class="hero__photos">
		<?php foreach ( $home['hero']['photos'] as $photo ) : ?>
			<div<?= isset( $photo['look'] ) ? ' class="look-' . e( $photo['look'] ) . '"' : '' ?> style="--focus: <?= e( $photo['focus'] ) ?>; --zoom: <?= e( (string) $photo['zoom'] ) ?>; --focus-tablet: <?= e( $photo['focus_tablet'] ) ?>; --focus-phone: <?= e( $photo['focus_phone'] ) ?>; --zoom-phone: <?= e( (string) $photo['zoom_phone'] ) ?>"><?php photo( $photo, true ); ?></div>
		<?php endforeach; ?>
	</div>
	<h1>
		<?php foreach ( $home['hero']['photos'] as $photo ) : ?>
			<span><?= e( $photo['word'] ) ?></span>
		<?php endforeach; ?>
	</h1>
	<a class="btn btn--sun" href="/donate"><?= e( $home['hero']['button'] ) ?></a>
</section>

<section class="impact" aria-label="Our impact so far">
	<div class="wrap">
		<dl class="impact__in">
			<?php foreach ( $home['figures'] as $figure ) : ?>
				<div>
					<dt><?= e( $figure['label'] ) ?></dt>
					<dd data-count><?= e( $figure['number'] ) ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section class="about">
	<div class="wrap about__in">
		<div class="about__card"><?php photo( $home['about']['photo'] ); ?></div>
		<div class="about__text">
			<h2><?= e( $home['about']['title'] ) ?></h2>
			<p class="about__lead"><?= e( $home['about']['lead'] ) ?></p>
			<p><?= e( $home['about']['text'] ) ?></p>
			<a class="more" href="/about">Read our story</a>
		</div>
	</div>
</section>

<?php require __DIR__ . '/purpose.php'; ?>

<section class="programmes" id="programmes">
	<div class="wrap">
		<h2><?= e( $home['programmes_title'] ) ?></h2>
		<div class="panels">
			<?php foreach ( content( 'programmes' ) as $slug => $programme ) : ?>
				<article class="panel<?= 'education' === $slug ? ' is-open' : '' ?>">
					<?php photo( $programme['photo'] ); ?>
					<div class="panel__text">
						<h3><a href="/programmes/<?= e( $slug ) ?>"><?= e( $programme['title'] ) ?></a></h3>
						<div class="panel__more">
							<p><?= e( $programme['summary'] ) ?></p>
							<div class="panel__actions">
								<a class="btn btn--sun" href="/give/<?= e( $programme['campaign'] ) ?>">Donate to this programme<span class="unseen">: <?= e( $programme['title'] ) ?></span></a>
								<span class="panel__link" aria-hidden="true"><?= e( $programme['link'] ) ?></span>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap split split--flip">
		<div class="feature">
			<h2><?= e( $home['feature']['title'] ) ?></h2>
			<p><?= e( $home['feature']['text'] ) ?></p>
			<p class="feature__figure"><strong><?= e( $home['feature']['number'] ) ?></strong> <?= e( $home['feature']['label'] ) ?></p>
			<a class="btn btn--ink" href="/donate"><?= e( $home['feature']['button'] ) ?></a>
		</div>
		<?php photo( $home['feature']['photo'] ); ?>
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

<?php require __DIR__ . '/testimonials.php'; ?>
<?php require __DIR__ . '/partners.php'; ?>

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

<section class="stand">
	<div class="wrap">
		<h2>Stand with <span>Taasa</span></h2>
		<a class="btn btn--sun" href="/donate">Donate today</a>
	</div>
</section>

<script>
	// Programme panels: the one you point at, tab to or tap opens. On a touch screen the first tap opens, the second follows the link.
	(function () {
		var panels = document.querySelectorAll('.panel');
		var wide = matchMedia('(min-width: 900px)');
		var wasOpen = true;
		function open(panel) {
			panels.forEach(function (p) { p.classList.toggle('is-open', p === panel); });
		}
		panels.forEach(function (panel) {
			panel.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') open(panel); });
			panel.addEventListener('pointerdown', function () { wasOpen = panel.classList.contains('is-open'); });
			panel.addEventListener('focusin', function () { open(panel); });
			panel.addEventListener('click', function (e) {
				if (wide.matches && e.detail && !wasOpen) { e.preventDefault(); open(panel); }
			});
		});
	})();

	// Impact numbers count up once, when they come into view. The real number stays in the page
	// for screen readers, and for anyone without JavaScript or with animations turned off.
	(function () {
		if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		var seen = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				seen.unobserve(entry.target);
				count(entry.target);
			});
		}, { threshold: 0.6 });

		document.querySelectorAll('[data-count]').forEach(function (el) {
			var parts = el.textContent.match(/^(\D*)([\d,]+)(.*)$/);
			if (!parts) return;
			var real = document.createElement('span'), shown = document.createElement('span');
			real.className = 'unseen';
			real.textContent = el.textContent;
			shown.setAttribute('aria-hidden', 'true');
			shown.textContent = el.textContent;
			el.replaceChildren(real, shown);
			el.count = { to: +parts[2].replace(/,/g, ''), before: parts[1], after: parts[3], shown: shown, real: real.textContent };
			shown.textContent = parts[1] + '0' + parts[3];
			hold(el);
			document.fonts.ready.then(function () { hold(el); });
			seen.observe(el);
		});

		// Keep the width of the final number, so the label beside it does not move.
		function hold(el) {
			var c = el.count, text = c.shown.textContent;
			el.style.width = 'auto';
			c.shown.textContent = c.real;
			var width = c.shown.getBoundingClientRect().width / parseFloat(getComputedStyle(el).fontSize);
			c.shown.textContent = text;
			el.style.width = width.toFixed(3) + 'em';
		}

		function count(el) {
			var c = el.count, start = null;
			requestAnimationFrame(function step(time) {
				if (start === null) start = time;
				var done = Math.min((time - start) / 1800, 1);
				c.shown.textContent = done < 1 ? c.before + Math.round(c.to * (1 - Math.pow(1 - done, 3))).toLocaleString('en') + c.after : c.real;
				if (done < 1) requestAnimationFrame(step);
			});
		}
	})();
</script>
