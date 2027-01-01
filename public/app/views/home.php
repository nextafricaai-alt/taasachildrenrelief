<section class="hero">
	<div class="wrap hero__in">
		<div class="hero__text">
			<p class="label"><?= e( $home['hero']['label'] ) ?></p>
			<h1><?= e( $home['hero']['title'] ) ?></h1>
			<a class="btn btn--big" href="/donate"><?= e( $home['hero']['button'] ) ?></a>
		</div>
		<div class="splash splash--big" style="--focus: <?= e( $home['hero']['photo']['focus'] ?? '50% 50%' ) ?>"><?php photo( $home['hero']['photo'], true ); ?></div>
	</div>
</section>

<section class="section">
	<div class="wrap split">
		<?php photo( $home['about']['photo'] ); ?>
		<div class="prose prose--story">
			<h2><?= e( $home['about']['title'] ) ?></h2>
			<p><?= e( $home['about']['lead'] ) ?></p>
			<p><?= e( $home['about']['text'] ) ?></p>
			<a class="btn" href="/about">Read the Taasa story</a>
		</div>
	</div>
</section>

<section class="impact">
	<div class="wrap">
		<p class="label"><?= e( $home['impact']['label'] ) ?></p>
		<h2><?= e( $home['impact']['title'] ) ?></h2>
		<dl class="impact__in">
			<?php foreach ( $home['figures'] as $figure ) : ?>
				<div>
					<dt><?= e( $figure['label'] ) ?></dt>
					<dd data-count><?= e( $figure['number'] ) ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
		<a class="btn btn--big impact__more" href="/projects">See our done projects</a>
	</div>
</section>

<section class="give programmes" id="programmes">
	<div class="wrap">
		<p class="label label--pale"><?= e( $home['programmes_label'] ) ?></p>
		<h2><?= e( $home['programmes_title'] ) ?></h2>
		<?php require __DIR__ . '/programme-cards.php'; ?>
	</div>
</section>

<?php require __DIR__ . '/purpose.php'; ?>

<section class="section section--mint">
	<div class="wrap split split--flip">
		<div class="feature">
			<h2><?= e( $home['feature']['title'] ) ?></h2>
			<p><?= e( $home['feature']['text'] ) ?></p>
			<p class="feature__figure"><strong><?= e( $home['feature']['number'] ) ?></strong> <?= e( $home['feature']['label'] ) ?></p>
			<a class="btn" href="/donate"><?= e( $home['feature']['button'] ) ?></a>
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
			<a class="btn" href="/get-involved">Get involved</a>
		</div>
		<?php photo( $home['partner']['photo'] ); ?>
	</div>
</section>

<section class="section closing">
	<div class="wrap closing__in">
		<?php foreach ( array( 'team' => '/about#team', 'volunteer' => '/get-involved' ) as $card => $to ) : ?>
			<article class="painted painted--<?= $card ?>">
				<?php photo( $home['closing'][ $card ]['photo'] ); ?>
				<div>
					<h2><?= e( $home['closing'][ $card ]['title'] ) ?></h2>
					<a href="<?= $to ?>"><?= e( $home['closing'][ $card ]['link'] ) ?></a>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<script>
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
