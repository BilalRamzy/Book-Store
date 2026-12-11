<?php
$base = '';
include 'includes/db.php';
$featured = $conn->query("SELECT * FROM books LIMIT 3");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bookstore - Home</title>
  <link rel="stylesheet" href="includes/navbar.css">
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <header class="hero">
    <div class="hero-content">
      <h1>Welcome to Al-Manara Bookstore</h1>
      <p>Discover curated books, explore diverse categories, and share your reviews with fellow readers.</p>
      <p id="today" class="date-badge"></p>
      <div class="hero-buttons">
        <a href="books/books.php" class="btn primary">Explore Books</a>
        <a href="add_review/add_review.php" class="btn secondary">Write a Review</a>
      </div>
    </div>
  </header>

  <main class="container">
    <h2>Featured Books</h2>
    <div class="featured-grid">
      <?php while ($book = $featured->fetch_assoc()): ?>
        <div class="book-card">
          <img src="images/<?= htmlspecialchars($book['cover']) ?>" alt="<?= htmlspecialchars($book['title']) ?>">
          <h3><?= htmlspecialchars($book['title']) ?></h3>
          <p class="author">By <?= htmlspecialchars($book['author']) ?></p>
          <span class="price"><?= $book['price'] ?> EGP</span>
        </div>
      <?php endwhile; ?>
    </div>
  </main>

  <footer class="footer">
    <p>&copy; <?= date('Y') ?> Bookstore Project. All rights reserved.</p>
  </footer>

  <script src="index.js"></script>
</body>
</html>