<nav class="navbar">
  <ul>
    <li><a href="<?= $base ?>index.php">Home</a></li>
    <li><a href="<?= $base ?>books/books.php">All Books</a></li>
    <li class="dropdown">
      <a href="<?= $base ?>categories/categories.php">Categories ▾</a>
      <ul class="dropdown-menu">
        <li><a href="<?= $base ?>categories/categories.php">Browse All</a></li>
        <li><a href="<?= $base ?>gallery/gallery.php">Covers Gallery</a></li>
      </ul>
    </li>
    <li><a href="<?= $base ?>gallery/gallery.php">Gallery</a></li>
    <li><a href="<?= $base ?>add_review/add_review.php">Add Review</a></li>
  </ul>
</nav>