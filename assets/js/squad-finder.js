(function() {

	var finder = document.getElementById('squadFinder');

	if (!finder)
		return;

	var data = JSON.parse(document.getElementById('squadData').textContent),
		select = document.getElementById('countySelect'),
		result = document.getElementById('finderResult'),
		svg = finder.querySelector('svg'),
		counties = finder.querySelectorAll('.county'),
		emblems = finder.querySelectorAll('.emblem'),
		reset = document.getElementById('mapReset'),
		touch = window.matchMedia('(hover: none), (max-width: 736px)'),
		still = window.matchMedia('(prefers-reduced-motion: reduce)'),
		wholeMap = [0, 0, 600, 560],
		view = wholeMap,
		zoomed = '',
		animation;

	function element(tag, className, text) {
		var node = document.createElement(tag);
		node.className = className;
		node.textContent = text;
		return node;
	}

	// The part of the map that holds a squad's counties, in the whole map's proportions
	// so the page doesn't jump.
	function squadView(squadId) {
		var left = Infinity, top = Infinity, right = -Infinity, bottom = -Infinity;

		counties.forEach(function(path) {
			if (data.counties[path.getAttribute('data-county')] !== squadId)
				return;

			var box = path.getBBox();
			left = Math.min(left, box.x);
			top = Math.min(top, box.y);
			right = Math.max(right, box.x + box.width);
			bottom = Math.max(bottom, box.y + box.height);
		});

		var scale = Math.max((right - left) / wholeMap[2], (bottom - top) / wholeMap[3]) * 1.08,
			width = wholeMap[2] * scale,
			height = wholeMap[3] * scale;

		return [(left + right - width) / 2, (top + bottom - height) / 2, width, height];
	}

	function moveTo(target) {
		var from = view,
			started = performance.now();

		cancelAnimationFrame(animation);

		function step(now) {
			var progress = still.matches ? 1 : Math.min(Math.max(now - started, 0) / 350, 1),
				eased = 1 - Math.pow(1 - progress, 3);

			view = target.map(function(end, i) {
				return from[i] + (end - from[i]) * eased;
			});
			svg.setAttribute('viewBox', view.join(' '));

			if (progress < 1)
				animation = requestAnimationFrame(step);
		}

		animation = requestAnimationFrame(step);
	}

	// Counties are too small to press on a phone, so the map zooms to one squad at a time.
	function zoom(squadId) {
		if (squadId === zoomed)
			return;

		zoomed = squadId;
		svg.classList.toggle('zoomed', squadId !== '');
		reset.hidden = squadId === '';
		counties.forEach(function(path) {
			path.classList.toggle('other-squad', data.counties[path.getAttribute('data-county')] !== squadId);
		});
		moveTo(squadId ? squadView(squadId) : wholeMap);
	}

	// Shows a county's squad, or just a squad when only its area has been picked.
	function show(county, pickedSquad) {
		var squadId = county ? data.counties[county] : pickedSquad,
			squad = data.squads[squadId];

		result.textContent = '';

		if (touch.matches)
			zoom(squadId || '');

		counties.forEach(function(path) {
			var selected = path.getAttribute('data-county') === county;
			path.classList.toggle('selected', selected);

			// Later shapes are drawn on top, so move this one after the other counties
			// to keep its outline visible. The emblems stay above it.
			if (selected)
				svg.insertBefore(path, emblems[0]);
		});

		svg.classList.toggle('has-selection', !!squad);
		emblems.forEach(function(emblem) {
			emblem.classList.toggle('active', emblem.getAttribute('data-squad') === squadId);
		});

		if (!squad)
			return;

		var image = element('img', 'finder-emblem', '');
		image.src = 'assets/images/squads/' + squadId + '.webp';
		image.alt = '';
		result.appendChild(image);
		result.appendChild(element('p', 'finder-county', county ? county + ' County is home to' : 'Tap your county to make sure'));
		result.appendChild(element('h3', 'finder-squad', squad.name));

		Object.keys(squad.links).forEach(function(label) {
			var link = element('a', 'link-button', label);
			link.href = squad.links[label];
			link.target = '_blank';
			link.rel = 'noopener';
			result.appendChild(link);
		});

		// On a phone the result is under the map, which can be below the screen.
		if (touch.matches)
			result.scrollIntoView({ block: 'nearest', behavior: still.matches ? 'auto' : 'smooth' });
	}

	select.addEventListener('change', function() {
		show(select.value);
	});

	svg.addEventListener('click', function(event) {
		var path = event.target.closest('.county'),
			emblem = event.target.closest('.emblem'),
			county = path ? path.getAttribute('data-county') : '';

		if (!path && !emblem)
			return;

		if (touch.matches && !zoomed) {
			select.value = '';
			show('', emblem ? emblem.getAttribute('data-squad') : data.counties[county]);
			return;
		}

		select.value = county;
		show(county);
	});

	reset.addEventListener('click', function() {
		select.value = '';
		show('');

		// This button is now hidden, so keep the keyboard's place at the map. Focusing
		// the county list instead would open it on iPhones.
		reset.parentNode.focus({ preventScroll: true });
	});

	// Turning a tablet or resizing the window can leave the touch layout.
	touch.addEventListener('change', function() {
		if (!touch.matches)
			zoom('');
	});

	// Hide an emblem while the mouse is over it, so the counties under it can be seen.
	// Emblems ignore the mouse themselves, so compare positions instead of using :hover.
	svg.addEventListener('pointermove', function(event) {
		if (event.pointerType === 'touch')
			return;

		emblems.forEach(function(emblem) {
			var box = emblem.getBoundingClientRect();

			emblem.classList.toggle('hidden',
				event.clientX >= box.left && event.clientX <= box.right &&
				event.clientY >= box.top && event.clientY <= box.bottom);
		});
	});

	svg.addEventListener('pointerleave', function() {
		emblems.forEach(function(emblem) {
			emblem.classList.remove('hidden');
		});
	});

	// Browsers can restore the previous choice when someone comes back to the page.
	if (select.value)
		show(select.value);

})();
