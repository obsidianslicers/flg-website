<?php

// The five squads, the counties each one covers, and how to reach them.
// County names must match the keys in counties.php. 'cities' are a few well-known ones in
// those counties, listed on the Squads page so people searching by city can find it. 'emblem' is where the squad's
// emblem sits on the map: left, top, width and height in the map's 600 x 560 viewBox.
return [
	'parjai' => [
		'name' => 'Parjai Squad',
		'area' => 'The Panhandle',
		'emblem' => [98, 8, 79, 95],
		'cities' => ['Pensacola', 'Fort Walton Beach', 'Panama City'],
		'counties' => ['Bay', 'Calhoun', 'Escambia', 'Franklin', 'Gulf', 'Holmes', 'Jackson', 'Liberty', 'Okaloosa', 'Santa Rosa', 'Walton', 'Washington'],
		'links' => [
			'Recruit Facebook group' => 'https://www.facebook.com/groups/924666471420900/',
		],
	],
	'squad7' => [
		'name' => 'Squad 7',
		'area' => 'North Florida',
		'emblem' => [352, 50, 75, 97],
		'cities' => ['Jacksonville', 'St. Augustine', 'Gainesville', 'Tallahassee'],
		'counties' => ['Alachua', 'Baker', 'Bradford', 'Clay', 'Columbia', 'Dixie', 'Duval', 'Flagler', 'Gadsden', 'Gilchrist', 'Hamilton', 'Jefferson', 'Lafayette', 'Leon', 'Levy', 'Madison', 'Nassau', 'Putnam', 'St. Johns', 'Suwannee', 'Taylor', 'Union', 'Wakulla'],
		'links' => [
			'Recruit Facebook group' => 'https://www.facebook.com/groups/squad7recruits/',
		],
	],
	'makaze' => [
		'name' => 'Makaze Squad',
		'area' => 'Central and East Florida',
		'emblem' => [462, 180, 78, 95],
		'cities' => ['Orlando', 'Daytona Beach', 'Melbourne', 'Ocala'],
		'counties' => ['Brevard', 'Citrus', 'Highlands', 'Indian River', 'Lake', 'Marion', 'Okeechobee', 'Orange', 'Osceola', 'Seminole', 'Volusia'],
		'links' => [
			'Recruit Facebook group' => 'https://www.facebook.com/groups/387842016460538/',
			'Member Facebook group' => 'https://www.facebook.com/groups/159345698113623/',
		],
	],
	'tampabay' => [
		'name' => 'Tampa Bay Squad',
		'area' => 'West Florida',
		'emblem' => [325, 236, 116, 94],
		'cities' => ['Tampa', 'St. Petersburg', 'Sarasota', 'Lakeland', 'Fort Myers'],
		'counties' => ['Charlotte', 'DeSoto', 'Hardee', 'Hernando', 'Hillsborough', 'Lee', 'Manatee', 'Pasco', 'Pinellas', 'Polk', 'Sarasota', 'Sumter'],
		'links' => [
			'Recruit Facebook group' => 'https://www.facebook.com/groups/tbsrecruits/',
			'Member Facebook group' => 'https://www.facebook.com/groups/tampabaysquad/',
		],
	],
	'everglades' => [
		'name' => 'Everglades Squad',
		'area' => 'South Florida',
		'emblem' => [478, 382, 88, 93],
		'cities' => ['Miami', 'Fort Lauderdale', 'West Palm Beach', 'Naples', 'Key West'],
		'counties' => ['Broward', 'Collier', 'Glades', 'Hendry', 'Martin', 'Miami-Dade', 'Monroe', 'Palm Beach', 'St. Lucie'],
		'links' => [
			'Recruit Facebook group' => 'https://www.facebook.com/groups/EvergladesRookies/',
			'Member Facebook group' => 'https://www.facebook.com/groups/evergladessquadmembers/',
		],
	],
];
