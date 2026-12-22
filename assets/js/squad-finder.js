(function() {

	var finder = document.getElementById('squadFinder');

	if (!finder)
		return;

	var data = JSON.parse(document.getElementById('squadData').textContent),
		select = document.getElementById('countySelect'),
		result = document.getElementById('finderResult'),
		svg = finder.querySelector('svg'),
		counties = finder.querySelectorAll('.county'),
		emblems = finder.querySelectorAll('.emblem');

	function element(tag, className, text) {
		var node = document.createElement(tag);
		node.className = className;
		node.textContent = text;
		return node;
	}

	function show(county) {
		var squadId = data.counties[county],
			squad = data.squads[squadId];

		result.textContent = '';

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
		result.appendChild(element('p', 'finder-county', county + ' County is home to'));
		result.appendChild(element('h3', 'finder-squad', squad.name));

		Object.keys(squad.links).forEach(function(label) {
			var link = element('a', 'link-button', label);
			link.href = squad.links[label];
			link.target = '_blank';
			link.rel = 'noopener';
			result.appendChild(link);
		});
	}

	select.addEventListener('change', function() {
		show(select.value);
	});

	svg.addEventListener('click', function(event) {
		var path = event.target.closest('.county');

		if (!path)
			return;

		select.value = path.getAttribute('data-county');
		show(select.value);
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
