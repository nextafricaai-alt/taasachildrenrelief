<?php
$heading = $page['title'];
$lead    = $page['text'];
require __DIR__ . '/page-head.php';
?>

<section class="programmes programmes--page">
	<div class="wrap">
		<?php
		$heading_tag = 'h2';
		require __DIR__ . '/programme-list.php';
		?>
	</div>
</section>
