<dialog class="box confirm" id="confirm" aria-labelledby="confirm-title">
	<form method="dialog">
		<h2 id="confirm-title"></h2>
		<p id="confirm-text"></p>
		<div id="confirm-password">
			<label for="confirm-input">Your password</label>
			<input id="confirm-input" type="password" autocomplete="current-password">
			<p class="error" id="confirm-error" role="alert"></p>
		</div>
		<div class="box__foot">
			<button type="button" data-close>Cancel</button>
			<button class="main" type="submit" value="yes" id="confirm-yes"></button>
		</div>
	</form>
</dialog>
<script src="<?= e( asset( 'js/editor.js' ) ) ?>"></script>
</body>
</html>
