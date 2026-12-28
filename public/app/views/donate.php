<section class="page-head">
	<div class="wrap">
		<h1><?= e( $page['title'] ) ?></h1>
		<p><?= e( $page['text'] ) ?></p>
	</div>
</section>

<section class="give">
	<div class="wrap">
		<h2><?= e( content( 'home' )['give']['title'] ) ?></h2>
		<?php require __DIR__ . '/campaign-list.php'; ?>
	</div>
</section>

<?php
$purpose = 'where it is needed most';
require __DIR__ . '/how-to-give.php';
?>

<section class="section">
	<div class="wrap prose-wide">
		<h2>Other ways to help</h2>
		<p>You can also volunteer, partner with us, sponsor a child’s education, or give food and supplies.</p>
		<a class="more" href="/get-involved">See how to get involved</a>
	</div>
</section>
