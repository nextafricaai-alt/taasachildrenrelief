<?php
$bank     = $site['bank'];
$accounts = array_filter( array( 'Account number (US dollars)' => $bank['account_usd'], 'Account number (Uganda shillings)' => $bank['account_ugx'] ) );
$details  = array( 'Account name' => $bank['account_name'] ) + $accounts + array( 'Bank' => $bank['bank_name'], 'SWIFT code' => $bank['swift'], 'Country' => $bank['country'] );
?>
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

<section class="section section--cream" id="how">
	<div class="wrap split split--top">
		<div class="prose">
			<h2>How to give</h2>
			<?php if ( $accounts ) : ?>
				<p>Please donate by bank transfer, using your name or organisation as the payment reference. Then email us so we can send your receipt and thank you.</p>
				<a class="btn btn--ink" href="<?= e( mail_link( 'Receipt for my donation: ' . $campaign['title'] ) ) ?>">Email us for a receipt</a>
			<?php else : ?>
				<p>Donations are made by bank transfer. Email us and we will send you the account number and, once your gift arrives, a receipt.</p>
				<a class="btn btn--ink" href="<?= e( mail_link( 'I would like to give: ' . $campaign['title'] ) ) ?>">Email us to give</a>
			<?php endif; ?>
			<p>Prefer to talk? Call <a href="tel:<?= e( preg_replace( '/[^+0-9]/', '', $site['phone'] ) ) ?>"><?= e( $site['phone'] ) ?></a> or write to <?= e( $site['email'] ) ?>.</p>
		</div>
		<dl class="details">
			<?php foreach ( $details as $label => $value ) : ?>
				<div>
					<dt><?= e( $label ) ?></dt>
					<dd><?= e( $value ) ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>
