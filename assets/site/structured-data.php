<?php

// Tells search engines who runs this site and which social profiles are ours.
// Visitors don't see it. Included in the <head> of the home page only.
$structuredData = [
	'@context' => 'https://schema.org',
	'@graph' => [
		[
			'@type' => 'WebSite',
			'@id' => $siteUrl . '#website',
			'url' => $siteUrl,
			'name' => 'Florida Garrison',
			'alternateName' => ['501st Legion Florida Garrison', 'FL501st'],
			'publisher' => ['@id' => $siteUrl . '#organization'],
		],
		[
			'@type' => 'Organization',
			'@id' => $siteUrl . '#organization',
			'url' => $siteUrl,
			'name' => 'Florida Garrison',
			'alternateName' => '501st Legion Florida Garrison',
			'description' => $page['description'],
			'logo' => $siteUrl . 'assets/images/logo.png',
			'areaServed' => ['@type' => 'State', 'name' => 'Florida'],
			'parentOrganization' => [
				'@type' => 'Organization',
				'name' => '501st Legion',
				'url' => 'https://www.501st.com/',
			],
			'sameAs' => [
				'https://www.facebook.com/FloridaGarrison501st/',
				'https://x.com/floridagarrison',
				'https://www.youtube.com/c/FloridaGarrison501st',
				'https://www.instagram.com/floridagarrison501st',
			],
		],
	],
];
?>
<script type="application/ld+json"><?= json_encode($structuredData, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
