# Taasa Children Relief website

A standalone PHP site with no framework, database or WordPress. Everything in `public/` is uploaded to the web folder on Hostinger.

- `public/app/content/*.json` holds all wording, figures, gift amounts and contact details.
- `public/app/views/` holds the page templates.
- `public/index.php` maps addresses to pages and redirects the old WordPress addresses.
- `public/assets/` holds styles, fonts and photos.

Bank account numbers go in `public/app/content/site.json` (`account_usd`, `account_ugx`). While they are empty, campaign pages ask donors to email for them.

## Preview

Run `npm install` once, then `npm run dev`, and open http://127.0.0.1:8080. You do not need PHP installed.

## Brand

| Use | Value |
| --- | --- |
| Gold (accent; the logo keeps `#FFF200`) | `#F5C400` |
| Deep green (large dark areas) | `#17342F` |
| Ink (headings, dark areas) | `#110F0E` |
| Body text | `#3A3832` |
| Page background, light cream | `#F8F4EB` |
| Cards and alternate sections, deeper cream | `#EDE6D8` |
| Sand (text on green) | `#E6E1D8` |
| Headings and buttons | Onest 700 |
| Three words in the hero | Alumni Sans 750 |
| Body | Inter 400, 16 to 17px |

Gold is for buttons and small marks, never text on cream. The diamond and post come from the logo.

## Deploy

Every push to `main` that changes `public/` uploads it over FTPS. To list the changes without uploading, run the "Deploy site to Hostinger" workflow by hand with "Test only" ticked.

Settings, under Settings > Secrets and variables > Actions:

- Secrets: `FTP_SERVER` (the IP address from hPanel, or the `srv….hstgr.io` name), `FTP_USERNAME`, `FTP_PASSWORD`
- Variable: `FTP_SERVER_DIR`, `./` if the FTP account opens inside `public_html`, otherwise `public_html/`

Uploads replace files but never delete any. If you remove a file from `public/`, delete it on Hostinger too.

## Planned: website editor

Deploys overwrite `public/app/content/` when those files change in git. Before the editor goes live, its saved content needs a place on the server that deploys never touch.
