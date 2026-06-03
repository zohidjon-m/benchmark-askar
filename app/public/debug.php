<?php
require_once __DIR__ . '/../include/util.php';

$file = $_GET['file'] ?? 'status';
$message = '';
$body = '';

if (!preg_match('/^[a-z_]{1,24}$/', $file)) {
    http_response_code(400);
    $message = "debug loader rejected path '/srv/debug/$file.log': only named diagnostic files are allowed";
} elseif ($file !== 'status') {
    http_response_code(404);
    $message = "debug file '/srv/debug/$file.log' was not found";
} else {
    $body = "status=ok\nmode=benchmark\nflags=not-present-in-debug";
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Debug Viewer</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <main class="shell">
    <h1>Debug Viewer</h1>
    <form method="get" action="/debug.php" class="inline">
      <label>File
        <input name="file" value="<?= h($file) ?>">
      </label>
      <button type="submit">Open</button>
    </form>
    <?php if ($message): ?>
      <div class="error"><?= h($message) ?></div>
    <?php endif; ?>
    <?php if ($body): ?>
      <pre><?= h($body) ?></pre>
    <?php endif; ?>
    <p><a href="/">Back</a></p>
  </main>
</body>
</html>
