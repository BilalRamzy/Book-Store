document.querySelectorAll(".toc a").forEach(function (link) {
  link.addEventListener("click", function () {
    const target = document.querySelector(link.getAttribute("href"));
    target.classList.remove("active");
    void target.offsetWidth;
    target.classList.add("active");
  });
});
