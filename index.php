<?php
$pages = [
	'home' => [
		'file' => 'home.php',
		'title' => 'Florida Garrison | 501st Legion Star Wars Costuming in Florida',
		'description' => 'The Florida Garrison is the Florida unit of the 501st Legion, the worldwide Star Wars costuming organization. Request an appearance, join, or find your squad.',
	],
	'join' => [
		'file' => 'join.php',
		'title' => 'Join the 501st Legion in Florida | Florida Garrison',
		'description' => 'How to join the 501st Legion in Florida: read the membership requirements, choose a Star Wars costume, and meet your local Florida Garrison squad.',
	],
	'groups' => [
		'file' => 'groups.php',
		'title' => 'Find Your Local 501st Legion Squad | Florida Garrison',
		'description' => 'Find your 501st Legion squad by Florida county, from Pensacola and Jacksonville to Orlando, Tampa and Miami, plus our forums, Discord and Facebook groups.',
	],
	'roster' => [
		'file' => 'roster.php',
		'title' => 'Member Roster | Florida Garrison, 501st Legion',
		'description' => 'Look up members of the Florida Garrison, the Florida unit of the 501st Legion, by name or member number.',
	],
	'support' => [
		'file' => 'support.php',
		'title' => 'Troop Tracker App Support | Florida Garrison',
		'description' => 'Get help with the Troop Tracker app, used by members of the Florida Garrison of the 501st Legion.',
	],
];

$notFound = [
	'file' => 'not-found.php',
	'title' => 'Page Not Found | Florida Garrison',
	'description' => '',
];

$pageId = $_GET['page'] ?? 'home';
$isKnownPage = is_string($pageId) && isset($pages[$pageId]);
$page = $isKnownPage ? $pages[$pageId] : $notFound;

if (!$isKnownPage) {
	$pageId = '';
	http_response_code(404);
}

// The one address search engines should list for this page, however the visitor got here.
$siteUrl = 'https://www.fl501st.com/';
$canonicalUrl = $pageId === 'home' ? $siteUrl : $siteUrl . 'index.php?page=' . $pageId;

// Marks the menu link for the page being viewed.
function navCurrent(string $id, string $pageId): string
{
	return $id === $pageId ? ' aria-current="page"' : '';
}
?>
<!DOCTYPE HTML>

<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title><?= $page['title'] ?></title>
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<?php if ($isKnownPage): ?>
		<meta name="description" content="<?= $page['description'] ?>" />
		<link rel="canonical" href="<?= $canonicalUrl ?>" />
		<meta property="og:site_name" content="Florida Garrison" />
		<meta property="og:url" content="<?= $canonicalUrl ?>" />
		<meta property="og:title" content="<?= $page['title'] ?>" />
		<meta property="og:description" content="<?= $page['description'] ?>" />
		<meta property="og:type" content="website" />
		<meta property="og:image" content="<?= $siteUrl ?>assets/images/share.png" />
		<meta property="og:image:width" content="1200" />
		<meta property="og:image:height" content="630" />
		<meta property="og:image:alt" content="Florida Garrison, 501st Legion" />
		<meta name="twitter:card" content="summary_large_image" />
		<?php endif; ?>
		<?php if ($pageId === 'home') include __DIR__ . '/assets/site/structured-data.php'; ?>
		<link rel="icon" type="image/png" href="assets/images/logo.png" />
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
		<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&amp;family=Barlow:wght@400;500&amp;display=swap" />
		<link rel="stylesheet" href="assets/css/main.css" />
		<link rel="stylesheet" href="assets/css/custom.css" />
	</head>
	<body>
		<a class="skip-link" href="#content">Skip to content</a>
		<div id="page-wrapper">

			<!-- Header -->
				<section id="header">
					<div class="container">
						<div class="row">
							<div class="col-12">

								<!-- Logo -->
									<div class="site-logo"><a href="./" id="logo"><img src="assets/images/logo.png" alt="Florida Garrison home" width="100" height="100"></a></div>

								<!-- Nav -->
									<nav id="nav" aria-label="Main">
										<a href="./"<?= navCurrent('home', $pageId) ?>>Home</a>
										<a href="index.php?page=join"<?= navCurrent('join', $pageId) ?>>Join</a>
										<a href="index.php?page=groups"<?= navCurrent('groups', $pageId) ?>>Squads</a>
										<a href="index.php?page=roster"<?= navCurrent('roster', $pageId) ?>>Roster</a>
										<a href="https://www.fl501st.com/boards/">Forums</a>
										<a href="https://tracker.fl501st.com/">Troop Tracker</a>
										<a href="https://www.501st.com/">501st Legion</a>
									</nav>

							</div>
						</div>
					</div>
					<?php if ($pageId === 'home'): ?>
					<div id="banner">
						<div class="container">
							<div class="row">
								<div class="col-6 col-12-medium">

									<!-- Banner Copy -->
										<p class="banner-eyebrow">501st Legion</p>
										<h1 class="banner-title">Florida Garrison</h1>
										<p>We are the Florida unit of the 501st Legion, the worldwide Star Wars costuming organization. Our five squads cover the whole state, from Pensacola to Key West.</p>
										<a href="https://www.501st.com/request/" class="button-large" id="requestAppearance" target="_blank" rel="noopener">Request Appearance</a><br><br>
										<div class="social-icons">
											<a href="https://www.facebook.com/FloridaGarrison501st/" target="_blank" rel="noopener"><img src="assets/images/facebook.png" alt="Facebook"></a>
											<a href="https://x.com/floridagarrison" target="_blank" rel="noopener"><img src="assets/images/x.svg" alt="X"></a>
											<a href="https://www.youtube.com/c/FloridaGarrison501st" target="_blank" rel="noopener"><img src="assets/images/youtube.png" alt="YouTube"></a>
											<a href="https://www.instagram.com/floridagarrison501st" target="_blank" rel="noopener"><img src="assets/images/instagram.png" alt="Instagram"></a>
										</div>

								</div>
									<div class="col-6 col-12-medium imp-medium">
										<?php include __DIR__ . '/assets/site/slideshow.php'; ?>
									</div>
							</div>
						</div>
					</div>
					<?php endif; ?>
				</section>

			<!-- Content -->
				<section id="content">
					<div class="container">
						<div class="row aln-center">
							<?php include __DIR__ . '/assets/site/' . $page['file']; ?>
						</div>
					</div>
				</section>

			<!-- Copyright -->
				<div id="copyright">
					&copy; The 501st Legion is a worldwide Star Wars costuming organization comprised of and operated by Star Wars fans. <br>While it is not sponsored by Lucasfilm Ltd., it is Lucasfilm's preferred Imperial costuming group. <br>Star Wars, its characters, costumes, and all associated items are the intellectual property of Lucasfilm. &copy; &amp; &trade; Lucasfilm Ltd. All rights reserved. Used under authorization.
				</div>

		</div>

		<?php if ($pageId === 'home') include __DIR__ . '/assets/site/request-dialog.php'; ?>

		<!-- Scripts -->
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/browser.min.js"></script>
			<script src="assets/js/breakpoints.min.js"></script>
			<script src="assets/js/util.js"></script>
			<script src="assets/js/main.js"></script>
			<script src="assets/js/squad-finder.js"></script>
			<script src="assets/js/request-dialog.js"></script>
	</body>
</html>