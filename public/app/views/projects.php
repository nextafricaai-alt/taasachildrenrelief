<?php
$heading = $page['title'];
$lead    = $page['text'];
require __DIR__ . '/page-head.php';
?>

<section class="section story">
	<div class="wrap">
		<ol class="chapters chapters--first">
			<?php foreach ( content( 'projects' ) as $project ) : ?>
				<li class="chapter">
					<div>
						<div class="splash" style="--focus: <?= e( $project['photo']['focus'] ?? '50% 50%' ) ?>"><?php photo( $project['photo'] ); ?></div>
					</div>
					<div class="chapter__text">
						<?php if ( '' !== $project['place'] ) : ?>
							<p class="label"><?= e( $project['place'] ) ?></p>
						<?php endif; ?>
						<h2><?= e( $project['title'] ) ?></h2>
						<?php if ( '' !== $project['number'] ) : ?>
							<p class="feature__figure"><strong><?= e( $project['number'] ) ?></strong> <?= e( $project['label'] ) ?></p>
						<?php endif; ?>
						<p><?= e( $project['text'] ) ?></p>
						<?php if ( '' !== $project['partner'] ) : ?>
							<p class="chapter__partner">With <?= e( $project['partner'] ) ?></p>
						<?php endif; ?>
						<?php if ( $project['photos'] ) : ?>
							<ul class="photos photos--small">
								<?php foreach ( $project['photos'] as $photo ) : ?>
									<li><a href="<?= e( asset( 'img/' . $photo['file'] ) ) ?>"><?php photo( $photo ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="impact story__next">
	<div class="wrap">
		<h2><?= e( $page['next_title'] ) ?></h2>
		<p><?= e( $page['next_text'] ) ?></p>
		<a class="btn btn--big" href="/donate"><?= e( $page['button'] ) ?></a>
	</div>
</section>

<?php require __DIR__ . '/photo-viewer.php'; ?>
