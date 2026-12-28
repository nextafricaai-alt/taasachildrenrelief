<script>
	// After the page has jumped to the form, so the jump does not take the focus away again.
	addEventListener('load', () => setTimeout(() => document.querySelector('[data-focus]')?.focus({ preventScroll: true })));
	document.querySelectorAll('.form form').forEach((form) => form.addEventListener('submit', () => {
		const button = form.querySelector('[type=submit]');
		button.disabled = true;
		button.textContent = 'Sending…';
	}));
	// Coming back with the browser's Back button: make the forms usable again.
	addEventListener('pageshow', (event) => {
		if (event.persisted) document.querySelectorAll('.form [type=submit]').forEach((button) => { button.disabled = false; button.textContent = 'Send message'; });
	});
</script>
