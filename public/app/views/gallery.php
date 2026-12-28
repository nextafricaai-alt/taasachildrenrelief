<?php
$heading = $page['title'];
$lead    = $page['text'];
require __DIR__ . '/page-head.php';
?>

<?php foreach ( content( 'gallery' ) as $n => $album ) : ?>
	<section class="album">
		<div class="wrap">
			<h2><?= e( $album['title'] ) ?></h2>
			<ul class="photos">
				<?php foreach ( $album['photos'] as $m => $photo ) : ?>
					<li><a href="<?= e( asset( 'img/' . $photo['file'] ) ) ?>"><?php photo( $photo, 0 === $n && $m < 2 ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endforeach; ?>

<?php require __DIR__ . '/photo-viewer.php'; ?>
