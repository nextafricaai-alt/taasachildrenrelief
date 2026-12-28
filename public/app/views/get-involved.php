<section class="page-head">
	<div class="wrap">
		<h1><?= e( $page['title'] ) ?></h1>
		<p><?= e( $page['text'] ) ?></p>
	</div>
</section>

<section class="section">
	<div class="wrap split split--top">
		<div class="ways">
			<?php foreach ( $page['ways'] as $way ) : ?>
				<div>
					<h2><?= e( $way['title'] ) ?></h2>
					<p><?= e( $way['text'] ) ?></p>
					<a class="more" href="<?= e( mail_link( $way['subject'] ) ) ?>"><?= e( $way['cta'] ) ?></a>
				</div>
			<?php endforeach; ?>
		</div>
		<?php photo( $page['photo'], true ); ?>
	</div>
</section>

<section class="give">
	<div class="wrap ask">
		<h2>Prefer to give money?</h2>
		<a class="btn btn--sun" href="/donate">See ways to give</a>
	</div>
</section>
