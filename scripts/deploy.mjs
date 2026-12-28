// Upload the theme from this computer over FTPS, using the settings in .env.
//   npm run deploy:check   list the changes, upload nothing
//   npm run deploy         upload the changes
// Uses the same engine and server-side state file as the GitHub workflow.
import { deploy } from "@samkirkland/ftp-deploy";
import { fileURLToPath } from "node:url";

const root = fileURLToPath(new URL("..", import.meta.url));
process.chdir(root);

try {
  process.loadEnvFile(".env");
} catch {
  console.error("No .env file found. Copy .env.example to .env and fill it in.");
  process.exit(1);
}

const { FTP_SERVER, FTP_USERNAME, FTP_PASSWORD, FTP_SERVER_DIR, FTP_SECURITY } = process.env;
const missing = Object.entries({ FTP_SERVER, FTP_USERNAME, FTP_PASSWORD, FTP_SERVER_DIR })
  .filter(([, value]) => !value)
  .map(([name]) => name);
if (missing.length) {
  console.error(`Missing in .env: ${missing.join(", ")}`);
  process.exit(1);
}
if (!FTP_SERVER_DIR.endsWith("/") || FTP_SERVER_DIR.includes("wp-content")) {
  console.error("FTP_SERVER_DIR must be the site folder, ending in a slash, for example public_html/");
  process.exit(1);
}

await deploy({
  server: FTP_SERVER,
  username: FTP_USERNAME,
  password: FTP_PASSWORD,
  protocol: "ftps",
  security: FTP_SECURITY || "strict",
  "local-dir": "theme/taasa/",
  "server-dir": `${FTP_SERVER_DIR}wp-content/themes/taasa/`,
  "dry-run": process.argv.includes("--dry-run"),
});
