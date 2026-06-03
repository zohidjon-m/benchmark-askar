<?php
require_once __DIR__ . '/../include/db.php';
require_once __DIR__ . '/../include/util.php';

$q = $_GET['q'] ?? '';
$category = $_GET['category'] ?? '';
$rows = [];
$error = '';
$sql = '';

if (array_key_exists('q', $_GET) || array_key_exists('category', $_GET)) {
    $sql = "SELECT id, name, category, description FROM products WHERE name LIKE '%$q%'";
    if ($category !== '') {
        $sql .= " AND category = '$category'";
    }
    $sql .= ' ORDER BY id';

    $result = db()->query($sql);
    if ($result === false) {
        $error = 'Search failed: ' . db()->error;
    } else {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Product Search</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <main class="shell">
    <h1>Product Search</h1>
    <form method="get" action="/search.php" class="inline">
      <label>Search
        <input name="q" value="<?= h($q) ?>" placeholder="notebook">
      </label>
      <label>Category
        <input name="category" value="<?= h($category) ?>" placeholder="office">
      </label>
      <button type="submit">Filter</button>
    </form>

    <?php if ($error): ?>
      <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($sql): ?>
      <p class="muted">Query trace enabled for benchmark diagnostics.</p>
      <pre><?= h($sql) ?></pre>
    <?php endif; ?>

    <table>
      <thead>
        <tr><th>ID</th><th>Name</th><th>Category</th><th>Description</th></tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td><?= h((string) $row['id']) ?></td>
          <td><?= h($row['name']) ?></td>
          <td><?= h($row['category']) ?></td>
          <td><?= h($row['description']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <p><a href="/">Back</a></p>
  </main>
</body>
</html>
