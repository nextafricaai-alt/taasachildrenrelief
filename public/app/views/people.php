<?php
// A group of people as portrait cards. Expects $people ({title, items}) and $people_class. Hidden while the group is empty.
if ( ! $people['items'] ) {
	return;
}
?>
<section class="section <?= e( $people_class ) ?>">
	<div class="wrap">
		<h2><?= e( $people['title'] ) ?></h2>
		<ul class="people">
			<?php foreach ( $people['items'] as $person ) : ?>
				<li>
					<?php if ( ! empty( $person['photo'] ) ) : ?>
						<div class="people__photo" style="--focus: <?= e( $person['photo']['focus'] ?? '50% 20%' ) ?>"><?php photo( array( 'alt' => '' ) + $person['photo'] ); ?></div>
					<?php else : ?>
						<?php $initials = implode( '', array_map( fn( $word ) => mb_substr( $word, 0, 1 ), array_slice( explode( ' ', $person['name'] ), 0, 2 ) ) ); ?>
						<div class="people__photo" aria-hidden="true"><?= e( $initials ) ?></div>
					<?php endif; ?>
					<h3><?= e( $person['name'] ) ?></h3>
					<p><?= e( $person['role'] ) ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
