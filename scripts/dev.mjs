// Preview the site at http://127.0.0.1:8080 without installing PHP.
// PHP runs through WebAssembly; the routing copies public/.htaccess.
import { createServer } from "node:http";
import { readFile, stat } from "node:fs/promises";
import { extname, join, normalize, sep } from "node:path";
import { fileURLToPath } from "node:url";
import { createNodeFsMountHandler, loadNodeRuntime } from "@php-wasm/node";
import { PHP } from "@php-wasm/universal";

const root = fileURLToPath(new URL("../public", import.meta.url));
const port = Number(process.env.PORT || 8080);
const types = { ".css": "text/css", ".txt": "text/plain", ".js": "text/javascript", ".webp": "image/webp", ".png": "image/png", ".ico": "image/x-icon", ".jpg": "image/jpeg", ".woff2": "font/woff2", ".ttf": "font/ttf", ".mp4": "video/mp4" };

const php = new PHP(await loadNodeRuntime("8.3", { emscriptenOptions: { processId: 1 } }));
php.mkdir("/site");
await php.mount("/site", createNodeFsMountHandler(root));
let queue = Promise.resolve();

createServer(async (req, res) => {
  try {
    const path = decodeURIComponent(new URL(req.url, "http://localhost").pathname);
    if (/^\/app(\/|$)|\/\./.test(path)) return res.writeHead(403).end("Forbidden");

    const file = normalize(join(root, path));
    if (types[extname(file)] && file.startsWith(root + sep) && (await stat(file).catch(() => null))?.isFile()) {
      return res.writeHead(200, { "Content-Type": types[extname(file)] }).end(await readFile(file));
    }

    const chunks = [];
    for await (const chunk of req) chunks.push(chunk);

    // One request at a time: they share a single PHP instance.
    const run = queue.then(() =>
      php.run({
        scriptPath: "/site/index.php",
        relativeUri: req.url,
        method: req.method,
        headers: req.headers,
        body: chunks.length ? new Uint8Array(Buffer.concat(chunks)) : undefined,
        // PREVIEW_MAIL prints contact form messages here instead of emailing them.
        $_SERVER: { REQUEST_URI: req.url, HTTP_HOST: req.headers.host, DOCUMENT_ROOT: "/site", ...(process.env.REAL_MAIL ? {} : { PREVIEW_MAIL: "1" }) },
      }),
    );
    queue = run.catch(() => {});
    const page = await run;
    if (page.errors) console.error(page.errors);
    res.writeHead(page.httpStatusCode, page.headers).end(page.bytes);
  } catch (error) {
    console.error(error);
    res.writeHead(500).end("Error: see the terminal");
  }
}).listen(port, "127.0.0.1", () => console.log(`Preview: http://127.0.0.1:${port}`));
