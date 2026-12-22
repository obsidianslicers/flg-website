(function() {

	var search = document.getElementById('rosterSearch'),
		empty = document.getElementById('rosterEmpty'),
		groups = document.querySelectorAll('.roster-group');

	function filter() {
		var query = search.value.trim().toLowerCase(),
			total = 0;

		groups.forEach(function(group) {
			var shown = 0;

			group.querySelectorAll('li').forEach(function(member) {
				var matches = member.textContent.toLowerCase().indexOf(query) !== -1;
				member.hidden = !matches;
				shown += matches ? 1 : 0;
			});

			group.hidden = shown === 0;
			total += shown;
		});

		empty.hidden = total > 0;
	}

	search.addEventListener('input', filter);

	// Browsers can restore the previous search when someone comes back to the page.
	filter();

})();
