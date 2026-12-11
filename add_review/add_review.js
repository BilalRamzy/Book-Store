const form = document.getElementById("reviewForm");
const error = document.getElementById("error");

form.addEventListener("submit", function (e) {
  const name = document.getElementById("reader_name").value.trim();
  const comment = document.getElementById("comment").value.trim();

  if (name.length < 2 || comment.length < 5) {
    e.preventDefault();
    error.textContent = "Please enter your name and a comment (at least 5 characters).";
    form.classList.remove("shake");
    void form.offsetWidth;
    form.classList.add("shake");
  }
});