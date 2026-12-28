<?php
// Expects $purpose, $heading_give and, on campaign pages, $campaign.
$bank     = $site['bank'];
$accounts = array_filter( array( 'Account number (US dollars)' => $bank['account_usd'], 'Account number (Uganda shillings)' => $bank['account_ugx'] ) );
$details  = array( 'Account name' => $bank['account_name'] ) + $accounts + array( 'Bank' => $bank['bank_name'], 'SWIFT code' => $bank['swift'], 'Country' => $bank['country'] );
?>
<section class="section section--cream" id="how">
	<div class="wrap split split--top">
		<div class="prose">
			<h2><?= e( $heading_give ) ?></h2>
			<p>Pay by mobile money or card, in Uganda shillings or US dollars, through SwApp.</p>
			<?php $pay_class = 'btn--sun'; require __DIR__ . '/pay-button.php'; ?>
			<?php if ( isset( $campaign ) ) : ?>
				<p>All online gifts arrive on one payment page. To put yours towards “<?= e( $purpose ) ?>”, <a href="<?= e( mail_link( 'My online gift is for: ' . $purpose ) ) ?>">email us</a> once you have paid.</p>
			<?php else : ?>
				<p>Need a receipt? <a href="<?= e( mail_link( 'Receipt for my online donation' ) ) ?>">Email us</a> once you have paid.</p>
			<?php endif; ?>
		</div>
		<div class="bank">
			<h3>Or give by bank transfer</h3>
			<dl class="details">
				<?php foreach ( $details as $label => $value ) : ?>
					<div>
						<dt><?= e( $label ) ?></dt>
						<dd><?= e( $value ) ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
			<?php if ( $accounts ) : ?>
				<p>Use your name as the payment reference, then <a href="<?= e( mail_link( 'Receipt for my donation: ' . $purpose ) ) ?>">email us for a receipt</a>.</p>
			<?php else : ?>
				<p><a href="<?= e( mail_link( 'I would like to give by bank transfer: ' . $purpose ) ) ?>">Email us for the account number</a>, or call <a href="tel:<?= e( preg_replace( '/[^+0-9]/', '', $site['phone'] ) ) ?>"><?= e( $site['phone'] ) ?></a>.</p>
			<?php endif; ?>
		</div>
	</div>
</section>
