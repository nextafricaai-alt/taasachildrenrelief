<?php foreach ( content( 'programmes' ) as $slug => $programme ) : ?>
	<?php if ( ! empty( $bands ) ) : ?><section class="band"><?php endif; ?>
	<article class="programme<?= empty( $bands ) ? '' : ' wrap' ?>">
		<div class="programme__photo"><?php photo( $programme['photo'] ); ?></div>
		<div class="programme__text">
			<<?= $heading_tag ?? 'h3' ?> class="programme__title"><?= e( $programme['title'] ) ?></<?= $heading_tag ?? 'h3' ?>>
			<p><?= e( $programme['summary'] ) ?></p>
			<ul>
				<?php foreach ( $programme['highlights'] as $item ) : ?>
					<li><?= e( $item ) ?></li>
				<?php endforeach; ?>
			</ul>
			<div class="programme__actions">
				<a class="btn btn--sun" href="/give/<?= e( $programme['campaign'] ) ?>">Donate to this programme<span class="unseen">: <?= e( $programme['title'] ) ?></span></a>
				<a class="more" href="/programmes/<?= e( $slug ) ?>"><?= e( $programme['link'] ) ?></a>
			</div>
		</div>
	</article>
	<?php if ( ! empty( $bands ) ) : ?></section><?php endif; ?>
<?php endforeach; ?>
