<?php
$heading = $page['title'];
$lead    = $page['text'];
require __DIR__ . '/page-head.php';
?>

<?php
$groups = array( 'Giving and helping' => content( 'faqs' ) );
foreach ( content( 'programmes' ) as $programme ) {
	$groups[ $programme['title'] ] = $programme['faqs'];
}
?>
<section class="section">
	<div class="wrap faq-groups">
		<?php foreach ( $groups as $group => $faqs ) : ?>
			<div class="faqs">
				<h2><?= e( $group ) ?></h2>
				<div>
					<?php foreach ( $faqs as $faq ) : ?>
						<details>
							<summary><?= e( $faq['question'] ) ?></summary>
							<p><?= e( $faq['answer'] ) ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>
		<p>Can’t find your answer? <a href="/contact">Contact us</a>.</p>
	</div>
</section>
