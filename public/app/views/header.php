<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e( $title ? "$title | {$site['name']}" : "{$site['name']} | Support for vulnerable children in Uganda" ) ?></title>
	<meta name="description" content="<?= e( $description ) ?>">
	<meta name="theme-color" content="#17342F">
	<?php if ( 200 === http_response_code() ) : ?>
		<link rel="canonical" href="<?= e( $site['url'] . $path ) ?>">
	<?php endif; ?>
	<meta property="og:type" content="website">
	<meta property="og:title" content="<?= e( $title ?? $site['name'] ) ?>">
	<meta property="og:description" content="<?= e( $description ) ?>">
	<meta property="og:url" content="<?= e( $site['url'] . $path ) ?>">
	<meta property="og:image" content="<?= e( $site['url'] ) ?>/assets/img/share.jpg">
	<?php if ( '/' === $path ) : ?>
		<?php // Tells search engines the name of the website and who runs it.
		$about_site = array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				array( '@type' => 'WebSite', 'name' => $site['name'], 'alternateName' => 'Taasa', 'url' => $site['url'] . '/' ),
				array( '@type' => 'NGO', 'name' => $site['name'], 'alternateName' => 'Taasa', 'url' => $site['url'] . '/', 'logo' => $site['url'] . '/assets/img/icon.png', 'email' => $site['email'], 'telephone' => $site['phone'], 'address' => $site['location'], 'sameAs' => array_values( array_filter( $site['social'] ) ) ),
			),
		);
		?>
		<script type="application/ld+json"><?= json_encode( $about_site, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ?></script>
	<?php endif; ?>
	<?php // These addresses never change, so Google can keep using the same icon. ?>
	<link rel="icon" href="/favicon.ico" sizes="48x48">
	<link rel="icon" href="/favicon.png" type="image/png" sizes="192x192">
	<link rel="apple-touch-icon" href="/apple-touch-icon.png">
	<link rel="preload" href="/assets/fonts/onest-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="/assets/fonts/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
	<?php if ( '/' === $path || '/donate' === $path ) : ?>
		<link rel="preload" href="/assets/fonts/alumni-sans.ttf" as="font" type="font/ttf" crossorigin>
	<?php endif; ?>
	<link rel="stylesheet" href="<?= e( asset( 'css/site.css' ) ) ?>">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>

<header class="top<?= '/' === $path || isset( $hero ) ? ' top--light' : '' ?>">
	<div class="wrap top__in">
		<a class="top__logo" href="/">
			<img src="<?= e( asset( 'img/logo-dark.png' ) ) ?>" alt="Taasa Children Relief, home" width="350" height="100">
			<img class="top__light" src="<?= e( asset( 'img/logo-light.png' ) ) ?>" alt="Taasa Children Relief, home" width="350" height="100">
		</a>
		<nav class="top__nav" aria-label="Main">
			<?php foreach ( $nav as $url => $label ) : ?>
				<?php $current = $url === $path || str_starts_with( $path, "$url/" ) || ( '/programmes' === $url && isset( $support[ $path ] ) ); ?>
				<?php if ( '/programmes' === $url ) : ?>
					<div class="drop">
						<a href="<?= e( $url ) ?>"<?= $current ? ' aria-current="' . ( $url === $path ? 'page' : 'true' ) . '"' : '' ?>><?= e( $label ) ?></a>
						<button class="drop__open" type="button" aria-expanded="false" aria-controls="programmes-menu"><span class="unseen">Show the programmes</span></button>
						<ul class="drop__list" id="programmes-menu">
							<?php foreach ( $support as $to => $name ) : ?>
								<li><a href="<?= e( $to ) ?>"<?= $to === $path ? ' aria-current="page"' : '' ?>><?= e( $name ) ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php else : ?>
					<a href="<?= e( $url ) ?>"<?= $current ? ' aria-current="page"' : '' ?>><?= e( $label ) ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
		<a class="btn btn--ink top__give" href="/donate">Donate</a>
		<details class="menu">
			<summary>Menu</summary>
			<nav aria-label="Mobile">
				<?php foreach ( $nav as $url => $label ) : ?>
					<a href="<?= e( $url ) ?>"<?= $url === $path || str_starts_with( $path, "$url/" ) ? ' aria-current="page"' : '' ?>><?= e( $label ) ?></a>
					<?php if ( '/programmes' === $url ) : ?>
						<?php foreach ( $support as $to => $name ) : ?>
							<a class="menu__sub" href="<?= e( $to ) ?>"<?= $to === $path ? ' aria-current="page"' : '' ?>><?= e( $name ) ?></a>
						<?php endforeach; ?>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
		</details>
	</div>
</header>

<main id="main">
