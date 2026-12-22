<?php $squads = require __DIR__ . '/data/squads.php'; ?>
<div class="col-12">

	<section class="join-intro">
		<div>
			<header>
				<h2>Join the Florida Garrison</h2>
			</header>
			<p>We are the Florida Garrison of the 501st Legion, serving Florida since 2001. Three steps get you started.</p>
			<img class="join-logo" src="assets/images/logo.png" alt="" width="200" height="200">
		</div>
		<div class="slideshow-frame">
			<div class="slideshow-label">Recent Troop Photos</div>
			<iframe src="https://tracker.fl501st.com/api?photos=1&amp;amount=10&amp;slideshow=1" title="Recent troop photos" loading="lazy"></iframe>
		</div>
	</section>

</div>
<div class="col-12">

	<section>
		<ol class="join-steps">
			<li>
				<svg class="join-icon" viewBox="0 0 64 64" aria-hidden="true"><path d="M14 6h28l8 8v44H14z"/><path d="M42 6v8h8"/><path d="M22 24h20M22 33h20M22 42h12"/><path d="M38 47l4 4 8-9"/></svg>
				<h3>Read how joining works</h3>
				<p>The 501st Legion sets the membership requirements for every garrison.</p>
				<a class="link-button" href="https://501st.com/join.php" target="_blank" rel="noopener">How to join, in short</a>
				<a class="link-button" href="https://databank.501st.com/databank/Join_Us" target="_blank" rel="noopener">Full joining guide</a>
			</li>
			<li>
				<svg class="join-icon" viewBox="0 0 64 64" aria-hidden="true"><path d="M12 34C12 16 20 6 32 6s20 10 20 28l3 10-7 12H16L9 44z"/><path d="M12 28h40"/><path class="solid" d="M16 32h13l-3 7h-7zM48 32H35l3 7h7z"/><path d="M24 48c5-4 11-4 16 0M28 53h8"/></svg>
				<h3>Choose a costume</h3>
				<p>The Costume Reference Library describes each approved costume. Detachments are the Legion's groups for each costume type.</p>
				<a class="link-button" href="https://databank.501st.com/databank/Costuming:CRL" target="_blank" rel="noopener">Costume Reference Library</a>
				<a class="link-button" href="https://www.501st.com/resources.php" target="_blank" rel="noopener">List of detachments</a>
			</li>
			<li>
				<svg class="join-icon" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="19" r="8"/><path d="M18 52V42c0-7 6-11 14-11s14 4 14 11v10z"/><circle cx="12" cy="25" r="5"/><circle cx="52" cy="25" r="5"/><path d="M12 48H4v-7c0-5 4-7 9-7M52 48h8v-7c0-5-4-7-9-7"/></svg>
				<h3>Meet your squad</h3>
				<p>Register on our forums and say hello in the newbies section, then find the recruit group for your part of the state.</p>
				<a class="link-button" href="https://www.fl501st.com/boards/index.php?register/">Register on the forums</a>
				<a class="link-button" href="https://www.fl501st.com/boards/index.php?forums/newbies.5/">Newbies forum</a>
				<a class="link-button" href="index.php?page=groups">Find your squad</a>
			</li>
		</ol>
		<ul class="join-squads">
			<?php foreach ($squads as $squadId => $squad): ?>
			<li><a href="index.php?page=groups#<?= $squadId ?>"><img src="assets/images/squads/<?= $squadId ?>.webp" alt="<?= htmlspecialchars($squad['name']) ?>" loading="lazy"></a></li>
			<?php endforeach; ?>
		</ul>
	</section>

</div>
<div class="col-12">

	<section>
		<header>
			<h2>Not Costuming?</h2>
		</header>
		<p>Handlers can ask for access to the Troop Tracker.</p>
		<a class="link-button link-button-single" href="https://tracker.fl501st.com/signup">Sign up for the Troop Tracker</a>
	</section>

</div>
