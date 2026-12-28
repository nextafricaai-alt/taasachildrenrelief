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
| Yellow | `#FFF200` |
| Ink (headings, dark areas) | `#110F0E` |
| Body text | `#3A3832` |
| Cream | `#F8F6E8` |
| Sand | `#E8E4D2` |
| Headings and buttons | Onest 700 |
| Body | Inter 400, 16 to 17px |

Yellow is a background or a marker, never text on white. The diamond and post come from the logo.

## Deploy

Every push to `main` that changes `public/` uploads it over FTPS. To list the changes without uploading, run the "Deploy site to Hostinger" workflow by hand with "Test only" ticked.

Settings, under Settings > Secrets and variables > Actions:

- Secrets: `FTP_SERVER` (the IP address from hPanel, or the `srv….hstgr.io` name), `FTP_USERNAME`, `FTP_PASSWORD`
- Variable: `FTP_SERVER_DIR`, `./` if the FTP account opens inside `public_html`, otherwise `public_html/`

To deploy from a computer instead, copy `.env.example` to `.env`, fill it in (this needs the `srv….hstgr.io` name, not the IP) and run `npm run deploy:check`, then `npm run deploy`.

## Planned: website editor

Deploys overwrite `public/app/content/` when those files change in git. Before the editor goes live, its saved content needs a place on the server that deploys never touch.
