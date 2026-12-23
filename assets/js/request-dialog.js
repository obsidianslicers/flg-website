// Explains that appearance requests go through the Legion's main website before sending visitors there.
(function () {
	var link = document.getElementById('requestAppearance'),
		dialog = document.getElementById('requestDialog');

	// Browsers without <dialog> follow the link as usual.
	if (!link || !dialog || !dialog.showModal)
		return;

	link.addEventListener('click', function (event) {
		event.preventDefault();
		dialog.showModal();
	});

	document.getElementById('requestCancel').addEventListener('click', function () {
		dialog.close();
	});

	document.getElementById('requestContinue').addEventListener('click', function () {
		dialog.close();
	});

	// A click on the dimmed page around the box lands on the dialog itself.
	dialog.addEventListener('click', function (event) {
		var box = dialog.getBoundingClientRect();

		if (event.target === dialog && (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom))
			dialog.close();
	});
})();
