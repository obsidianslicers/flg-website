<!DOCTYPE HTML>

<html>
	<head>
		<title>Florida Garrison</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="assets/css/main.css" />
		<link rel="stylesheet" href="assets/css/custom.css" />
	</head>
	<body>
		<div id="page-wrapper">

			<!-- Header -->
				<section id="header">
					<div class="container">
						<div class="row">
							<div class="col-12">

								<!-- Logo -->
									<h1><a href="index.php" id="logo"><img src="assets/images/logo.png" height="100px"></a></h1>

								<!-- Nav -->
									<nav id="nav">
										<a href="index.php">Home</a>
										<a href="join/">Join</a>
										<a href="groups/">Groups</a>
										<a href="https://www.fl501st.com/boards/">Forums</a>
										<a href="https://www.fl501st.com/troop-tracker/">Troop Tracker</a>
										<a href="index.php?page=roster">Roster</a>
										<a href="https://www.501st.com/">501st Legion</a>
										<a href="https://www.501st.com/request.php">Request An Appearance</a>
									</nav>

							</div>
						</div>
					</div>
					<div id="banner">
						<div class="container">
							<div class="row">
								<div class="col-6 col-12-medium">

									<!-- Banner Copy -->
										<p>The Florida Garrison is a part of a worldwide Star Wars costuming organization, the 501st Legion, and is divided into five squads covering the state.</p>
										<a href="https://www.501st.com/request.php" class="button-large" target="_blank">Request Appearance</a><br><br>
										<div class="social-icons">
											<a href="https://www.facebook.com/FloridaGarrison501st/" target="_blank"><img src="assets/images/facebook.png" alt="Facebook"></a>
											<a href="https://twitter.com/floridagarrison" target="_blank"><img src="assets/images/twitter.png" alt="Twitter"></a>
											<a href="https://www.youtube.com/c/FloridaGarrison501st" target="_blank"><img src="assets/images/youtube.png" alt="YouTube"></a>
											<a href="https://www.instagram.com/floridagarrison501st" target="_blank"><img src="assets/images/instagram.png" alt="Instagram"></a>
										</div>

								</div>
								<div class="col-6 col-12-medium imp-medium">
									<div class="slideshow-frame">
										<div class="slideshow-label">Recent Troop Photos</div>
										<iframe src="https://www.fl501st.com/troop-tracker/api.php?photos=1&amount=10&slideshow=1" frameborder="0" allowtransparency="true"></iframe>
									</div>
								</div>

							</div>
						</div>
					</div>
				</section>

			<!-- Content -->
				<section id="content">
					<div class="container">
						<div class="row aln-center">
							<?php
							$validPages = [
								'home'   => 'home.php',
								'roster' => 'roster.php',
								'support'  => 'support.php',
							];

							$page = $_GET['page'] ?? 'home';

							if (!array_key_exists($page, $validPages)) {
								$page = 'home';
							}

							include __DIR__ . '/assets/site/' . $validPages[$page];
							?>
						</div>
					</div>
				</section>

			<!-- Footer -->


			<!-- Copyright -->
				<div id="copyright">
					&copy; The 501st Legion is a worldwide Star Wars costuming organization comprised of and operated by Star Wars fans. <br>While it is not sponsored by Lucasfilm Ltd., it is Lucasfilm's preferred Imperial costuming group. <br>Star Wars, its characters, costumes, and all associated items are the intellectual property of Lucasfilm. &copy; & &trade; Lucasfilm Ltd. All rights reserved. Used under authorization.
				</div>

		</div>

		<!-- Scripts -->
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/browser.min.js"></script>
			<script src="assets/js/breakpoints.min.js"></script>
			<script src="assets/js/util.js"></script>
			<script src="assets/js/main.js"></script>
	</body>
</html>