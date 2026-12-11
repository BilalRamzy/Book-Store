<?php
$base = '../';
include '../includes/db.php';
$result = $conn->query("SELECT * FROM books ORDER BY title");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Books</title>
  <link rel="stylesheet" href="<?= $base ?>includes/navbar.css">
  <link rel="stylesheet" href="books.css">
</head>
<body>
  <?php include '../includes/navbar.php'; ?>

  <div class="page">
    <h1>Our Books</h1>
    <input type="text" id="search" placeholder="Search by title or author...">

    <table id="booksTable">
      <thead>
        <tr>
          <th>Cover</th><th>Title</th><th>Author</th>
          <th>Category</th><th>Year</th><th>Price</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><img src="../images/<?= htmlspecialchars($row['cover']) ?>" alt="cover" width="50"></td>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= htmlspecialchars($row['author']) ?></td>
          <td><?= htmlspecialchars($row['category']) ?></td>
          <td><?= $row['year'] ?></td>
          <td><?= $row['price'] ?> EGP</td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <script src="books.js"></script>
</body>
</html>