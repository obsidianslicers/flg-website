<?php
require __DIR__ . '/data/roster.php';

$sections = parseRoster(fetchRosterHtml());
?>
<?php if ($sections): ?>
<div class="col-12">

	<section class="roster">
		<header>
			<h2>Garrison Roster</h2>
		</header>
		<div class="roster-search">
			<label for="rosterSearch">Find a member by name or number</label>
			<input type="search" id="rosterSearch" autocomplete="off">
		</div>
		<p id="rosterEmpty" role="status" hidden>No members match that search.</p>
		<?php foreach ($sections as $section): ?>
		<div class="roster-group">
			<h3><?= htmlspecialchars($section['title']) ?></h3>
			<ul class="roster-grid">
				<?php foreach ($section['members'] as $member): ?>
				<li>
					<img src="<?= htmlspecialchars($member['image']) ?>" alt="" width="75" height="101" loading="lazy">
					<span class="roster-name"><?= htmlspecialchars($member['name']) ?></span>
					<span class="roster-id"><?= htmlspecialchars($member['id']) ?></span>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php endforeach; ?>
	</section>

</div>
<script src="assets/js/roster.js" defer></script>
<?php else: // The tracker couldn't be reached from the server, so let the visitor's browser try. ?>
<div class="roster-wrap">
	<div class="roster-loader" id="rosterLoader">
		<div class="roster-spinner"></div>
		<span>Loading Roster...</span>
	</div>
	<iframe src="https://tracker.fl501st.com/api?roster=1&amp;org=8" title="Florida Garrison roster" width="100%" height="800" id="rosterFrame" onload="document.getElementById('rosterLoader').style.display='none'"></iframe>
</div>
<?php endif; ?>
