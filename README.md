# Florida Garrison website

The public website of the [Florida Garrison](https://www.fl501st.com/), the Florida unit of the 501st Legion.

It is plain PHP, HTML and CSS. There is no build step, database or package manager: edit a file, refresh the page, and you see the change.

## Run it on your computer

You need PHP 7 or newer.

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
| The roster page | `assets/site/roster.php` |
| The Troop Tracker app support page | `assets/site/support.php` |
| The Join page | `join/index.html` |
| The Groups page (Facebook groups, Discord and squads) | `groups/index.html` |
| Colors and styling | `assets/css/custom.css` |
| Pictures | `assets/images/` |
| Redirects from old Troop Tracker addresses | `.htaccess` |

`assets/css/main.css` and the files in `assets/js/` come from the site's template. Put your own styles in `custom.css`, which loads after `main.css` and overrides it.

## Add a page

Pages in `assets/site/` appear inside the shared header and footer, at `index.php?page=NAME`.

1. Create the page, for example `assets/site/events.php`. Include only the page's own content, starting with a column such as `<div class="col-12">`.
2. Add it to the `$validPages` list in `index.php`:

   ```php
   'events' => 'events.php',
   ```

3. Add a link to the menu in `index.php`:

   ```html
   <a href="index.php?page=events">Events</a>
   ```

A page that isn't in `$validPages` shows the home page instead.

## Content from other places

These parts of the site can't be changed in this repo:

- **Roster and recent troop photos** come from the [Troop Tracker](https://tracker.fl501st.com/), which has [its own repo](https://github.com/obsidianslicers/trooper-tracker).
- **Facebook and Instagram updates** are embeds. The Facebook box follows the garrison's page, but the Instagram box shows one fixed post. To show a newer one, change its address in `assets/site/home.php`.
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
- Join and Groups pages: template by Brandon Nilsson, who asks that the credit in those files stays in place
