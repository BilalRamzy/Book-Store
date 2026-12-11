const lightbox = document.getElementById("lightbox");
const lightboxImg = document.getElementById("lightboxImg");

document.querySelectorAll(".item img").forEach(function (img) {
  img.addEventListener("click", function () {
    lightboxImg.src = img.src;
    lightbox.classList.add("open");
  });
});

lightbox.addEventListener("click", function () {
  lightbox.classList.remove("open");
});