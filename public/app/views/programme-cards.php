<?php
// The programmes as white cards, each with a drawing. Used on the homepage and About us.
$icons = array(
	'education'            => 'M8 14c8-3 17-2 24 3v36c-7-5-16-6-24-3zM56 14c-8-3-17-2-24 3v36c7-5 16-6 24-3zM4 18v38h56V18M14 24c4-1 8 0 12 1M14 32c4-1 8 0 12 1M50 24c-4-1-8 0-12 1M50 32c-4-1-8 0-12 1',
	'health-and-nutrition' => 'M32 4a13 13 0 1 1 0 26 13 13 0 0 1 0-26zM29 10h6v4h4v6h-4v4h-6v-4h-4v-6h4zM28 60V48c0-6-4-9-8-13l-5-5-6-11c-3-2-6 0-5 3l6 16 13 12v10M36 60V48c0-6 4-9 8-13l5-5 6-11c3-2 6 0 5 3l-6 16-13 12v10M19 41l-5-6M45 41l5-6',
	'climate'              => 'M32 58V28M32 36C18 38 10 30 9 16c14-1 23 6 23 20zM32 28c0-13 8-20 23-20 0 14-8 22-23 22M14 58h36M20 24l12 12M46 16L32 30',
);
?>
<div class="cards">
	<?php foreach ( content( 'programmes' ) as $slug => $programme ) : ?>
		<article class="card">
			<span class="card__icon"><svg viewBox="0 0 64 64" width="56" height="56" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="<?= e( $icons[ $slug ] ?? '' ) ?>"/></svg></span>
			<h3><?= e( $programme['title'] ) ?></h3>
			<p><?= e( $programme['summary'] ) ?></p>
			<a class="card__more" href="/programmes/<?= e( $slug ) ?>">Learn more<span class="unseen">: <?= e( $programme['title'] ) ?></span></a>
		</article>
	<?php endforeach; ?>
</div>
