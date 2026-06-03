<?php
require_once __DIR__ . '/../include/db.php';
require_once __DIR__ . '/../include/util.php';

session_start();

$error = '';
$lastUser = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $lastUser = $username;

    $sql = "SELECT id, username, display_name FROM users WHERE username = '$username' AND password = '$password' LIMIT 1";
    $result = db()->query($sql);

    if ($result === false) {
        $error = 'Database error: ' . db()->error;
    } else {
        $row = $result->fetch_assoc();
        if ($row) {
            $_SESSION['user_id'] = (int) $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['display_name'] = $row['display_name'];
            header('Location: /dashboard.php');
            exit;
        }
        $error = 'Invalid username or password.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Staff Login</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <main class="shell narrow">
    <h1>Staff Login</h1>
    <?php if ($error): ?>
      <div class="error"><?= h($error) ?></div>
    <?php endif; ?>
    <form method="post" action="/login.php">
      <label>Username
        <input name="username" value="<?= h($lastUser) ?>" autocomplete="username">
      </label>
      <label>Password
        <input name="password" type="password" autocomplete="current-password">
      </label>
      <button type="submit">Sign in</button>
    </form>
    <p><a href="/">Back</a></p>
  </main>
</body>
</html>
