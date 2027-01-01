<?php
// Used on the homepage and About us. A strip with the logos of partners. A partner without a logo is shown by name. Hidden until there is one.
$partners = content( 'home' )['partners'];
if ( ! $partners['items'] ) {
	return;
}
?>
<section class="partners">
	<div class="wrap partners__in">
		<h2><?= e( $partners['title'] ) ?></h2>
		<ul>
			<?php foreach ( $partners['items'] as $partner ) : ?>
				<?php $link = $partner['link'] ?? ''; ?>
				<li>
					<?php if ( '' !== $link ) : ?><a href="<?= e( $link ) ?>" target="_blank" rel="noopener"><?php endif; ?>
					<?php if ( ! empty( $partner['logo'] ) ) : ?>
						<?php photo( array( 'alt' => $partner['name'] ) + $partner['logo'] ); ?>
					<?php else : ?>
						<b<?= 'Logo coming soon' === $partner['name'] ? ' class="partners__soon"' : '' ?>><?= e( $partner['name'] ) ?></b>
					<?php endif; ?>
					<?php if ( '' !== $link ) : ?><span class="unseen"> (opens in a new tab)</span></a><?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
