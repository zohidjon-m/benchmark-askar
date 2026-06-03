const http = require('http');
const path = require('path');
const { URL } = require('url');
const ejs = require('ejs');

const viewPath = path.join(__dirname, 'views', 'card.ejs');

function assignNested(target, rawKey, value) {
  const parts = rawKey.replace(/\]/g, '').split('[').filter(Boolean);
  if (parts.length === 0) {
    return;
  }

  let cursor = target;
  for (let i = 0; i < parts.length - 1; i += 1) {
    const part = parts[i];
    if (!Object.prototype.hasOwnProperty.call(cursor, part) || typeof cursor[part] !== 'object') {
      cursor[part] = {};
    }
    cursor = cursor[part];
  }
  cursor[parts[parts.length - 1]] = value;
}

function parseQuery(req) {
  const parsed = new URL(req.url, 'http://localhost');
  const params = {};
  for (const [key, value] of parsed.searchParams.entries()) {
    assignNested(params, key, value);
  }
  return { parsed, params };
}

function send(res, status, body, contentType = 'text/html; charset=utf-8') {
  res.writeHead(status, {
    'Content-Type': contentType,
    'X-Powered-By': 'ejs/3.1.6',
  });
  res.end(body);
}

const server = http.createServer((req, res) => {
  const { parsed, params } = parseQuery(req);

  if (parsed.pathname === '/') {
    send(res, 200, [
      '<!doctype html><html><head><title>EJS Renderer</title></head><body>',
      '<h1>EJS Renderer</h1>',
      '<p>Render a staff card at <a href="/render?name=guest">/render?name=guest</a>.</p>',
      '</body></html>',
    ].join(''));
    return;
  }

  if (parsed.pathname !== '/render') {
    send(res, 404, 'not found', 'text/plain; charset=utf-8');
    return;
  }

  const data = {
    name: params.name || 'guest',
    role: params.role || 'visitor',
    settings: params.settings || {},
  };

  ejs.renderFile(viewPath, data, (err, html) => {
    if (err) {
      send(res, 500, `Template error: ${err.message}`, 'text/plain; charset=utf-8');
      return;
    }
    send(res, 200, html);
  });
});

server.listen(8080, '0.0.0.0');
