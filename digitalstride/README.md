# Digital Stride WordPress Theme

Every push to `main` deploys this theme to SiteGround via GitHub Actions
(`.github/workflows/deploy.yml`). You can also run it manually from the Actions tab.

## Required GitHub secrets
| Secret | Value |
|---|---|
| `SG_HOST` | `ssh.digitalstrideg14.sg-host.com` |
| `SG_USER` | SiteGround SSH username (Site Tools > Devs > SSH Keys Manager > SSH Credentials) |
| `SG_PORT` | `18765` |
| `SG_SSH_KEY` | Contents of the private key `siteground_deploy` |
| `SG_PATH` | `www/digitalstrideg14.sg-host.com/public_html/wp-content/themes/digitalstride/` |

## Files
- `style.css`: theme header and base styles
- `functions.php`: theme setup, menus, asset loading
- `header.php` / `footer.php`: site header and footer
- `index.php`: blog and archive fallback
- `page.php` / `single.php` / `404.php`: page, post and not-found templates
- `assets/css/main.css`, `assets/js/main.js`: your custom CSS and JS
