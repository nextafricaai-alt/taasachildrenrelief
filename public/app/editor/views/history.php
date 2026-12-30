<?php $title = 'Earlier versions'; $current = 'history'; require __DIR__ . '/head.php'; ?>
<main class="plain">
	<h1>Earlier versions</h1>
	<p>Every time you publish, the website as it was before is kept here. The last <?= HISTORY_KEPT ?> versions are kept. Going back changes the whole website, and you can undo that here too.</p>
	<?php if ( $entries ) : ?>
		<ul class="versions">
			<?php foreach ( $entries as $id => $entry ) : ?>
				<?php $when = ( new DateTime( '@' . (int) $entry['time'] ) )->setTimezone( new DateTimeZone( 'Africa/Kampala' ) )->format( 'j F Y, g:i a' ); ?>
				<li>
					<div><b><?= e( $when ) ?></b><span>Before this change: <?= e( $entry['what'] ) ?></span></div>
					<button type="button" data-restore="<?= e( $id ) ?>" data-when="<?= e( $when ) ?>">Go back to this<span class="unseen"> version from <?= e( $when ) ?></span></button>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php else : ?>
		<p class="empty">Nothing here yet. The first version appears when you publish a change.</p>
	<?php endif; ?>
	<h2>Keep your own copy</h2>
	<p>Download all the words and settings of the website in one file. Photos are not included.</p>
	<p><a class="button" href="/editor/copy">Download a copy</a></p>
</main>
<?php require __DIR__ . '/foot.php'; ?>
