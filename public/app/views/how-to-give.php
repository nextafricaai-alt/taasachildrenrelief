<?php
$bank     = $site['bank'];
$accounts = array_filter( array( 'Account number (US dollars)' => $bank['account_usd'], 'Account number (Uganda shillings)' => $bank['account_ugx'] ) );
$details  = array( 'Account name' => $bank['account_name'] ) + $accounts + array( 'Bank' => $bank['bank_name'], 'SWIFT code' => $bank['swift'], 'Country' => $bank['country'] );
?>
<section class="section section--cream" id="how">
	<div class="wrap split split--top">
		<div class="prose">
			<h2>How to give</h2>
			<?php if ( $accounts ) : ?>
				<p>Please donate by bank transfer, using your name or organisation as the payment reference. Then email us so we can send your receipt and thank you.</p>
				<a class="btn btn--ink" href="<?= e( mail_link( 'Receipt for my donation: ' . $purpose ) ) ?>">Email us for a receipt</a>
			<?php else : ?>
				<p>Donations are made by bank transfer. Email us and we will send you the account number and, once your gift arrives, a receipt.</p>
				<a class="btn btn--ink" href="<?= e( mail_link( 'I would like to give: ' . $purpose ) ) ?>">Email us to give</a>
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
