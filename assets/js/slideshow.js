(function() {

	var show = document.querySelector('.slideshow'),
		photos = JSON.parse(show.getAttribute('data-photos')),
		photo = show.querySelector('.slideshow-photo'),
		backdrop = show.querySelector('.slideshow-backdrop'),
		still = window.matchMedia('(prefers-reduced-motion: reduce)').matches,
		current = 0,
		request = 0,
		timer;

	// Older photos are square copies, so give them back their real shape and turn them upright.
	function display(item) {
		photo.classList.toggle('reshaped', item.ratio !== null);
		photo.classList.toggle('sideways', item.turn === 90 || item.turn === -90);
		photo.style.setProperty('--ratio', item.ratio || 1);
		photo.style.setProperty('--turn', item.turn + 'deg');
		photo.src = backdrop.src = item.url;
	}

	// Loads the next photo before showing it, and skips any that fail.
	function move(step, attempts) {
		var id = ++request,
			index = (current + step + photos.length) % photos.length,
			image = new Image();

		clearTimeout(timer);

		image.onload = function() {
			if (id !== request)
				return;

			current = index;
			display(photos[index]);
			schedule();
		};

		image.onerror = function() {
			if (id !== request)
				return;

			current = index;

			if (attempts > 1)
				move(step || 1, attempts - 1);
		};

		image.src = photos[index].url;
	}

	function schedule() {
		clearTimeout(timer);

		if (!still && photos.length > 1)
			timer = setTimeout(function() {
				// Wait while someone is looking closely or using the buttons.
				if (show.matches(':hover') || show.querySelector('button:focus-visible'))
					schedule();
				else
					move(1, photos.length);
			}, 4000);
	}

	show.querySelector('.slideshow-previous').addEventListener('click', function() {
		move(-1, photos.length);
	});

	show.querySelector('.slideshow-next').addEventListener('click', function() {
		move(1, photos.length);
	});

	move(0, photos.length);

})();
