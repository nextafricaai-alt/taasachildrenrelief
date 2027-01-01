<?php
$heading = $about['title'];
require __DIR__ . '/page-head.php';
?>

<section class="section">
	<div class="wrap split about__intro">
		<?php photo( $about['photo'], true ); ?>
		<div class="prose prose--story">
			<h2><?= e( $about['story_title'] ) ?></h2>
			<?php foreach ( $about['intro'] as $text ) : ?>
				<p><?= e( $text ) ?></p>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
require __DIR__ . '/purpose.php';

$people       = $about['team'];
$people_class = 'section--cream';
require __DIR__ . '/people.php';

$people       = $about['board'];
$people_class = 'section--board';
require __DIR__ . '/people.php';

$reels = $about['reels'];
require __DIR__ . '/reels.php';
?>

<section class="section section--cream">
	<div class="wrap">
		<h2 id="projects"><?= e( $about['projects']['title'] ) ?></h2>
		<ul class="projects" tabindex="0" aria-labelledby="projects">
			<?php foreach ( $about['projects']['items'] as $project ) : ?>
				<li class="project" style="--focus: <?= e( $project['photo']['focus'] ) ?>">
					<?php photo( $project['photo'] ); ?>
					<div>
						<h3><?= e( $project['title'] ) ?></h3>
						<p class="project__figure"><strong><?= e( $project['number'] ) ?></strong> <?= e( $project['label'] ) ?></p>
						<p><?= e( $project['summary'] ) ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<h2><?= e( $about['leaders']['title'] ) ?></h2>
		<p class="leaders__text"><?= e( $about['leaders']['text'] ) ?></p>
		<ul class="photos photos--three">
			<?php foreach ( $about['leaders']['photos'] as $photo ) : ?>
				<li><a href="<?= e( asset( 'img/' . $photo['file'] ) ) ?>"><?php photo( $photo ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php require __DIR__ . '/partners.php'; ?>

<section class="give film">
	<div class="wrap">
		<h2><?= e( $about['video']['title'] ) ?></h2>
		<p><?= e( $about['video']['text'] ) ?></p>
		<video controls muted loop playsinline preload="none" width="1024" height="576" poster="<?= e( asset( $about['video']['poster'] ) ) ?>" src="<?= e( asset( $about['video']['file'] ) ) ?>" aria-label="<?= e( $about['video']['title'] ) ?>"></video>
	</div>
</section>
<script>
	// Play without sound while the video is on screen. People who asked for less motion or less data press play themselves.
	(function () {
		const video = document.querySelector('.film video');
		if (matchMedia('(prefers-reduced-motion: reduce)').matches || navigator.connection?.saveData) return;
		let stoppedHere = true; // false once the visitor pauses it, so scrolling does not start it again
		new IntersectionObserver(([entry]) => {
			if (entry.isIntersecting) {
				if (stoppedHere) video.play().catch(() => {});
			} else if (!video.paused) {
				video.pause();
				stoppedHere = true;
			}
		}, { threshold: 0.4 }).observe(video);
		video.addEventListener('playing', () => { stoppedHere = false; });
	})();
</script>

<section class="section">
	<div class="wrap">
		<h2><?= e( $about['gallery']['title'] ) ?></h2>
		<ul class="photos photos--four">
			<?php foreach ( $about['gallery']['photos'] as $photo ) : ?>
				<li><a href="<?= e( asset( 'img/' . $photo['file'] ) ) ?>"><?php photo( $photo ); ?></a></li>
			<?php endforeach; ?>
		</ul>
		<p class="photos__more"><a class="btn btn--ink" href="/gallery">See all photos</a></p>
	</div>
</section>

<section class="programmes">
	<div class="wrap">
		<h2><?= e( $about['pillars_title'] ) ?></h2>
		<?php require __DIR__ . '/programme-list.php'; ?>
	</div>
</section>

<?php require __DIR__ . '/photo-viewer.php'; ?>
