<section class="hero">
	<div class="wrap hero__in">
		<h1><?= e( $home['hero']['title'] ) ?></h1>
		<div class="hero__text">
			<p><?= e( $home['hero']['text'] ) ?></p>
			<div class="actions">
				<a class="btn btn--ink" href="/donate">Donate today</a>
				<a class="btn btn--line" href="#programmes">Explore our programmes</a>
			</div>
		</div>
	</div>
	<div class="hero__photo"><?php photo( $home['hero']['photo'], true ); ?></div>
</section>

<section class="about">
	<div class="wrap about__in">
		<div class="about__text">
			<h2><?= e( $home['about']['title'] ) ?></h2>
			<p class="about__lead"><?= e( $home['about']['lead'] ) ?></p>
			<p><?= e( $home['about']['text'] ) ?></p>
			<a class="more" href="/about">Read our story</a>
		</div>
		<div class="sign">
			<div class="sign__face"><?php photo( $home['about']['photo'] ); ?></div>
		</div>
	</div>
	<div class="wrap">
		<dl class="figures">
			<?php foreach ( $home['figures'] as $figure ) : ?>
				<div>
					<dt><?= e( $figure['label'] ) ?></dt>
					<dd><?= e( $figure['number'] ) ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section class="programmes" id="programmes">
	<div class="wrap">
		<h2><?= e( $home['programmes_title'] ) ?></h2>
		<?php require __DIR__ . '/programme-list.php'; ?>
	</div>
</section>

<section class="give" id="donate">
	<div class="wrap">
		<div class="give__head">
			<h2><?= e( $home['give']['title'] ) ?></h2>
			<p><?= e( $home['give']['text'] ) ?></p>
		</div>
		<?php require __DIR__ . '/campaign-list.php'; ?>
	</div>
</section>

<section class="partner">
	<div class="wrap partner__in">
		<div>
			<h2><?= e( $home['partner']['title'] ) ?></h2>
			<p><?= e( $home['partner']['text'] ) ?></p>
			<ul>
				<?php foreach ( $home['partner']['reasons'] as $reason ) : ?>
					<li><?= e( $reason ) ?></li>
				<?php endforeach; ?>
			</ul>
			<a class="btn btn--ink" href="/get-involved">Get involved</a>
		</div>
		<?php photo( $home['partner']['photo'] ); ?>
	</div>
</section>
