<?php
require_once __DIR__ . '/data/photos.php';

$photos = recentTroopPhotos();
?>
<div class="slideshow-frame">
	<div class="slideshow-label">Recent Troop Photos</div>
	<?php if ($photos): ?>
	<div class="slideshow" data-photos="<?= htmlspecialchars(json_encode($photos)) ?>">
		<img class="slideshow-backdrop" src="<?= htmlspecialchars($photos[0]['url']) ?>" alt="">
		<img class="slideshow-photo" alt="Florida Garrison members at a troop">
		<button type="button" class="slideshow-previous" aria-label="Previous photo">&lsaquo;</button>
		<button type="button" class="slideshow-next" aria-label="Next photo">&rsaquo;</button>
	</div>
	<script src="assets/js/slideshow.js" defer></script>
	<?php else: // The tracker couldn't be reached from the server, so let the visitor's browser try. ?>
	<iframe src="https://tracker.fl501st.com/api?photos=1&amp;amount=10&amp;slideshow=1" title="Recent troop photos" loading="lazy"></iframe>
	<?php endif; ?>
</div>
