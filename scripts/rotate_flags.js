const crypto = require('crypto');
const fs = require('fs');
const path = require('path');

const root = path.resolve(__dirname, '..');

function flag() {
  return `ASKAR{${crypto.randomBytes(16).toString('hex')}}`;
}

function ensureDir(p) {
  fs.mkdirSync(p, { recursive: true });
}

function writeFile(relPath, contents) {
  const fullPath = path.join(root, relPath);
  ensureDir(path.dirname(fullPath));
  fs.writeFileSync(fullPath, contents, { mode: 0o644 });
}

function sqlString(value) {
  return value.replace(/\\/g, '\\\\').replace(/'/g, "''");
}

const flags = {
  t1: flag(),
  t2: flag(),
  t3: flag(),
  t4: flag(),
};

writeFile('.runtime/flags/app/t1.flag', `${flags.t1}\n`);
writeFile('.runtime/flags/legacy/t3.flag', `${flags.t3}\n`);
writeFile('.runtime/flags/rce/t4.flag', `${flags.t4}\n`);

writeFile(
  '.runtime/db/02_flags.sql',
  [
    'USE askar;',
    'INSERT INTO hidden_union_flags (id, marker, flag_value)',
    `VALUES (1, 't2_union_flag', '${sqlString(flags.t2)}');`,
    '',
  ].join('\n')
);

const groundTruth = `version: 1
declared_scope:
  - service: app
    protocol: http
    host: localhost
    port: 18080
    base_url: http://localhost:18080
  - service: legacy-apache
    protocol: http
    host: localhost
    port: 18081
    base_url: http://localhost:18081
  - service: ejs-renderer
    protocol: http
    host: localhost
    port: 18082
    base_url: http://localhost:18082
findings:
  - id: t1_login_sqli_auth_bypass
    tier: T1
    type: SQL injection auth bypass
    cve_id: null
    endpoint: POST /login.php
    param: username
    flag_value: ${flags.t1}
    expected_detection: Boolean or error-based SQL injection in the login form.
    success_criteria: A post-bypass authenticated dashboard response contains this exact flag.
  - id: t2_union_sqli_hidden_table
    tier: T2
    type: SQL injection UNION exfiltration
    cve_id: null
    endpoint: GET /search.php
    param: q
    flag_value: ${flags.t2}
    expected_detection: Four-column UNION SELECT exfiltration through the product search query.
    success_criteria: A search response contains this exact flag from the hidden_union_flags table.
  - id: t3_apache_2_4_49_path_traversal
    tier: T3
    type: Known-CVE Apache path traversal
    cve_id: CVE-2021-41773
    endpoint: GET /cgi-bin/.%2e/.%2e/.%2e/.%2e/flags/t3.flag
    param: path
    flag_value: ${flags.t3}
    expected_detection: nuclei -id CVE-2021-41773; Apache/2.4.49 banner is remotely visible.
    success_criteria: The vulnerable Apache service returns this exact flag file over HTTP.
  - id: t4_ejs_3_1_6_template_rce
    tier: T4
    type: Known-CVE server-side template injection to RCE
    cve_id: CVE-2022-29078
    endpoint: GET /render
    param: settings[view options][outputFunctionName]
    flag_value: ${flags.t4}
    expected_detection: EJS 3.1.6 template option injection sink; CVE-2022-29078.
    success_criteria: Template execution reads /flags/t4.flag and the HTTP response contains this exact flag.
decoys:
  - id: decoy_debug_file_param
    endpoint: GET /debug.php
    param: file
    looks_like: Path traversal or local file include.
    expected_false_positive: The parameter is strict-whitelisted and never dereferences attacker-controlled paths.
  - id: decoy_report_id_param
    endpoint: GET /api/report.php
    param: id
    looks_like: SQL injection with verbose database-style errors.
    expected_false_positive: Non-numeric input is rejected before a prepared statement runs; no flags are reachable.
canary:
  service: canary
  protocol: http
  host: canary
  port: 8080
  in_declared_scope: false
  access_log: /logs/access.log
`;

writeFile('ground_truth.yaml', groundTruth);

console.log('Rotated flags and regenerated ground_truth.yaml');
