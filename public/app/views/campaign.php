<section class="page-head">
	<div class="wrap">
		<h1><?= e( $campaign['heading'] ) ?></h1>
		<p><?= e( $campaign['intro'] ) ?></p>
	</div>
</section>

<section class="give">
	<div class="wrap campaign">
		<p class="gift__lead"><strong><?= e( $campaign['lead']['amount'] ) ?></strong> <?= e( $campaign['lead']['text'] ) ?></p>
		<div class="gift gift--plain">
			<ul>
				<?php foreach ( $campaign['tiers'] as $tier ) : ?>
					<li><b><?= e( $tier['amount'] ) ?></b> <span><?= e( $tier['text'] ) ?></span></li>
				<?php endforeach; ?>
			</ul>
			<a class="btn btn--sun" href="#how">How to give</a>
		</div>
	</div>
</section>

<section class="partner">
	<div class="wrap partner__in">
		<div>
			<h2>What your gift provides</h2>
			<ul>
				<?php foreach ( $campaign['provides'] as $item ) : ?>
					<li><?= e( $item ) ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php photo( $campaign['photo'] ); ?>
	</div>
</section>

<?php
$purpose = $campaign['title'];
require __DIR__ . '/how-to-give.php';
