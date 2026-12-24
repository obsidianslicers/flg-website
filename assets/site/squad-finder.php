<?php
$squads = require __DIR__ . '/data/squads.php';
$countyPaths = require __DIR__ . '/data/counties.php';

$squadByCounty = [];
foreach ($squads as $squadId => $squad) {
	foreach ($squad['counties'] as $county) {
		$squadByCounty[$county] = $squadId;
	}
}
?>
<section class="squad-finder" id="squadFinder">
	<header>
		<?php if ($pageId === 'groups'): // On the Squads page this is the main heading. ?>
		<h1>Find Your Squad</h1>
		<?php else: ?>
		<h2>Find Your Squad</h2>
		<?php endif; ?>
	</header>
	<div class="finder-grid">
		<div class="finder-panel">
			<label for="countySelect">Which county do you live in?</label>
			<select id="countySelect">
				<option value="">Choose a county</option>
				<?php foreach (array_keys($countyPaths) as $county): ?>
				<option value="<?= htmlspecialchars($county) ?>"><?= htmlspecialchars($county) ?></option>
				<?php endforeach; ?>
			</select>
			<p class="finder-hint">
				<span class="hint-mouse">You can also pick your county on the map.</span>
				<span class="hint-touch">Or tap your part of the state, then your county.</span>
			</p>
			<div class="finder-result" id="finderResult" aria-live="polite"></div>
			<noscript><p><a href="index.php?page=groups">See every squad and its counties</a></p></noscript>
		</div>
		<div class="finder-map">
			<div class="map-frame" tabindex="-1">
				<svg viewBox="0 0 600 560" role="img" aria-label="Map of Florida's counties, colored by squad">
					<?php foreach ($countyPaths as $county => $path): ?>
					<path class="county squad-<?= $squadByCounty[$county] ?>" data-county="<?= htmlspecialchars($county) ?>" d="<?= $path ?>"><title><?= htmlspecialchars($county . ' County: ' . $squads[$squadByCounty[$county]]['name']) ?></title></path>
					<?php endforeach; ?>
					<?php foreach ($squads as $squadId => $squad): [$left, $top, $width, $height] = $squad['emblem']; ?>
					<image class="emblem" data-squad="<?= $squadId ?>" href="assets/images/squads/<?= $squadId ?>.webp" x="<?= $left ?>" y="<?= $top ?>" width="<?= $width ?>" height="<?= $height ?>" />
					<?php endforeach; ?>
				</svg>
				<button type="button" class="map-reset" id="mapReset" hidden>Show whole map</button>
			</div>
			<ul class="finder-legend">
				<?php foreach ($squads as $squadId => $squad): ?>
				<li><span class="swatch squad-<?= $squadId ?>"></span><?= htmlspecialchars($squad['name']) ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	<script type="application/json" id="squadData"><?= json_encode(['squads' => $squads, 'counties' => $squadByCounty], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
</section>
