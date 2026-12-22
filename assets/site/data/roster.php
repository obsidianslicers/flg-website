<?php

const ROSTER_URL = 'https://tracker.fl501st.com/api?roster=1&org=8';
const ROSTER_CACHE_SECONDS = 600;

// The roster page as the Troop Tracker sends it, or '' if it can't be reached.
// A copy is kept for ten minutes, and an older copy is used while the tracker is down.
function fetchRosterHtml(): string
{
	$cacheFile = sys_get_temp_dir() . '/flg-roster.html';
	$cached = is_readable($cacheFile) ? (string) file_get_contents($cacheFile) : '';

	if ($cached !== '' && time() - filemtime($cacheFile) < ROSTER_CACHE_SECONDS) {
		return $cached;
	}

	$context = stream_context_create(['http' => ['timeout' => 5]]);
	$html = (string) @file_get_contents(ROSTER_URL, false, $context);

	if (strpos($html, 'class="member"') === false) {
		return $cached;
	}

	@file_put_contents($cacheFile, $html, LOCK_EX);

	return $html;
}

// Splits the tracker's page into [['title' => ..., 'members' => [['name', 'id', 'image'], ...]], ...].
function parseRoster(string $html): array
{
	$sections = [];

	foreach (array_slice(explode('<h2>', $html), 1) as $part) {
		[$title, $body] = array_pad(explode('</h2>', $part, 2), 2, '');
		preg_match_all('~<div class="member"><img src="(https://[^"]+)"[^>]*>([^<]+)</div>~', $body, $matches, PREG_SET_ORDER);

		$members = [];
		foreach ($matches as [, $image, $label]) {
			$label = html_entity_decode(trim($label), ENT_QUOTES, 'UTF-8');

			// Labels look like "Name - TK1234". Names can contain dashes too, so split at the last one.
			$split = strrpos($label, ' - ');
			$members[] = [
				'name' => $split === false ? $label : substr($label, 0, $split),
				'id' => $split === false ? '' : substr($label, $split + 3),
				'image' => html_entity_decode($image, ENT_QUOTES, 'UTF-8'),
			];
		}

		if ($members) {
			$sections[] = ['title' => html_entity_decode(trim($title), ENT_QUOTES, 'UTF-8'), 'members' => $members];
		}
	}

	return $sections;
}
