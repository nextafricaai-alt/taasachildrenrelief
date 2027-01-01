<?php
// Top of an inner page: the heading and where you are, and with $hero (a photo from the content files) a photo on a splash of paint.
// The "tint" chooses the paint: brown (orange), brown-deep (pink), green, teal (blue) or ochre (yellow).
?>
<section class="page-head<?= isset( $hero ) ? ' page-head--photo paint-' . e( $hero['tint'] ) : '' ?>">
	<div class="wrap page-head__in">
		<div class="page-head__text">
			<h1><?= e( $heading ) ?></h1>
			<nav class="crumbs" aria-label="You are here">
				<a href="/">Home</a>
				<?php if ( str_starts_with( $path, '/programmes/' ) || str_starts_with( $path, '/give/' ) ) : ?>
					<a href="/programmes">Programmes</a>
				<?php endif; ?>
				<span aria-current="page"><?= e( ( $nav + $more_nav + $support )[ $path ] ?? $title ?? $heading ) ?></span>
			</nav>
			<?php if ( ! empty( $lead ) ) : ?>
				<p class="page-head__lead"><?= e( $lead ) ?></p>
			<?php endif; ?>
		</div>
		<?php if ( isset( $hero ) ) : ?>
			<div class="splash" style="--focus: <?= e( $hero['focus'] ) ?>"><?php photo( $hero, true ); ?></div>
		<?php endif; ?>
	</div>
</section>
