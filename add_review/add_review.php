<?php
$base = '../';
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['reader_name']);
    $book    = $_POST['book_title'];
    $rating  = (int) $_POST['rating'];
    $comment = trim($_POST['comment']);

    $stmt = $conn->prepare(
        "INSERT INTO reviews (reader_name, book_title, rating, comment) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssis", $name, $book, $rating, $comment);
    $stmt->execute();

    header("Location: add_review.php?saved=1");
    exit;
}

$books   = $conn->query("SELECT title FROM books ORDER BY title");
$reviews = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Review</title>
  <link rel="stylesheet" href="<?= $base ?>includes/navbar.css">
  <link rel="stylesheet" href="add_review.css">
</head>
<body>
  <?php include '../includes/navbar.php'; ?>

  <div class="page">
    <h1>Write a Review</h1>

    <?php if (isset($_GET['saved'])): ?>
      <p class="success">Thank you! Your review was saved.</p>
    <?php endif; ?>

    <form id="reviewForm" method="post">
      <input type="text" name="reader_name" id="reader_name" placeholder="Your name">

      <select name="book_title" id="book_title">
        <?php while ($b = $books->fetch_assoc()): ?>
          <option><?= htmlspecialchars($b['title']) ?></option>
        <?php endwhile; ?>
      </select>

      <select name="rating" id="rating">
        <option value="5">5 - Excellent</option>
        <option value="4">4 - Good</option>
        <option value="3">3 - Okay</option>
        <option value="2">2 - Poor</option>
        <option value="1">1 - Bad</option>
      </select>

      <textarea name="comment" id="comment" placeholder="Your comment" rows="4"></textarea>
      <p id="error" class="error"></p>
      <button type="submit">Submit</button>
    </form>

    <h2>Latest Reviews</h2>
    <?php while ($r = $reviews->fetch_assoc()): ?>
      <div class="review">
        <strong><?= htmlspecialchars($r['reader_name']) ?></strong>
        on <em><?= htmlspecialchars($r['book_title']) ?></em>
        (<?= $r['rating'] ?>/5)
        <p><?= htmlspecialchars($r['comment']) ?></p>
      </div>
    <?php endwhile; ?>
  </div>

  <script src="add_review.js"></script>
</body>
</html>