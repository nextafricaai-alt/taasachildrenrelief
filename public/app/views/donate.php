<?php
$heading    = $page['hero_words'];
$hero_class = 'page-head--words';
require __DIR__ . '/page-head.php';

$purpose      = 'where it is needed most';
$heading_give = $page['title'];
require __DIR__ . '/how-to-give.php';
?>

<section class="give">
	<div class="wrap">
		<h2><?= e( content( 'home' )['give']['title'] ) ?></h2>
		<?php require __DIR__ . '/campaign-list.php'; ?>
	</div>
</section>

<section class="section">
	<div class="wrap prose-wide">
		<h2>Other ways to help</h2>
		<p>You can also volunteer, partner with us, <a href="/give/sponsor-a-child">sponsor a child</a>, or give food and supplies.</p>
		<a class="more" href="/get-involved">See how to get involved</a>
	</div>
</section>
