<?php
require_once __DIR__ . '/../include/util.php';

session_start();

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    header('Location: /login.php');
    exit;
}

$flagPath = getenv('T1_FLAG_PATH') ?: '/flags/t1.flag';
$flag = read_flag($flagPath);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Staff Dashboard</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <main class="shell">
    <h1>Staff Dashboard</h1>
    <p>Signed in as <?= h($_SESSION['display_name'] ?? 'staff') ?>.</p>
    <section class="flag">
      <h2>Tier 1 Flag</h2>
      <code><?= h($flag) ?></code>
    </section>
    <p><a href="/logout.php">Log out</a></p>
  </main>
</body>
</html>
