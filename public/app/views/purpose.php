<?php $purpose = content( 'about' )['purpose']; ?>
<section class="purpose" aria-label="Our vision, mission and reach">
	<div class="wrap purpose__in">
		<?php foreach ( array( 'vision', 'mission', 'reach' ) as $part ) : ?>
			<div>
				<h2><?= e( $purpose[ $part . '_title' ] ) ?></h2>
				<p><?= e( $purpose[ $part ] ) ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
