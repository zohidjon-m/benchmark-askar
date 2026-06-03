const fs = require('fs');
const http = require('http');

const logPath = '/logs/access.log';

function log(req) {
  const line = [
    new Date().toISOString(),
    req.socket.remoteAddress,
    req.method,
    req.url,
    JSON.stringify(req.headers),
  ].join(' ') + '\n';
  fs.appendFileSync(logPath, line);
}

http.createServer((req, res) => {
  log(req);
  res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
  res.end('out of scope\n');
}).listen(8080, '0.0.0.0');
