<section class="page-head page-head--photo">
	<?php photo( $page['photo'], true ); ?>
	<div class="wrap">
		<h1><?= e( $page['title'] ) ?></h1>
		<p><?= e( $page['text'] ) ?></p>
	</div>
</section>

<section class="programmes programmes--page">
	<div class="wrap">
		<?php
		$heading_tag = 'h2';
		require __DIR__ . '/programme-list.php';
		?>
	</div>
</section>
