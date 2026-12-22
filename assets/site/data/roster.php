<?php

require_once __DIR__ . '/tracker.php';

// The roster page as the Troop Tracker sends it, or '' if it can't be reached.
function fetchRosterHtml(): string
{
	return keepTrackerCopy('roster.html', function (): string {
		$html = fetchFromTracker(TRACKER_URL . '/api?roster=1&org=8');

		return strpos($html, 'class="member"') === false ? '' : $html;
	});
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
