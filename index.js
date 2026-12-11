document.getElementById("today").textContent =
  "Today: " + new Date().toLocaleDateString("en-GB", {
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric"
  });

document.querySelectorAll(".book-card").forEach(function (card) {
  card.addEventListener("click", function () {
    window.location.href = "books/books.php";
  });
});