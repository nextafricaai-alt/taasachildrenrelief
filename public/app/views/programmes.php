<?php
$heading = $page['title'];
$lead    = $page['text'];
require __DIR__ . '/page-head.php';
?>

<?php // Each programme that needs support is its own full-width section. ?>
<?php foreach ( $support as $url => $label ) : ?>
	<?php $campaign = content( 'campaigns' )[ basename( $url ) ]; ?>
	<section class="band">
		<article class="programme wrap">
			<div class="programme__photo"><?php photo( $campaign['photo'] ); ?></div>
			<div class="programme__text">
				<h2 class="programme__title"><?= e( $label ) ?></h2>
				<p><?= e( $campaign['intro'] ) ?></p>
				<?php if ( '' !== $campaign['lead']['amount'] ) : ?>
					<p class="programme__gift"><strong><?= e( $campaign['lead']['amount'] ) ?></strong> <?= e( $campaign['lead']['text'] ) ?></p>
				<?php endif; ?>
				<ul>
					<?php foreach ( array_slice( $campaign['provides'], 0, 4 ) as $item ) : ?>
						<li><?= e( $item ) ?></li>
					<?php endforeach; ?>
				</ul>
				<div class="programme__actions">
					<a class="btn btn--sun" href="<?= e( $url ) ?>"><?= e( $campaign['cta'] ) ?></a>
				</div>
			</div>
		</article>
	</section>
<?php endforeach; ?>

<section class="section section--cream">
	<div class="wrap">
		<h2><?= e( $page['work_title'] ) ?></h2>
		<div class="work">
			<?php foreach ( content( 'programmes' ) as $slug => $programme ) : ?>
				<article>
					<?php photo( $programme['photo'] ); ?>
					<h3><a href="/programmes/<?= e( $slug ) ?>"><?= e( $programme['title'] ) ?></a></h3>
					<p><?= e( $programme['summary'] ) ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
