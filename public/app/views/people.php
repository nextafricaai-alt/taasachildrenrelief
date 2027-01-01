<?php
// A group of people as portrait cards. Expects $people ({label, title, items}), $people_class and $people_id. Hidden while the group is empty.
if ( ! $people['items'] ) {
	return;
}
?>
<section class="section <?= e( $people_class ) ?>" id="<?= e( $people_id ) ?>">
	<div class="wrap">
		<p class="label"><?= e( $people['label'] ) ?></p>
		<h2><?= e( $people['title'] ) ?></h2>
		<ul class="people">
			<?php foreach ( $people['items'] as $person ) : ?>
				<li>
					<?php if ( ! empty( $person['photo'] ) ) : ?>
						<div class="people__photo" style="--focus: <?= e( $person['photo']['focus'] ?? '50% 20%' ) ?>"><?php photo( array( 'alt' => '' ) + $person['photo'] ); ?></div>
					<?php else : ?>
						<?php // No photo yet: a plain outline of a person. ?>
						<div class="people__photo"><svg viewBox="0 0 80 100" aria-hidden="true"><circle cx="40" cy="42" r="16"/><path d="M8 100c0-22 14-34 32-34s32 12 32 34z"/></svg></div>
					<?php endif; ?>
					<h3><?= e( $person['name'] ) ?></h3>
					<p><?= e( $person['role'] ) ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
