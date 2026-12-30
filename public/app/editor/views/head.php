<?php // Expects $title. $current is the open screen when signed in. ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e( $title ) ?> | Taasa website editor</title>
	<link rel="icon" href="<?= e( asset( 'img/icon.png' ) ) ?>">
	<link rel="stylesheet" href="<?= e( asset( 'css/editor.css' ) ) ?>">
</head>
<body<?= isset( $body_class ) ? ' class="' . e( $body_class ) . '"' : '' ?>>
<?php if ( isset( $current ) ) : ?>
	<?php
	$groups = array();
	foreach ( editor_sections() as $id => $item ) {
		$groups[ $item['group'] ][ $id ] = $item['title'];
	}
	$groups['Editor'] = array( 'history' => 'Earlier versions', 'password' => 'Change password' );
	?>
	<header class="bar">
		<button class="bar__menu" type="button" aria-expanded="false" aria-controls="menu">Pages</button>
		<img src="<?= e( asset( 'img/logo-light.png' ) ) ?>" alt="Taasa Children Relief" width="350" height="100">
		<span class="bar__name">Website editor</span>
		<a href="/" target="_blank" rel="noopener">View website</a>
		<form method="post" action="/editor/sign-out"><button type="submit">Sign out</button></form>
	</header>
	<nav class="menu" id="menu" aria-label="Editor">
		<?php foreach ( $groups as $group => $items ) : ?>
			<h2><?= e( $group ) ?></h2>
			<ul>
				<?php foreach ( $items as $id => $label ) : ?>
					<li><a href="/editor/<?= e( $id ) ?>"<?= $id === $current ? ' aria-current="page"' : '' ?>><?= e( $label ) ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endforeach; ?>
	</nav>
<?php endif; ?>
