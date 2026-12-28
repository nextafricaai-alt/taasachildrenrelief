<?php
$heading = $about['title'];
require __DIR__ . '/page-head.php';
?>

<section class="section">
	<div class="wrap">
		<div class="prose prose--lead">
			<?php foreach ( $about['intro'] as $text ) : ?>
				<p><?= e( $text ) ?></p>
			<?php endforeach; ?>
		</div>
		<figure class="about__photo"><?php photo( $about['photo'], true ); ?></figure>
	</div>
</section>

<section class="partner partner--flush">
	<div class="wrap partner__in">
		<div>
			<h2><?= e( $about['approach']['title'] ) ?></h2>
			<p><?= e( $about['approach']['text'] ) ?></p>
			<p><a class="more" href="/gallery">See our work in pictures</a></p>
		</div>
		<?php photo( $about['approach']['photo'] ); ?>
	</div>
</section>

<section class="programmes">
	<div class="wrap">
		<h2><?= e( $about['pillars_title'] ) ?></h2>
		<?php require __DIR__ . '/programme-list.php'; ?>
	</div>
</section>
