# Florida Garrison website

The public website of the [Florida Garrison](https://www.fl501st.com/), the Florida unit of the 501st Legion.

It is plain PHP, HTML and CSS. There is no build step, database or package manager: edit a file, refresh the page, and you see the change.

## Run it on your computer

You need PHP 7.1 or newer.

```sh
git clone https://github.com/obsidianslicers/flg-website.git
cd flg-website
php -S localhost:8000
```

Open <http://localhost:8000>. The roster, troop photos and social feeds load from other sites, so they need an internet connection. The redirects in `.htaccess` only work on Apache, not here.

## Where things are

| To change | Edit |
| --- | --- |
| The header, menu, banner, social links or copyright text | `index.php` |
| The home page | `assets/site/home.php` |
| The "Request Appearance" pop-up | `assets/site/request-dialog.php` and `assets/js/request-dialog.js` |
| The roster page's layout | `assets/site/roster.php` |
| How the roster is fetched from the Troop Tracker | `assets/site/data/roster.php` |
| The troop photo slideshow | `assets/site/slideshow.php` and `assets/js/slideshow.js` |
| The Troop Tracker app support page | `assets/site/support.php` |
| The Join page | `assets/site/join.php` |
| The Squads page and garrison-wide groups | `assets/site/groups.php` |
| Squad names, counties, Facebook links and emblem positions | `assets/site/data/squads.php` |
| Squad emblems | `assets/images/squads/` |
| The county map and squad finder | `assets/site/squad-finder.php` and `assets/js/squad-finder.js` |
| Search listing titles and descriptions | the `$pages` list in `index.php` |
| What search engines are told about the garrison | `assets/site/structured-data.php` |
| The picture shown when a link is shared | `assets/images/share.png` (1200 x 630) |
| The page list for search engines | `sitemap.xml` and `robots.txt` |
| Colors and styling | `assets/css/custom.css` |
| Pictures | `assets/images/` |
| Redirects from old Troop Tracker addresses | `.htaccess` |

`assets/css/main.css` and the other files in `assets/js/` come from the site's template. Put your own styles in `custom.css`, which loads after `main.css` and overrides it.

`join/index.html` and `groups/index.html` only redirect to the new pages, so old links and QR codes keep working.

## Add a page

Pages in `assets/site/` appear inside the shared header and footer, at `index.php?page=NAME`.

1. Create the page, for example `assets/site/events.php`. Include only the page's own content, starting with a column such as `<div class="col-12">`.
2. Add it to the `$pages` list in `index.php`:

   ```php
   'events' => [
   	'file' => 'events.php',
   	'title' => 'Events | Florida Garrison',
   	'description' => 'Upcoming Florida Garrison events.',
   ],
   ```

3. Add a link to the menu in `index.php`:

   ```html
   <a href="index.php?page=events"<?= navCurrent('events', $pageId) ?>>Events</a>
   ```

4. Add its address to `sitemap.xml` so search engines find it.

Give each page one `<h1>`, its main heading. Use `<h2>` and below for the rest.

A page that isn't in `$pages` shows "Page Not Found".

## Content from other places

These parts of the site can't be changed in this repo:

- **Roster and recent troop photos** come from the [Troop Tracker](https://tracker.fl501st.com/), which has [its own repo](https://github.com/obsidianslicers/trooper-tracker). The server fetches both and keeps a copy for ten minutes. If it can't, the tracker's own page is shown in a frame.
- **Facebook and Instagram updates** are embeds that follow the garrison's pages.
- **The forums** at `/boards/` are separate software.

## Make a change

`main` is protected, so every change goes through a pull request:

1. Create a branch and make your change.
2. Check it on your computer, at both desktop and phone widths.
3. Open a pull request. Start its title with a prefix such as `feat:`, `fix:`, `docs:` or `chore:`.
4. Get one approval from someone else, then squash and merge.

## Deployment

Merging to `main` runs [the deploy workflow](.github/workflows/deploy.yml), which checks the PHP for syntax errors and copies the repo to the web server.

It needs these under **Settings > Secrets and variables > Actions**:

| Name | Type | Value |
| --- | --- | --- |
| `LIGHTSAIL_HOST` | Secret | The web server's address |
| `LIGHTSAIL_USER` | Secret | The SSH user |
| `LIGHTSAIL_SSH_KEY` | Secret | That user's private key |
| `DEPLOY_PATH` | **Variable** | Full path of the site's folder on the server |

If `DEPLOY_PATH` is missing, or was saved as a secret, the deploy is skipped.

- **To preview a deploy,** open **Actions > Deploy to FLG site > Run workflow** and leave the dry run box ticked. It lists what would change without changing anything.
- **To undo a deploy,** revert the pull request. The replaced files are also kept in `~/deploy-backups` on the server.
- **To remove a file from the site,** delete it on the server as well. The deploy never deletes anything, because the server also holds files that aren't in this repo.
- **Don't edit files on the server.** The next deploy replaces them with the version in this repo.
- **New files become public.** The deploy copies everything except this README and Git's own files, so don't add private notes to the repo.

## Credits

- Main site design: [Halcyonic by HTML5 UP](https://html5up.net), used under the [CCA 3.0 license](https://html5up.net/license)
- County outlines: US Census Bureau, through [us-atlas](https://github.com/topojson/us-atlas)
