(function() {

	var finder = document.getElementById('squadFinder');

	if (!finder)
		return;

	var data = JSON.parse(document.getElementById('squadData').textContent),
		select = document.getElementById('countySelect'),
		result = document.getElementById('finderResult'),
		counties = finder.querySelectorAll('.county');

	function element(tag, className, text) {
		var node = document.createElement(tag);
		node.className = className;
		node.textContent = text;
		return node;
	}

	function show(county) {
		var squad = data.squads[data.counties[county]];

		result.textContent = '';

		counties.forEach(function(path) {
			var selected = path.getAttribute('data-county') === county;
			path.classList.toggle('selected', selected);

			// Later shapes are drawn on top, so move this one last to keep its outline visible.
			if (selected)
				path.parentNode.appendChild(path);
		});

		if (!squad)
			return;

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

	finder.querySelector('svg').addEventListener('click', function(event) {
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
