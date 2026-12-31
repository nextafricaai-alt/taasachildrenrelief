<section class="section give">
	<div class="wrap">
		<h2 id="reels"><?= e( $reels['title'] ) ?></h2>
		<p class="reels__lead"><?= e( $reels['text'] ) ?></p>
		<ul class="reels" tabindex="0" aria-labelledby="reels">
			<?php foreach ( $reels['items'] as $reel ) : ?>
				<li class="reel">
					<video muted loop playsinline preload="none" width="540" height="960" poster="<?= e( asset( "video/{$reel['file']}.webp" ) ) ?>" src="<?= e( asset( "video/{$reel['file']}.mp4" ) ) ?>" aria-hidden="true" tabindex="-1"></video>
					<h3><?= e( $reel['title'] ) ?></h3>
					<button type="button"><span class="unseen">Play: <?= e( $reel['title'] ) ?></span></button>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<script>
	// Reels have no sound. They play while on screen; pressing one pauses or plays it.
	// People who asked for less motion or less data press play themselves.
	(function () {
		const calm = matchMedia('(prefers-reduced-motion: reduce)').matches || navigator.connection?.saveData;
		document.querySelectorAll('.reel').forEach((reel) => {
			const video = reel.querySelector('video'), button = reel.querySelector('button'), title = reel.querySelector('h3').textContent;
			let wanted = !calm;
			const label = () => {
				reel.classList.toggle('is-playing', !video.paused);
				button.firstChild.textContent = (video.paused ? 'Play: ' : 'Pause: ') + title;
			};
			video.addEventListener('play', label);
			video.addEventListener('pause', label);
			button.addEventListener('click', () => {
				wanted = video.paused;
				if (wanted) video.play().catch(() => {}); else video.pause();
			});
			new IntersectionObserver(([entry]) => {
				if (!entry.isIntersecting) video.pause();
				else if (wanted) video.play().catch(() => {});
			}, { threshold: 0.5 }).observe(reel);
		});
	})();
</script>
