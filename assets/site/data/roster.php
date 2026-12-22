<?php

require_once __DIR__ . '/tracker.php';

// The Florida Garrison's organization number in the Troop Tracker.
const ROSTER_ORGANIZATION = 8;

// The roster as [['title' => ..., 'members' => [['name', 'identifier', 'photo'], ...]], ...],
// or [] if the tracker can't be reached.
function garrisonRoster(): array
{
	$json = keepTrackerCopy('roster.json', function (): string {
		$answer = fetchFromTracker(TRACKER_URL . '/api?roster=1&org=' . ROSTER_ORGANIZATION . '&format=json');
		$roster = json_decode($answer, true);

		return empty($roster['members']) ? '' : $answer;
	});

	$roster = json_decode($json, true);
	$sections = [
		['title' => 'Leadership, Liaisons, and Unit Staff', 'members' => $roster['command_staff'] ?? []],
		['title' => 'Members', 'members' => $roster['members'] ?? []],
	];

	return array_values(array_filter($sections, function (array $section): bool {
		return $section['members'] !== [];
	}));
}
