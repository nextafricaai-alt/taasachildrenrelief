<?php
// Top of an inner page. With $hero (a photo from the content files) the words sit over the photo;
// its "tint" is brown, brown-deep (more contrast), green, teal or ochre. Without it the plain cream top is used.
?>
<section class="page-head<?= isset( $hero ) ? ' page-head--photo tint-' . e( $hero['tint'] ) . ( isset( $hero_class ) ? ' ' . $hero_class : '' ) : '' ?>"<?php if ( isset( $hero ) ) : ?> style="--focus: <?= e( $hero['focus'] ) ?>; --focus-phone: <?= e( $hero['focus_phone'] ) ?>"<?php endif; ?>>
	<?php if ( isset( $hero ) ) { photo( $hero, true ); } ?>
	<div class="wrap">
		<h1><?= e( $heading ) ?></h1>
		<?php if ( ! empty( $lead ) ) : ?>
			<p><?= e( $lead ) ?></p>
		<?php endif; ?>
	</div>
</section>
