<dialog class="viewer" aria-label="Photo">
	<img alt="">
	<p></p>
	<form method="dialog"><button class="btn btn--sun">Close</button></form>
</dialog>
<script>
	// Open photos in a viewer. Without JavaScript the links open the photo itself.
	(function () {
		var viewer = document.querySelector('.viewer');
		document.querySelectorAll('.photos a').forEach(function (link) {
			link.addEventListener('click', function (event) {
				if (event.ctrlKey || event.metaKey || event.shiftKey) return;
				event.preventDefault();
				var alt = link.querySelector('img').alt;
				viewer.querySelector('img').src = link.href;
				viewer.querySelector('img').alt = alt;
				viewer.querySelector('p').textContent = alt;
				viewer.showModal();
			});
		});
		viewer.addEventListener('click', function (event) { if (event.target === viewer) viewer.close(); });
	})();
</script>
