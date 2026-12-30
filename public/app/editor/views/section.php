<?php
$title      = $section['title'];
$current    = $key;
$body_class = 'editing';
require __DIR__ . '/head.php';
$start = array(
	'section' => $key,
	'fields'  => $section['fields'],
	'values'  => section_values( $section ),
	'version' => section_version( $section ),
	'photos'  => photo_library(),
);
?>
<main class="form">
	<div class="form__head">
		<h1><?= e( $title ) ?></h1>
		<div class="form__actions">
			<p id="status" role="status"></p>
			<button type="button" id="show-preview">Preview</button>
			<button type="button" id="discard" hidden>Discard</button>
			<button class="main" type="button" id="publish" disabled>Publish</button>
		</div>
	</div>
	<?php if ( isset( $section['note'] ) ) : ?><p class="note"><?= e( $section['note'] ) ?></p><?php endif; ?>
	<p class="error form__error" id="problem" role="alert" hidden></p>
	<form id="fields" autocomplete="off" novalidate></form>
	<noscript><p class="error">The editor needs JavaScript. Turn it on in your browser, then reload this page.</p></noscript>
</main>
<section class="preview" aria-label="Preview">
	<div class="preview__bar">
		<p>Preview. Press any words or photo to edit them.</p>
		<div role="group" aria-label="Preview size">
			<button type="button" data-width="1280" aria-pressed="true">Computer</button>
			<button type="button" data-width="390" aria-pressed="false">Phone</button>
		</div>
		<button type="button" id="hide-preview">Back to editing</button>
	</div>
	<div class="preview__stage" id="stage"></div>
</section>

<dialog class="box library" id="library" aria-labelledby="library-title">
	<div class="box__head">
		<h2 id="library-title">Choose a photo</h2>
		<button type="button" data-close>Close</button>
	</div>
	<div class="library__add">
		<label class="button main" for="upload">Upload from this device</label>
		<input class="unseen" id="upload" type="file" accept="image/jpeg,image/png,image/webp" multiple>
		<p>JPG, PNG or WebP. Check that you have permission to show the people in it.</p>
	</div>
	<p class="error" id="library-problem" role="alert" hidden></p>
	<p class="unseen" id="library-status" role="status"></p>
	<ul id="library-photos"></ul>
	<div class="box__foot" id="library-foot" hidden><button class="main" type="button" id="library-add">Add photos</button></div>
</dialog>
<script type="application/json" id="start"><?= json_encode( $start, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR ) ?></script>
<?php require __DIR__ . '/foot.php'; ?>
