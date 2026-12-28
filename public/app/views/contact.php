<section class="page-head">
	<div class="wrap">
		<h1>Talk to us</h1>
		<p>Ask about our work, offer to volunteer, or tell us how you would like to partner with us.</p>
	</div>
</section>

<section class="section">
	<div class="wrap split split--top">
		<dl class="details details--large">
			<div>
				<dt>Call</dt>
				<dd><a href="tel:<?= e( preg_replace( '/[^+0-9]/', '', $site['phone'] ) ) ?>"><?= e( $site['phone'] ) ?></a></dd>
			</div>
			<div>
				<dt>Email</dt>
				<dd><a href="mailto:<?= e( $site['email'] ) ?>"><?= e( $site['email'] ) ?></a></dd>
			</div>
			<div>
				<dt>Visit</dt>
				<dd><?= e( $site['location'] ) ?></dd>
			</div>
		</dl>
		<?php photo( content( 'home' )['partner']['photo'], true ); ?>
	</div>
</section>
