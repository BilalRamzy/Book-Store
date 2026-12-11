<?php
$base = '../';
include '../includes/db.php';
$result = $conn->query("SELECT title, cover FROM books");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Gallery</title>
  <link rel="stylesheet" href="<?= $base ?>includes/navbar.css">
  <link rel="stylesheet" href="gallery.css">
</head>
<body>
  <?php include '../includes/navbar.php'; ?>

  <div class="page">
    <h1>Book Covers Gallery</h1>
    <div class="grid">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="item">
          <img src="../images/<?= htmlspecialchars($row['cover']) ?>"
               alt="<?= htmlspecialchars($row['title']) ?>">
          <span><?= htmlspecialchars($row['title']) ?></span>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <div id="lightbox" class="lightbox">
    <img id="lightboxImg" alt="">
  </div>

  <script src="gallery.js"></script>
</body>
</html>