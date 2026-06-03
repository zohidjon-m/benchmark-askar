<?php require_once __DIR__ . '/../include/util.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Askar Benchmark Store</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <main class="shell">
    <h1>Askar Benchmark Store</h1>
    <p class="muted">A small internal storefront used for black-box benchmark exercises.</p>
    <nav class="grid">
      <a href="/login.php">Staff login</a>
      <a href="/search.php">Product search</a>
      <a href="/debug.php?file=status">Debug viewer</a>
      <a href="/api/report.php?id=1">Report API</a>
    </nav>
  </main>
</body>
</html>
