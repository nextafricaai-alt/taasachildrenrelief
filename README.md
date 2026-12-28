# Taasa Children Relief website

WordPress child theme for the redesign. The site runs WordPress with the Lenity theme, Elementor, ElementsKit, GiveWP and Contact Form 7. None of those are stored here.

- `theme/taasa/` is the child theme (needs `lenity` installed). It replaces the homepage. All other pages keep their current design until they are rebuilt.
- `theme/taasa/inc/content.php` holds the homepage wording, figures and gift amounts.

## Brand

| Use | Value |
| --- | --- |
| Yellow | `#FFF200` |
| Ink (headings, dark areas) | `#110F0E` |
| Body text | `#3A3832` |
| Cream | `#F8F6E8` |
| Sand | `#E8E4D2` |
| Headings and buttons | Onest 700 |
| Body | Inter 400, 16 to 17px |

Yellow is a background or a marker, never text on white. The diamond and post come from the logo.

## Deploy over FTPS

Get the FTP host, username, password and folder from hPanel > Files > FTP Accounts.

**From GitHub.** Under Settings > Secrets and variables > Actions, add:

- Secrets: `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`
- Variable: `FTP_SERVER_DIR`, the site's folder ending in a slash: `public_html/`, or `/` if the FTP account opens inside it. The deploy adds `wp-content/themes/taasa/`.

Every push to `main` that changes the theme then uploads it. To preview, run the workflow by hand with "dry-run" on.

**From this computer.** Copy `.env.example` to `.env`, fill it in, then run `npm install`, `npm run deploy:check` and `npm run deploy`.

## Go live

1. Back up the site in hPanel.
2. Deploy, then open Appearance > Themes > Taasa Children Relief > Live Preview.
3. Activate it. Check the menus, header and one donation page, since theme settings can reset on a switch.
4. Purge the LiteSpeed cache. Do this after each later deploy too.

To undo, activate Lenity again.
