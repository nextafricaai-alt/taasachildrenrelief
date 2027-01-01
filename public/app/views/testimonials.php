<?php
// Stacked cards: each one slides over the one before it as the page scrolls. Hidden until there is a testimonial.
$voices = content( 'home' )['testimonials'];
if ( ! $voices['items'] ) {
	return;
}
?>
<section class="voices">
	<div class="wrap voices__in">
		<h2><?= e( $voices['title'] ) ?></h2>
		<div class="voices__cards">
			<?php foreach ( $voices['items'] as $n => $voice ) : ?>
				<figure class="voice<?= 'Name coming soon' === $voice['name'] ? ' voice--soon' : '' ?>" style="--n: <?= $n ?>">
					<blockquote><?= e( $voice['quote'] ) ?></blockquote>
					<figcaption>
						<b><?= e( $voice['name'] ) ?></b>
						<?php if ( '' !== ( $voice['role'] ?? '' ) ) : ?>
							<span><?= e( $voice['role'] ) ?></span>
						<?php endif; ?>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<script>
	// Stack the cards only when a whole card fits on the screen, so no words are ever covered before they can be read.
	(function () {
		var stack = document.querySelector('.voices__cards'), cards = stack.children, bar = document.querySelector('.top');
		function fit() {
			stack.classList.remove('is-stacked');
			stack.style.removeProperty('--tall');
			var tall = Math.max.apply(null, Array.prototype.map.call(cards, function (card) { return card.offsetHeight; }));
			stack.style.setProperty('--tall', tall + 'px');
			stack.classList.toggle('is-stacked', bar.offsetHeight + 24 + (cards.length - 1) * 14 + tall < innerHeight);
		}
		var width = 0, height = 0;
		addEventListener('resize', function () {
			// Phones change the height a little when their address bar hides. Ignore that.
			if (innerWidth === width && Math.abs(innerHeight - height) < 120) return;
			width = innerWidth; height = innerHeight; fit();
		});
		width = innerWidth; height = innerHeight;
		fit();
		document.fonts.ready.then(fit);
	})();
</script>
