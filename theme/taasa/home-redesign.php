<?php
/**
 * Redesigned homepage. Loaded by the template_include filter in functions.php.
 * It prints its own header and footer so Lenity's stay in place on the other pages.
 */

defined( 'ABSPATH' ) || exit;

$contact = taasa_contact();
$tel     = 'tel:' . preg_replace( '/[^+0-9]/', '', $contact['phone'] );
$nav     = array(
	'#programmes'                 => 'What we do',
	'#donate'                     => 'Ways to give',
	taasa_page_url( 'about-us1' ) => 'About us',
	taasa_page_url( 'contact-us1' ) => 'Contact',
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#FFF200">
	<?php if ( ! current_theme_supports( 'title-tag' ) ) : ?>
		<title><?php echo esc_html( wp_get_document_title() ); ?></title>
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body class="taasa-home<?php echo is_admin_bar_showing() ? ' admin-bar' : ''; ?>">
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>

<header class="top">
	<div class="wrap top__in">
		<a class="top__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( taasa_asset( 'img/logo-dark.png' ) ); ?>" alt="Taasa Children Relief, home" width="350" height="100">
		</a>
		<nav class="top__nav" aria-label="Main">
			<?php foreach ( $nav as $url => $label ) : ?>
				<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>
		<a class="btn btn--ink top__give" href="#donate">Donate</a>
		<details class="menu">
			<summary>Menu</summary>
			<nav aria-label="Mobile">
				<?php foreach ( $nav as $url => $label ) : ?>
					<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</nav>
		</details>
	</div>
</header>

<main id="main">
	<section class="hero">
		<div class="wrap hero__in">
			<div class="hero__text">
				<h1>Give hope. Change the life of a vulnerable child today.</h1>
				<p>We support vulnerable children and families in Uganda through education, nutrition, healthcare and community development.</p>
				<div class="actions">
					<a class="btn btn--ink" href="#donate">Donate today</a>
					<a class="btn btn--line" href="#programmes">Explore our programmes</a>
				</div>
			</div>
			<div class="sign">
				<div class="sign__face">
					<?php
					taasa_photo(
						array( 'file' => 'boxes-boys.webp', 'w' => 1080, 'h' => 720, 'alt' => 'Two smiling boys holding boxes of supplies from Taasa Children Relief' ),
						'(min-width: 900px) 560px, 90vw',
						true
					);
					?>
				</div>
			</div>
		</div>
	</section>

	<section class="about">
		<div class="wrap about__in">
			<h2>Transforming lives, one child at a time</h2>
			<div class="about__text">
				<p>Every child deserves education, nutritious food, proper healthcare and a safe place to grow up.</p>
				<p>Taasa Children Relief is a non-profit humanitarian organisation founded in 2022 by Kavuma Kelvin David. From our base in Kampala, we work with vulnerable children and underserved communities across Uganda.</p>
				<a class="more" href="<?php echo esc_url( taasa_page_url( 'about-us1' ) ); ?>">Read our story</a>
			</div>
		</div>
		<div class="wrap">
			<figure class="about__photo">
				<?php taasa_photo( array( 'file' => 'team-waving.webp', 'w' => 1800, 'h' => 1200, 'alt' => 'The Taasa Children Relief team in bright green shirts, waving outdoors' ), '100vw' ); ?>
			</figure>
			<dl class="figures">
				<?php foreach ( taasa_figures() as $figure ) : ?>
					<div>
						<dt><?php echo esc_html( $figure[1] ); ?></dt>
						<dd><?php echo esc_html( $figure[0] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	</section>

	<section class="programmes" id="programmes">
		<div class="wrap">
			<h2>Three programmes, built around what children need</h2>
			<?php foreach ( taasa_programmes() as $programme ) : ?>
				<article class="programme">
					<div class="programme__photo"><?php taasa_photo( $programme['photo'], '(min-width: 900px) 50vw, 100vw' ); ?></div>
					<div class="programme__text">
						<h3><?php echo esc_html( $programme['title'] ); ?></h3>
						<p><?php echo esc_html( $programme['text'] ); ?></p>
						<ul>
							<?php foreach ( $programme['items'] as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>
						<a class="more" href="<?php echo esc_url( taasa_page_url( $programme['page'] ) ); ?>"><?php echo esc_html( $programme['link'] ); ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="give" id="donate">
		<div class="wrap">
			<div class="give__head">
				<h2>See what your gift will do</h2>
				<p>Choose a campaign. Each page explains how to send your donation and how to get a receipt.</p>
			</div>
			<div class="give__list">
				<?php foreach ( taasa_campaigns() as $campaign ) : ?>
					<article class="gift">
						<h3><?php echo esc_html( $campaign['title'] ); ?></h3>
						<p class="gift__lead"><strong><?php echo esc_html( $campaign['lead'][0] ); ?></strong> <?php echo esc_html( $campaign['lead'][1] ); ?></p>
						<ul>
							<?php foreach ( $campaign['more'] as $tier ) : ?>
								<li><b><?php echo esc_html( $tier[0] ); ?></b> <span><?php echo esc_html( $tier[1] ); ?></span></li>
							<?php endforeach; ?>
						</ul>
						<a class="btn btn--sun" href="<?php echo esc_url( taasa_page_url( $campaign['page'] ) ); ?>"><?php echo esc_html( $campaign['cta'] ); ?></a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="partner">
		<div class="wrap partner__in">
			<div>
				<h2>Partner with Taasa</h2>
				<p>We bring communities, partners and compassionate people together to create lasting change for vulnerable children.</p>
				<ul>
					<?php foreach ( taasa_reasons() as $reason ) : ?>
						<li><?php echo esc_html( $reason ); ?></li>
					<?php endforeach; ?>
				</ul>
				<a class="btn btn--ink" href="<?php echo esc_url( taasa_page_url( 'contact-us1' ) ); ?>">Talk to us</a>
			</div>
			<?php taasa_photo( array( 'file' => 'volunteers.webp', 'w' => 1080, 'h' => 720, 'alt' => 'Four Taasa volunteers holding packed relief boxes' ), '(min-width: 900px) 50vw, 100vw' ); ?>
		</div>
	</section>
</main>

<footer class="foot">
	<div class="wrap foot__in">
		<img src="<?php echo esc_url( taasa_asset( 'img/logo-light.png' ) ); ?>" alt="Taasa Children Relief" width="350" height="100" loading="lazy">
		<address>
			<a href="<?php echo esc_url( $tel ); ?>"><?php echo esc_html( $contact['phone'] ); ?></a>
			<a href="<?php echo esc_url( 'mailto:' . $contact['email'] ); ?>"><?php echo esc_html( $contact['email'] ); ?></a>
			<span><?php echo esc_html( $contact['location'] ); ?></span>
		</address>
		<nav aria-label="Footer">
			<?php foreach ( $nav as $url => $label ) : ?>
				<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
	<p class="wrap foot__legal">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Taasa Children Relief</p>
</footer>
<script>
	// Close the mobile menu after choosing a section on this page.
	document.querySelectorAll('.menu a').forEach(function (a) {
		a.addEventListener('click', function () { a.closest('details').open = false; });
	});
</script>
<?php wp_footer(); ?>
</body>
</html>
