<?php foreach ( content( 'programmes' ) as $slug => $programme ) : ?>
	<article class="programme">
		<div class="programme__photo"><?php photo( $programme['photo'] ); ?></div>
		<div class="programme__text">
			<<?= $heading_tag ?? 'h3' ?> class="programme__title"><?= e( $programme['title'] ) ?></<?= $heading_tag ?? 'h3' ?>>
			<p><?= e( $programme['summary'] ) ?></p>
			<ul>
				<?php foreach ( $programme['highlights'] as $item ) : ?>
					<li><?= e( $item ) ?></li>
				<?php endforeach; ?>
			</ul>
			<a class="more" href="/programmes/<?= e( $slug ) ?>"><?= e( $programme['link'] ) ?></a>
		</div>
	</article>
<?php endforeach; ?>
