# SelfMaid WordPress Theme (one-pager)

Every push to `main` deploys this theme to SiteGround via GitHub Actions
(`.github/workflows/deploy.yml`). You can also run it manually from the Actions tab.

## Editing the site (no code needed)
**Appearance → Customize → SelfMaid One-Pager**
- **Intro Bubble Animation**: turn it on or off, and choose whether it plays only once per visit.
- **Header / Hero**: the headline and button text.
- **Residential & Commercial**: titles, link text, and the **carousel photos** (add, drag to reorder, or remove).
- **Quote Forms**: heading and text, which form shows first, **the fields of each form**, the email that receives requests, and the thank-you message. You can also paste a form-plugin shortcode to use that form instead.
- **Awards**: the heading and award badge images.
- **Our Story**: the text and the **carousel photos**.
- **Difference**, **Footer & Contact Info**: labels, hours, address, phone, email and social links.

Form fields, one per line: `Label | type | required | half | Option 1, Option 2`
(`third` instead of `half` makes a one-third-width field)
(types: text, email, tel, number, date, textarea, select, radio, checkbox).

**Admin menu**
- **Testimonials**: the title is the client name, the content is the review, and you pick a star rating. Use *Order* to sort them.
- **Team Members**: the title is the name. Set the role, the photo (Featured image) and the *Order*.
- **Quote Requests**: every form submission is saved here and also emailed to you.

**Menus** (Appearance → Menus): the header and footer use the default section links until you assign a menu.
For your own menu, add Custom Links such as `#about`, `#team`, `#services`, `#reviews`, `#quote`.

## Required GitHub secrets
| Secret | Value |
|---|---|
| `SG_HOST` | `ssh.digitalstrideg14.sg-host.com` |
| `SG_USER` | SiteGround SSH username |
| `SG_PORT` | `18765` |
| `SG_SSH_KEY` | Contents of the private key `siteground_deploy` |
| `SG_PATH` | `www/digitalstrideg14.sg-host.com/public_html/wp-content/themes/digitalstride/` |

## Files
- `front-page.php`: the one-page layout (all sections)
- `header.php` / `footer.php`: the intro animation, hero, sticky bar and footer
- `inc/defaults.php`: default copy for every editable setting
- `inc/customizer.php`: Customizer settings and the gallery picker
- `inc/post-types.php`: Testimonials, Team Members and Quote Requests
- `inc/forms.php`: quote form builder and submission handler
- `assets/css/main.css`, `assets/js/main.js`: styles and front-end behaviour
- `assets/img/placeholders/`: temporary art shown until real photos are chosen
