<?php $campaign = content( 'campaigns' )[ $programme['campaign'] ]; ?>
<section class="page-head">
	<div class="wrap"><h1><?= e( $programme['title'] ) ?></h1></div>
</section>

<section class="section">
	<div class="wrap split">
		<div class="prose prose--lead">
			<?php foreach ( $programme['intro'] as $text ) : ?>
				<p><?= e( $text ) ?></p>
			<?php endforeach; ?>
		</div>
		<?php photo( $programme['photo'], true ); ?>
	</div>
</section>

<section class="section section--cream">
	<div class="wrap">
		<h2>How we help</h2>
		<div class="areas">
			<?php foreach ( $programme['areas'] as $area ) : ?>
				<div>
					<h3><?= e( $area['title'] ) ?></h3>
					<p><?= e( $area['text'] ) ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap split split--flip">
		<div class="prose">
			<h2><?= e( $programme['promise']['title'] ) ?></h2>
			<?php foreach ( $programme['promise']['text'] as $text ) : ?>
				<p><?= e( $text ) ?></p>
			<?php endforeach; ?>
		</div>
		<?php photo( $programme['second_photo'] ); ?>
	</div>
</section>

<section class="give">
	<div class="wrap ask">
		<p class="gift__lead"><strong><?= e( $campaign['lead']['amount'] ) ?></strong> <?= e( $campaign['lead']['text'] ) ?></p>
		<a class="btn btn--sun" href="/give/<?= e( $programme['campaign'] ) ?>"><?= e( $campaign['cta'] ) ?></a>
	</div>
</section>

<section class="section">
	<div class="wrap faqs">
		<h2>Questions people ask</h2>
		<div>
			<?php foreach ( $programme['faqs'] as $faq ) : ?>
				<details>
					<summary><?= e( $faq['question'] ) ?></summary>
					<p><?= e( $faq['answer'] ) ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
