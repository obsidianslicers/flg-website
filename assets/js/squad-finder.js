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

	// Browsers can restore the previous choice when someone comes back to the page.
	if (select.value)
		show(select.value);

})();
