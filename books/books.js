const search = document.getElementById("search");
const rows = document.querySelectorAll("#booksTable tbody tr");

search.addEventListener("input", function () {
  const q = search.value.toLowerCase();
  rows.forEach(function (row) {
    const matches = row.textContent.toLowerCase().includes(q);
    row.style.display = matches ? "" : "none";
  });
});