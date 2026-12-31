// The website editor. Builds the form from the field list that app/editor/schema.php describes.
(() => {
	'use strict';
	const $ = (id) => document.getElementById(id);

	/** Make an element: make('p', { class: 'hint' }, 'Text', anotherElement). */
	function make(tag, attributes = {}, ...children) {
		const element = document.createElement(tag);
		for (const [name, value] of Object.entries(attributes)) {
			if (name.startsWith('on')) element.addEventListener(name.slice(2), value);
			else if (value === true) element.setAttribute(name, '');
			else if (value !== false && value != null) element.setAttribute(name, value);
		}
		element.append(...children.filter((child) => child != null));
		return element;
	}

	async function send(address, body) {
		const raw = body instanceof Blob;
		try {
			const response = await fetch(address, { method: 'POST', headers: { 'Content-Type': raw ? 'application/octet-stream' : 'application/json' }, body: raw ? body : JSON.stringify(body) });
			if (response.status === 401) return { message: 'You have been signed out. Open the editor in a new tab, sign in there, then come back and try again. Your changes are still here.' };
			const data = await response.json();
			return { ok: response.ok, ...data };
		} catch {
			return { message: 'No answer from the website. Check your internet connection and try again.' };
		}
	}

	document.querySelectorAll('dialog').forEach((box) => {
		box.querySelectorAll('[data-close]').forEach((button) => button.addEventListener('click', () => box.close('')));
	});

	/** Ask before doing something. Gives true, the password when asked for one, or null when cancelled. */
	function ask({ title, text, yes, password = false, error = '' }) {
		const box = $('confirm');
		$('confirm-title').textContent = title;
		$('confirm-text').textContent = text;
		$('confirm-yes').textContent = yes;
		$('confirm-password').hidden = !password;
		$('confirm-error').textContent = error;
		$('confirm-input').value = '';
		$('confirm-input').required = password;
		box.returnValue = '';
		box.showModal();
		if (password) $('confirm-input').focus();
		return new Promise((done) => box.addEventListener('close', () => done(box.returnValue === 'yes' ? (password ? $('confirm-input').value : true) : null), { once: true }));
	}

	/** Send something that may need the password first. Gives null when the person cancels. */
	async function sendConfirmed(address, body) {
		let result = await send(address, body);
		while (result.needs_password) {
			const password = await ask({ title: 'Confirm with your password', text: 'This changes where donors send money.', yes: 'Publish', password: true, error: result.message || '' });
			if (password === null) return null;
			result = await send(address, { ...body, password });
		}
		return result;
	}

	const menuButton = document.querySelector('.bar__menu');
	menuButton.addEventListener('click', () => {
		const open = document.body.classList.toggle('menu-open');
		menuButton.setAttribute('aria-expanded', open);
	});

	document.querySelector('.menu [aria-current]')?.scrollIntoView({ block: 'nearest' });

	document.querySelectorAll('[data-restore]').forEach((button) => button.addEventListener('click', async () => {
		if (!await ask({ title: 'Go back to this version?', text: `The whole website will be as it was on ${button.dataset.when}. Visitors see it straight away.`, yes: 'Go back' })) return;
		button.disabled = true;
		const result = await sendConfirmed('/editor/restore', { id: button.dataset.restore });
		if (result?.ok) return location.reload();
		button.disabled = false;
		if (result) ask({ title: 'That did not work', text: result.message || 'Please try again.', yes: 'OK' });
	}));

	if (!$('start')) return;

	/* ---------- Editing a page ---------- */

	const start = JSON.parse($('start').textContent);
	let { values, version } = start;
	let photos = start.photos;
	let published = JSON.stringify(values);
	let errors = {};
	let shown = []; // every box on screen: { path, open: function that shows and focuses it, text or file }

	const idOf = (path) => 'f-' + path.replace(/[^a-z0-9]/gi, '_');
	const photoOf = (file) => photos.find((photo) => photo.file === file);
	const changed = () => JSON.stringify(values) !== published;

	function touch() {
		const now = changed();
		$('publish').disabled = !now;
		$('discard').hidden = !now;
		$('status').textContent = now ? 'Not published yet' : '';
		schedulePreview();
	}

	/** Opens every closed part around an element, then focuses it. */
	function reveal(element) {
		for (let part = element.closest('details'); part; part = part.parentElement.closest('details')) part.open = true;
		document.body.classList.remove('previewing');
		element.scrollIntoView({ block: 'center' });
		element.focus({ preventScroll: true });
	}

	function errorFor(path) {
		return errors[path] ? make('p', { class: 'error', id: idOf(path) + '_error' }, errors[path]) : null;
	}

	/** Remove an error once its box is changed. */
	function clearError(path) {
		if (!errors[path]) return;
		delete errors[path];
		$(idOf(path) + '_error')?.remove();
		$(idOf(path))?.removeAttribute('aria-invalid');
	}

	function fitHeight(box) {
		box.style.height = 'auto';
		if (box.scrollHeight) box.style.height = box.scrollHeight + 2 + 'px';
	}

	/** One text, choice or address box. */
	function textBox(field, path, get, set) {
		const id = idOf(path);
		const hint = field.help ? make('p', { class: 'hint', id: id + '_hint' }, field.help) : null;
		const about = [hint && id + '_hint', errors[path] && id + '_error'].filter(Boolean).join(' ') || null;
		const common = { id, 'aria-describedby': about, 'aria-invalid': errors[path] ? 'true' : null };
		let box;
		if (field.type === 'choice') {
			box = make('select', common, ...Object.entries(field.options).map(([value, label]) => make('option', { value }, label)));
		} else if (field.type === 'long') {
			box = make('textarea', { ...common, rows: 2 });
			requestAnimationFrame(() => fitHeight(box));
		} else {
			box = make('input', { ...common, type: { url: 'url', email: 'email' }[field.type] || 'text' });
		}
		box.value = get();
		box.addEventListener('input', () => {
			set(box.value);
			clearError(path);
			if (field.type === 'long') fitHeight(box);
			box.dispatchEvent(new CustomEvent('retitle', { bubbles: true }));
			touch();
		});
		box.addEventListener('focus', () => pointAt(get()));
		shown.push({ path, element: box, get text() { return get(); } });
		return make('div', { class: 'field' }, make('label', { for: id }, field.label + (field.optional ? ' (optional)' : '')), box, hint, errorFor(path));
	}

	function photoBox(field, path, get) {
		const id = idOf(path);
		const holder = make('div', { class: 'field photo' });
		const draw = () => {
			const value = get();
			const photo = photoOf(value.file);
			const button = make('button', { type: 'button', id, 'aria-describedby': errors[path] ? id + '_error' : null, onclick: async () => {
				const [chosen] = await choosePhotos(false);
				if (!chosen || chosen.file === value.file) return;
				value.file = chosen.file;
				value.alt = '';
				if (field.focus) value.focus = '50% 50%';
				clearError(path);
				draw();
				touch();
				$(field.describe === false ? id : idOf(path + '/alt')).focus();
			} }, photo ? 'Change photo' : 'Choose photo');
			shown = shown.filter((item) => item.path !== path && item.path !== path + '/alt');
			shown.push({ path, element: button, get file() { return get().file; } });
			const picture = photo ? make('img', { src: photo.url, alt: '' }) : null;
			holder.replaceChildren(...[
				make('p', { class: 'label' }, field.label + (field.optional ? ' (optional)' : '')),
				picture && (field.focus ? focusPicker(field, path, value, picture) : make('div', { class: 'photo__frame' }, picture)),
				button,
				photo && field.optional && make('button', { type: 'button', onclick: () => {
					value.file = '';
					value.alt = '';
					draw();
					touch();
					$(id).focus();
				} }, 'Remove photo'),
				errorFor(path),
				field.describe !== false && textBox({ type: 'text', label: 'What the photo shows', help: 'For people who cannot see it.' }, path + '/alt', () => value.alt, (text) => { value.alt = text; }),
			].filter(Boolean));
		};
		draw();
		return holder;
	}

	/** Choose which part of a photo stays in view when the page crops it. */
	function focusPicker(field, path, value, picture) {
		const [x, y] = value.focus.split(' ').map((part) => parseInt(part, 10) || 0);
		const mark = make('span', { class: 'photo__mark' });
		const across = make('input', { type: 'range', min: 0, max: 100, value: x, id: idOf(path) + '_x' });
		const down = make('input', { type: 'range', min: 0, max: 100, value: y, id: idOf(path) + '_y' });
		const place = () => { mark.style.left = across.value + '%'; mark.style.top = down.value + '%'; };
		const save = () => { value.focus = `${across.value}% ${down.value}%`; place(); touch(); };
		across.addEventListener('input', save);
		down.addEventListener('input', save);
		const frame = make('div', { class: 'photo__frame photo__frame--pick', onclick: (event) => {
			const box = picture.getBoundingClientRect();
			across.value = Math.round((event.clientX - box.left) / box.width * 100);
			down.value = Math.round((event.clientY - box.top) / box.height * 100);
			save();
		} }, picture, mark);
		place();
		return make('div', {},
			frame,
			make('details', { class: 'photo__focus' },
				make('summary', {}, 'Which part stays in view'),
				make('p', { class: 'hint' }, 'Press the most important spot on the photo, such as a face, or use the sliders.'),
				make('label', { for: across.id }, 'Left to right'), across,
				make('label', { for: down.id }, 'Top to bottom'), down));
	}

	/** Text that stands for an item while it is closed. */
	function itemTitle(field, item, number) {
		if (field.item) return (typeof item === 'string' ? item : item.alt) || `New ${field.one}`;
		const first = field.fields.find((part) => part.type === 'text' || part.type === 'long');
		return item[first.at] || `New ${field.one}`;
	}

	function emptyValue(field) {
		if (field.type === 'photo') return { file: '', alt: '', ...(field.focus ? { focus: '50% 50%' } : {}) };
		if (field.type === 'list') return Array.from({ length: field.min }, () => emptyItem(field));
		return field.type === 'choice' ? Object.keys(field.options)[0] : '';
	}
	const emptyItem = (field) => field.item ? emptyValue({ type: field.item }) : Object.fromEntries(field.fields.map((part) => [part.at, emptyValue(part)]));

	function listBox(field, path, get) {
		const box = make('fieldset', { class: 'field list', id: idOf(path), tabindex: '-1' });
		const isPhotos = field.item === 'photo';
		const isPlain = field.item && !isPhotos;

		const draw = (focus) => {
			const items = get();
			shown = shown.filter((item) => !item.path.startsWith(path + '/'));
			const fixed = field.min === field.max;

			const move = (n, by) => {
				items.splice(n + by, 0, ...items.splice(n, 1));
				redraw(`${n + by}/${by < 0 ? 'up' : 'down'}`);
			};
			const remove = (n) => {
				items.splice(n, 1);
				redraw('add');
			};
			const tools = (n) => {
				const name = itemTitle(field, items[n]);
				const tool = (key, label, disabled, action) => make('button', { type: 'button', class: 'tool', 'data-tool': `${n}/${key}`, disabled, title: label, 'aria-label': `${label}: ${name}`, onclick: action }, { up: '↑', down: '↓', remove: '✕' }[key]);
				return make('div', { class: 'item__tools' },
					items.length > 1 ? tool('up', 'Move up', n === 0, () => move(n, -1)) : null,
					items.length > 1 ? tool('down', 'Move down', n === items.length - 1, () => move(n, 1)) : null,
					fixed ? null : tool('remove', 'Remove', items.length <= field.min, () => remove(n)));
			};

			const rows = items.map((item, n) => {
				const at = `${path}/${n}`;
				if (isPlain) {
					const row = textBox({ type: field.item, label: `${field.one[0].toUpperCase()}${field.one.slice(1)} ${n + 1}` }, at, () => items[n], (text) => { items[n] = text; });
					return make('li', { class: 'item item--plain' }, row, tools(n));
				}
				const title = make('span', {}, itemTitle(field, item));
				const pictureOf = () => {
					const value = isPhotos ? item : field.fields.map((part) => part.type === 'photo' && item[part.at]).find(Boolean);
					const photo = value && photoOf(value.file);
					return photo ? make('img', { src: photo.thumb, alt: '', loading: 'lazy' }) : null;
				};
				const open = Object.keys(errors).some((key) => key.startsWith(at + '/')) || focus === `${n}/open`;
				const summary = make('summary', {}, ...[pictureOf(), title].filter(Boolean));
				const inside = make('div', { class: 'item__fields' });
				const details = make('details', { open }, summary, inside);
				const parts = isPhotos ? [photoBox({ type: 'photo', label: 'Photo' }, at, () => items[n])]
					: field.fields.map((part) => fieldBox(part, `${at}/${part.at}`, () => items[n][part.at], (value) => { items[n][part.at] = value; }));
				inside.append(...parts);
				details.addEventListener('toggle', () => { if (details.open) details.querySelectorAll('textarea').forEach(fitHeight); });
				inside.addEventListener('retitle', (event) => { event.stopPropagation(); title.textContent = itemTitle(field, items[n]); });
				return make('li', { class: 'item' }, details, tools(n));
			});

			const add = fixed ? null : make('button', { type: 'button', class: 'add', 'data-tool': 'add', disabled: items.length >= field.max, onclick: async () => {
				if (isPhotos) {
					const chosen = (await choosePhotos(true)).slice(0, field.max - items.length);
					if (!chosen.length) return;
					items.push(...chosen.map((photo) => ({ file: photo.file, alt: '' })));
					return redraw(`${items.length - chosen.length}/open`);
				}
				items.push(emptyItem(field));
				redraw(`${items.length - 1}/open`);
			} }, isPhotos ? 'Add photos' : `Add ${/^[aeiou]/.test(field.one) ? 'an' : 'a'} ${field.one}`);

			box.replaceChildren(...[
				make('legend', {}, field.label + (field.optional ? ' (optional)' : '')),
				field.help ? make('p', { class: 'hint' }, field.help) : null,
				errorFor(path),
				make('ol', {}, ...rows),
				add,
			].filter(Boolean));

			if (!focus) return;
			let target = box.querySelector(`[data-tool="${focus}"]`);
			if (focus.endsWith('/open')) target = box.querySelector(`:scope > ol > li:nth-child(${parseInt(focus, 10) + 1})`)?.querySelector('input:not([type=range]), textarea, .photo > button');
			if (target?.disabled) target = target.parentElement.querySelector('button:not(:disabled)');
			(target || box).focus();
		};
		const redraw = (focus) => {
			// Positions have changed, so messages about them no longer point at the right boxes.
			Object.keys(errors).filter((key) => key === path || key.startsWith(path + '/')).forEach((key) => delete errors[key]);
			draw(focus);
			touch();
		};
		draw();
		return box;
	}

	function fieldBox(field, path, get, set) {
		if (field.type === 'list') return listBox(field, path, get);
		if (field.type === 'photo') return photoBox(field, path, get);
		return textBox(field, path, get, set);
	}

	function drawForm() {
		shown = [];
		$('fields').replaceChildren(...start.fields.map((field) => fieldBox(field, field.at, () => values[field.at], (value) => { values[field.at] = value; })));
	}

	/* ---------- Publishing ---------- */

	function showProblem(text) {
		$('problem').textContent = text;
		$('problem').hidden = !text;
		if (text) $('problem').scrollIntoView({ block: 'center' });
	}

	let busy = false;
	async function publish() {
		if (busy || !changed()) return;
		busy = true;
		const sent = JSON.stringify(values);
		$('publish').disabled = true;
		$('publish').textContent = 'Publishing…';
		showProblem('');
		const result = await sendConfirmed('/editor/save', { section: start.section, version, values });
		busy = false;
		$('publish').textContent = 'Publish';
		if (result?.ok) {
			errors = {};
			version = result.version;
			published = JSON.stringify(result.values);
			if (JSON.stringify(values) === sent) {
				const y = scrollY;
				values = result.values;
				drawForm();
				scrollTo(0, y);
			} else {
				published = sent; // Something was typed while publishing: keep it, still unpublished.
			}
			touch();
			$('status').textContent = changed() ? 'Not published yet' : 'Published. Visitors can see it now.';
			return;
		}
		touch();
		if (!result) return;
		if (!result.errors) return showProblem(result.message || 'That did not work. Please try again.');
		errors = result.errors;
		drawForm();
		const count = Object.keys(errors).length;
		showProblem(`Not published yet. ${count === 1 ? 'One box needs' : `${count} boxes need`} fixing.`);
		const first = $(idOf(Object.keys(errors)[0]));
		if (first) reveal(first);
	}
	$('publish').addEventListener('click', publish);
	$('fields').addEventListener('submit', (event) => event.preventDefault());
	addEventListener('keydown', (event) => {
		if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 's') { event.preventDefault(); publish(); }
	});
	$('discard').addEventListener('click', async () => {
		if (!await ask({ title: 'Discard your changes?', text: 'This screen goes back to what visitors see now.', yes: 'Discard changes' })) return;
		values = JSON.parse(published);
		errors = {};
		showProblem('');
		drawForm();
		touch();
	});
	addEventListener('beforeunload', (event) => { if (changed()) event.preventDefault(); });

	/* ---------- Photo library ---------- */

	let picked = [], pickMany = false, finishPicking = null;

	function choosePhotos(many) {
		pickMany = many;
		picked = [];
		$('library-title').textContent = many ? 'Choose photos' : 'Choose a photo';
		libraryProblem('');
		drawLibrary();
		$('library').returnValue = '';
		$('library').showModal();
		return new Promise((done) => { finishPicking = done; });
	}
	$('library').addEventListener('close', () => finishPicking($('library').returnValue === 'chosen' ? picked : []));
	$('library-add').addEventListener('click', () => $('library').close('chosen'));

	function libraryProblem(text) {
		$('library-problem').textContent = text;
		$('library-problem').hidden = !text;
	}

	function drawLibrary() {
		$('library-foot').hidden = !picked.length || !pickMany;
		$('library-add').textContent = `Add ${picked.length} ${picked.length === 1 ? 'photo' : 'photos'}`;
		$('library-photos').replaceChildren(...photos.map((photo, n) => {
			const name = photo.file.replace(/^uploads\/|(-[0-9a-f]{8})?\.webp$/g, '').replace(/-/g, ' ');
			const on = picked.includes(photo);
			return make('li', {},
				make('button', { type: 'button', class: 'library__photo', 'aria-pressed': pickMany ? String(on) : null, onclick: () => {
					if (!pickMany) { picked = [photo]; return $('library').close('chosen'); }
					picked = on ? picked.filter((other) => other !== photo) : [...picked, photo];
					drawLibrary();
					$('library-photos').children[n].firstChild.focus();
				} }, make('img', { src: photo.thumb, alt: name, loading: 'lazy' })),
				photo.own ? make('button', { type: 'button', class: 'library__delete', 'aria-label': `Delete ${name}`, onclick: () => deletePhoto(photo) }, 'Delete') : null);
		}));
	}

	async function deletePhoto(photo) {
		if (JSON.stringify(values).includes(JSON.stringify(photo.file))) return libraryProblem('This photo is used on the screen you are editing. Replace it there and publish first.');
		if (!await ask({ title: 'Delete this photo?', text: 'It is removed from the website’s server for good. Earlier versions that use it cannot be brought back.', yes: 'Delete photo' })) return;
		const result = await send('/editor/delete-photo', { file: photo.file });
		if (!result.ok) return libraryProblem(result.message);
		photos = photos.filter((other) => other !== photo);
		picked = picked.filter((other) => other !== photo);
		libraryProblem('');
		drawLibrary();
	}

	/** Make a photo smaller before sending it, so uploads are quick on mobile data. */
	async function shrink(file) {
		const picture = await createImageBitmap(file, { imageOrientation: 'from-image' });
		const scale = Math.min(1, 2200 / Math.max(picture.width, picture.height));
		const canvas = make('canvas', { width: Math.round(picture.width * scale), height: Math.round(picture.height * scale) });
		const pen = canvas.getContext('2d');
		pen.fillStyle = '#fff';
		pen.fillRect(0, 0, canvas.width, canvas.height);
		pen.drawImage(picture, 0, 0, canvas.width, canvas.height);
		return new Promise((done) => canvas.toBlob(done, 'image/jpeg', 0.92));
	}

	$('upload').addEventListener('change', async () => {
		const files = [...$('upload').files];
		$('upload').value = '';
		const label = document.querySelector('label[for=upload]');
		const problems = [];
		libraryProblem('');
		for (const [n, file] of files.entries()) {
			label.textContent = files.length > 1 ? `Uploading ${n + 1} of ${files.length}…` : 'Uploading…';
			$('library-status').textContent = label.textContent;
			let small;
			try {
				small = await shrink(file);
			} catch {
				problems.push(`${file.name}: this kind of file cannot be used. Save it as a JPG first.`);
				continue;
			}
			const result = await send('/editor/upload?name=' + encodeURIComponent(file.name), small);
			if (result.ok) {
				photos = [result.photo, ...photos];
				if (pickMany) picked.push(result.photo);
			} else {
				problems.push(`${file.name}: ${result.message}`);
			}
		}
		label.textContent = 'Upload from this device';
		$('library-status').textContent = problems.length ? '' : 'Uploaded.';
		libraryProblem(problems.join(' '));
		drawLibrary();
	});

	/* ---------- Preview ---------- */

	const stage = $('stage');
	let frame = null, timer = 0, round = 0, width = 1280, pointed = '';
	if (matchMedia('(max-width: 860px)').matches) setTimeout(() => document.querySelector('[data-width="390"]').click());

	function schedulePreview(delay = 500) {
		clearTimeout(timer);
		timer = setTimeout(drawPreview, delay);
	}

	async function drawPreview() {
		const mine = ++round;
		let html;
		try {
			const response = await fetch('/editor/preview', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ section: start.section, values }) });
			if (!response.ok) throw 0;
			html = await response.text();
		} catch {
			return stage.classList.add('is-old');
		}
		if (mine !== round) return;
		// The new page loads behind the old one and then takes its place, at the same height.
		const next = make('iframe', { title: 'Preview of the page', sandbox: 'allow-same-origin allow-scripts', class: 'is-loading' });
		next.srcdoc = html;
		next.addEventListener('load', () => {
			if (mine !== round) return next.remove();
			const page = next.contentWindow, y = frame?.contentWindow?.scrollY || 0;
			page.document.documentElement.style.scrollBehavior = 'auto';
			page.scrollTo(0, y);
			page.document.addEventListener('click', pressInPreview, true);
			frame?.remove();
			frame = next;
			next.classList.remove('is-loading');
			stage.classList.remove('is-old');
			if (pointed) pointAt(pointed);
		}, { once: true });
		stage.append(next);
		sizePreview();
	}

	/** Show the page at its real width, scaled down to fit. */
	function sizePreview() {
		const scale = Math.min(1, stage.clientWidth / width);
		stage.style.setProperty('--width', width + 'px');
		stage.style.setProperty('--scale', scale);
		stage.style.setProperty('--height', stage.clientHeight / scale + 'px');
	}
	new ResizeObserver(sizePreview).observe(stage);
	document.querySelectorAll('[data-width]').forEach((button) => button.addEventListener('click', () => {
		width = Number(button.dataset.width);
		document.querySelectorAll('[data-width]').forEach((other) => other.setAttribute('aria-pressed', other === button));
		sizePreview();
	}));
	$('show-preview').addEventListener('click', () => { document.body.classList.add('previewing'); sizePreview(); });
	$('hide-preview').addEventListener('click', () => document.body.classList.remove('previewing'));

	const tidy = (text) => text.replace(/\s+/g, ' ').trim();

	/** Pressing words or a photo in the preview opens their box. */
	function pressInPreview(event) {
		const link = event.target.closest('a');
		if (link && !link.dataset.open) event.preventDefault();
		let match = null;
		// Photos often lie under a layer of text or shade, so look through everything at that spot.
		for (const element of [event.target, ...event.target.ownerDocument.elementsFromPoint(event.clientX, event.clientY)]) {
			const text = element.children.length <= 2 && tidy(element.textContent);
			const file = element.tagName === 'IMG' && element.getAttribute('src').replace(/^\/assets\/img\/|\?.*$/g, '');
			match = shown.find((item) => (text && item.text && tidy(item.text) === text) || (file && item.file === file));
			if (match) break;
		}
		if (!match) return;
		if (event.target.closest('a')) event.stopPropagation();
		reveal(match.element);
	}

	/** Scroll the preview to the words being edited. */
	function pointAt(text) {
		pointed = text;
		const page = frame?.contentDocument;
		text = tidy(text || '');
		if (!page?.body || text.length < 2) return;
		const walker = page.createTreeWalker(page.querySelector('main') || page.body, NodeFilter.SHOW_TEXT);
		while (walker.nextNode()) {
			const element = walker.currentNode.parentElement;
			if (tidy(walker.currentNode.data) !== text || element.closest('script') || !element.getClientRects().length) continue;
			const box = element.getBoundingClientRect(), high = frame.contentWindow.innerHeight;
			if (box.top < 90 || box.bottom > high) frame.contentWindow.scrollBy(0, box.top - high / 3);
			return;
		}
	}

	drawForm();
	drawPreview();
})();
