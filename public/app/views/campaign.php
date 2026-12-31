<?php
$heading = $campaign['heading'];
$lead    = $campaign['intro'];
require __DIR__ . '/page-head.php';
?>

<?php if ( '' !== $campaign['lead']['amount'] ) : ?>
<section class="give">
	<div class="wrap <?= isset( $campaign['form'] ) ? 'ask' : 'campaign' ?>">
		<p class="gift__lead"><strong><?= e( $campaign['lead']['amount'] ) ?></strong> <?= e( $campaign['lead']['text'] ) ?></p>
		<?php if ( isset( $campaign['form'] ) ) : ?>
			<a class="btn btn--sun" href="#message"><?= e( $campaign['cta'] ) ?></a>
		<?php else : ?>
		<div class="gift gift--plain">
			<ul>
				<?php foreach ( $campaign['tiers'] as $tier ) : ?>
					<li><b><?= e( $tier['amount'] ) ?></b> <span><?= e( $tier['text'] ) ?></span></li>
				<?php endforeach; ?>
			</ul>
			<?php $pay_class = 'btn--sun'; require __DIR__ . '/pay-button.php'; ?>
		</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<section class="partner">
	<div class="wrap partner__in">
		<div>
			<h2><?= isset( $campaign['form'] ) ? 'What your support can cover' : 'What your gift provides' ?></h2>
			<ul>
				<?php foreach ( $campaign['provides'] as $item ) : ?>
					<li><?= e( $item ) ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php photo( $campaign['photo'] ); ?>
	</div>
</section>

<?php if ( isset( $campaign['form'] ) ) : ?>
	<section class="section section--cream">
		<div class="wrap split split--top">
			<div class="prose">
				<h2><?= e( $campaign['form']['title'] ) ?></h2>
				<p><?= e( $campaign['form']['text'] ) ?></p>
				<p>Prefer to talk? Call <a href="tel:<?= e( preg_replace( '/[^+0-9]/', '', $site['phone'] ) ) ?>"><?= e( $site['phone'] ) ?></a>.</p>
			</div>
			<div class="form form--page" id="message">
				<?php if ( ! $form['errors'] && isset( $_GET['sent'] ) ) : ?>
					<h2 tabindex="-1" data-focus>Thank you for offering to help</h2>
					<p>Your message has been sent. We will reply by email.</p>
				<?php else : ?>
					<?php
					$id        = 'sponsor';
					$action    = $path . '#message';
					$values    = $form['values'];
					$errors    = $form['errors'];
					$topic     = $campaign['title'];
					$questions = $campaign['form']['fields'];
					require __DIR__ . '/form-fields.php';
					?>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php require __DIR__ . '/form-script.php'; ?>
	<?php return; ?>
<?php endif; ?>

<?php
$purpose      = $campaign['title'];
$heading_give = 'How to give';
require __DIR__ . '/how-to-give.php';
