<?php
$base = '../';
include '../includes/db.php';

$result = $conn->query("SELECT * FROM books ORDER BY category, title");
$groups = [];
while ($row = $result->fetch_assoc()) {
    $groups[$row['category']][] = $row;
}

function slug($text) {
    return strtolower(str_replace(' ', '-', $text));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Categories</title>
  <link rel="stylesheet" href="<?= $base ?>includes/navbar.css">
  <link rel="stylesheet" href="categories.css">
</head>
<body>
  <?php include '../includes/navbar.php'; ?>

  <div class="page" id="top">
    <h1>Book Categories</h1>

    <div class="toc">
      <?php foreach ($groups as $cat => $books): ?>
        <a href="#<?= slug($cat) ?>"><?= htmlspecialchars($cat) ?></a>
      <?php endforeach; ?>
    </div>

    <?php foreach ($groups as $cat => $books): ?>
      <section class="category" id="<?= slug($cat) ?>">
        <h2><?= htmlspecialchars($cat) ?></h2>
        <div class="cards">
          <?php foreach ($books as $b): ?>
            <div class="card">
              <img src="../images/<?= htmlspecialchars($b['cover']) ?>" alt="cover">
              <h3><?= htmlspecialchars($b['title']) ?></h3>
              <p><?= htmlspecialchars($b['author']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
        <a class="back" href="#top">Back to top ↑</a>
      </section>
    <?php endforeach; ?>
  </div>

  <script src="categories.js"></script>
</body>
</html>