<div class="col-12">

	<?php include __DIR__ . '/squad-finder.php'; ?>

</div>
<div class="col-12">

	<section>
		<header>
			<h2>Garrison Groups</h2>
			<p>Where the whole garrison stays in touch.</p>
		</header>
		<div class="link-grid">
			<a class="link-button" href="https://www.fl501st.com/boards/">Florida Garrison forums</a>
			<a class="link-button" href="https://discord.gg/C6bCB33gp3" target="_blank" rel="noopener">Florida Garrison Discord</a>
			<a class="link-button" href="https://www.facebook.com/groups/788140140038298/" target="_blank" rel="noopener">Garrison member Facebook group</a>
			<a class="link-button" href="https://www.facebook.com/groups/9593913464015879/" target="_blank" rel="noopener">Garrison, Base, House and Temple Facebook group</a>
		</div>
	</section>

</div>
<?php foreach ($squads as $squadId => $squad): ?>
<div class="col-4 col-6-medium col-12-small squad-col">

	<section class="squad-card squad-<?= $squadId ?>" id="<?= $squadId ?>">
		<img class="squad-emblem" src="assets/images/squads/<?= $squadId ?>.webp" alt="" loading="lazy">
		<header>
			<h2><?= htmlspecialchars($squad['name']) ?></h2>
			<p><?= htmlspecialchars($squad['area']) ?></p>
		</header>
		<p><strong>Cities include:</strong> <?= htmlspecialchars(implode(', ', $squad['cities'])) ?></p>
		<p><strong>Counties:</strong> <?= htmlspecialchars(implode(', ', $squad['counties'])) ?></p>
		<?php foreach ($squad['links'] as $label => $url): ?>
		<a class="link-button" href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($label) ?></a>
		<?php endforeach; ?>
	</section>

</div>
<?php endforeach; ?>
