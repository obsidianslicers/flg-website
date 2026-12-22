<?php

const TRACKER_URL = 'https://tracker.fl501st.com';
const TRACKER_CACHE_SECONDS = 600;

// Up to $maxBytes of a page or file on the Troop Tracker, or '' if it can't be reached.
function fetchFromTracker(string $url, int $timeout = 5, int $maxBytes = 5000000): string
{
	$context = stream_context_create(['http' => ['timeout' => $timeout]]);

	return (string) @file_get_contents($url, false, $context, 0, $maxBytes);
}

// Keeps what $build returns for ten minutes. When $build returns '', which means the
// tracker is down, the previous copy is used however old it is.
function keepTrackerCopy(string $name, callable $build): string
{
	$file = sys_get_temp_dir() . '/flg-' . $name;
	$copy = is_readable($file) ? (string) file_get_contents($file) : '';

	if ($copy !== '' && time() - filemtime($file) < TRACKER_CACHE_SECONDS) {
		return $copy;
	}

	$fresh = $build();

	if ($fresh === '') {
		return $copy;
	}

	@file_put_contents($file, $fresh, LOCK_EX);

	return $fresh;
}
