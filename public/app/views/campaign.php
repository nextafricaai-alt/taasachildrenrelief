<?php
$heading = $campaign['heading'];
$lead    = $campaign['intro'];
require __DIR__ . '/page-head.php';
?>

<section class="give">
	<div class="wrap campaign">
		<p class="gift__lead"><strong><?= e( $campaign['lead']['amount'] ) ?></strong> <?= e( $campaign['lead']['text'] ) ?></p>
		<div class="gift gift--plain">
			<ul>
				<?php foreach ( $campaign['tiers'] as $tier ) : ?>
					<li><b><?= e( $tier['amount'] ) ?></b> <span><?= e( $tier['text'] ) ?></span></li>
				<?php endforeach; ?>
			</ul>
			<?php $pay_class = 'btn--sun'; require __DIR__ . '/pay-button.php'; ?>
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
$purpose      = $campaign['title'];
$heading_give = 'How to give';
require __DIR__ . '/how-to-give.php';
