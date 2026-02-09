/**
 * Hashtag Solutions — Local Development Server
 *
 * Processes PHP-style includes and serves the site locally.
 * Run: node server.js
 * View: http://localhost:3000
 */

const http = require('http');
const fs = require('fs');
const path = require('path');

const PORT = process.env.PORT || 3000;
const ROOT = __dirname;

const MIME_TYPES = {
  '.html': 'text/html',
  '.php':  'text/html',
  '.css':  'text/css',
  '.js':   'application/javascript',
  '.json': 'application/json',
  '.svg':  'image/svg+xml',
  '.png':  'image/png',
  '.jpg':  'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.gif':  'image/gif',
  '.ico':  'image/x-icon',
  '.webp': 'image/webp',
  '.mp4':  'video/mp4',
  '.woff': 'font/woff',
  '.woff2': 'font/woff2',
};

function processPhp(filePath, vars = {}) {
  const content = fs.readFileSync(filePath, 'utf8');
  let result = '';
  let lastIndex = 0;
  const conditionStack = [];

  const phpBlockRegex = /<\?php([\s\S]*?)\?>/g;
  let match;

  while ((match = phpBlockRegex.exec(content)) !== null) {
    const htmlBefore = content.slice(lastIndex, match.index);
    if (conditionStack.every(v => v)) {
      result += htmlBefore;
    }
    lastIndex = match.index + match[0].length;

    const phpCode = match[1].trim();

    // if (isset($var)) :
    const ifMatch = phpCode.match(/^if\s*\(\s*isset\s*\(\s*\$(\w+)\s*\)\s*\)\s*:$/);
    if (ifMatch) {
      conditionStack.push(vars[ifMatch[1]] !== undefined);
      continue;
    }

    // endif;
    if (/^endif\s*;?$/.test(phpCode)) {
      conditionStack.pop();
      continue;
    }

    // else:
    if (/^else\s*:?$/.test(phpCode)) {
      if (conditionStack.length > 0) {
        conditionStack[conditionStack.length - 1] = !conditionStack[conditionStack.length - 1];
      }
      continue;
    }

    if (!conditionStack.every(v => v)) continue;

    // Split multi-statement block by semicolons
    const statements = phpCode.split(';').map(s => s.trim()).filter(s => s);

    for (const stmt of statements) {
      // $var = 'value'
      const assignMatch = stmt.match(/^\$(\w+)\s*=\s*['"]([^'"]*)['"]\s*$/);
      if (assignMatch) {
        vars[assignMatch[1]] = assignMatch[2];
        continue;
      }

      // include 'file'
      const includeMatch = stmt.match(/^include\s+['"]([^'"]+)['"]\s*$/);
      if (includeMatch) {
        const fullPath = path.resolve(path.dirname(filePath), includeMatch[1]);
        if (fs.existsSync(fullPath)) {
          result += processPhp(fullPath, vars);
        } else {
          result += `<!-- Include not found: ${includeMatch[1]} -->`;
        }
        continue;
      }

      // echo $var ?? 'default'
      const echoCoalesceMatch = stmt.match(/^echo\s+\$(\w+)\s*\?\?\s*['"]([^'"]*)['"]\s*$/);
      if (echoCoalesceMatch) {
        result += (vars[echoCoalesceMatch[1]] !== undefined) ? vars[echoCoalesceMatch[1]] : echoCoalesceMatch[2];
        continue;
      }

      // echo $var
      const echoVarMatch = stmt.match(/^echo\s+\$(\w+)\s*$/);
      if (echoVarMatch) {
        result += vars[echoVarMatch[1]] || '';
        continue;
      }

      // echo date('Y')
      const echoDateMatch = stmt.match(/^echo\s+date\(\s*['"]([^'"]*)['"]\s*\)\s*$/);
      if (echoDateMatch) {
        result += new Date().getFullYear().toString();
        continue;
      }
    }
  }

  // Remaining HTML after last PHP block
  const remainingHtml = content.slice(lastIndex);
  if (conditionStack.every(v => v)) {
    result += remainingHtml;
  }

  return result;
}

const server = http.createServer((req, res) => {
  let url = req.url.split('?')[0];

  // Default to index.php
  if (url === '/') url = '/index.php';

  // Add .php extension for pages without extension
  if (!path.extname(url) && !url.endsWith('/')) {
    url += '.php';
  }

  const filePath = path.join(ROOT, url);
  const ext = path.extname(filePath);

  // Check if file exists
  if (!fs.existsSync(filePath)) {
    res.writeHead(404, { 'Content-Type': 'text/html' });
    res.end('<h1>404 — Not Found</h1><p><a href="/">Back to Home</a></p>');
    return;
  }

  // Process PHP files
  if (ext === '.php') {
    try {
      const html = processPhp(filePath);
      res.writeHead(200, {
        'Content-Type': 'text/html',
        'Cache-Control': 'no-cache',
      });
      res.end(html);
    } catch (err) {
      res.writeHead(500, { 'Content-Type': 'text/html' });
      res.end(`<h1>500 — Server Error</h1><pre>${err.message}</pre>`);
    }
    return;
  }

  // Serve static files
  const mime = MIME_TYPES[ext] || 'application/octet-stream';
  try {
    const content = fs.readFileSync(filePath);
    res.writeHead(200, { 'Content-Type': mime });
    res.end(content);
  } catch (err) {
    res.writeHead(404);
    res.end('Not found');
  }
});

server.listen(PORT, () => {
  console.log(`\n  Hashtag Solutions — Dev Server`);
  console.log(`  ───────────────────────────────`);
  console.log(`  Local:   http://localhost:${PORT}`);
  console.log(`  Press Ctrl+C to stop\n`);
});
