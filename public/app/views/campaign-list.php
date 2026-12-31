<div class="give__list">
	<?php foreach ( content( 'campaigns' ) as $slug => $campaign ) : ?>
		<?php if ( isset( $campaign['form'] ) ) { continue; } // Sponsorship is arranged by email, not a set gift. ?>
		<article class="gift">
			<h3><?= e( $campaign['title'] ) ?></h3>
			<p class="gift__lead"><strong><?= e( $campaign['lead']['amount'] ) ?></strong> <?= e( $campaign['lead']['text'] ) ?></p>
			<ul>
				<?php foreach ( array_slice( $campaign['tiers'], 0, 2 ) as $tier ) : ?>
					<li><b><?= e( $tier['amount'] ) ?></b> <span><?= e( $tier['text'] ) ?></span></li>
				<?php endforeach; ?>
			</ul>
			<a class="btn btn--sun" href="/give/<?= e( $slug ) ?>"><?= e( $campaign['cta'] ) ?></a>
		</article>
	<?php endforeach; ?>
</div>
