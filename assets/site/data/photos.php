<?php

require_once __DIR__ . '/tracker.php';

const PHOTO_SECONDS = 6;

// Recent troop photos as [['url' => ..., 'ratio' => ..., 'turn' => ...], ...], or [] if
// the tracker can't be reached.
//
// The tracker's older photos are small copies squeezed into a square, and some lie on
// their side. For those, 'ratio' is the real width divided by height, and 'turn' is how
// many degrees to turn the copy. Newer photos need no fixing and have a null 'ratio'.
function recentTroopPhotos(): array
{
	$json = keepTrackerCopy('photos.json', function (): string {
		$photos = loadTroopPhotos();

		return $photos ? json_encode($photos) : '';
	});

	return json_decode($json, true) ?: [];
}

function loadTroopPhotos(): array
{
	$started = microtime(true);
	$answer = json_decode(fetchFromTracker(TRACKER_URL . '/api?photos=1&amount=10'), true);
	$photos = [];

	// The tracker wraps its list in a second list.
	foreach ($answer[0] ?? [] as $photo) {
		$url = trackerPhotoUrl($photo['imageUrl'] ?? '');

		if ($url === '') {
			continue;
		}

		if (strpos($url, '/resize/') === false) {
			$photos[] = ['url' => $url, 'ratio' => null, 'turn' => 0];
			continue;
		}

		// Don't keep a visitor waiting if the tracker is slow.
		if (microtime(true) - $started > PHOTO_SECONDS) {
			continue;
		}

		// For these photos the "thumbnail" is the original. Its first part holds its size.
		$start = fetchFromTracker(trackerPhotoUrl($photo['thumbnailUrl'] ?? ''), 2, 131072);
		$size = @getimagesizefromstring($start);

		if ($size && $size[1] > 0) {
			$photos[] = ['url' => $url, 'ratio' => round($size[0] / $size[1], 4), 'turn' => photoTurn($start)];
		}
	}

	return $photos;
}

// A full, encoded address. Newer photos come without the tracker's domain, and some
// file names have spaces.
function trackerPhotoUrl(string $url): string
{
	if (strpos($url, '/') === 0) {
		$url = TRACKER_URL . $url;
	}

	return strpos($url, TRACKER_URL . '/') === 0 ? str_replace(' ', '%20', $url) : '';
}

// Degrees to turn a photo so it stands upright, from the orientation a camera saves in
// the file's EXIF block. Read by hand because PHP's exif extension is often missing.
function photoTurn(string $jpeg): int
{
	$exif = strpos($jpeg, "Exif\0\0");

	if ($exif === false) {
		return 0;
	}

	$tiff = substr($jpeg, $exif + 6, 65536);
	$littleEndian = substr($tiff, 0, 2) === 'II';
	$short = $littleEndian ? 'v' : 'n';
	$long = $littleEndian ? 'V' : 'N';

	if (strlen($tiff) < 8) {
		return 0;
	}

	$list = unpack($long, substr($tiff, 4, 4))[1];

	if (strlen($tiff) < $list + 2) {
		return 0;
	}

	$count = unpack($short, substr($tiff, $list, 2))[1];

	for ($i = 0; $i < $count; $i++) {
		$entry = substr($tiff, $list + 2 + $i * 12, 12);

		if (strlen($entry) < 12) {
			break;
		}

		if (unpack($short, $entry)[1] === 0x0112) {
			return [3 => 180, 6 => 90, 8 => -90][unpack($short, substr($entry, 8, 2))[1]] ?? 0;
		}
	}

	return 0;
}
