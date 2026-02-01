
const slike = [
  "img/potonika1.jpg",
  "img/potonika2d.jpg",
  "img/potonika3.jpg"
];

let trenutna = 0;
const imgEl = document.querySelector(".image img");


function menjavaSlike() {
  if (!imgEl) return;
  // Fade out
  imgEl.style.transition = "opacity 0.6s";
  imgEl.style.opacity = "0";
  setTimeout(function() {
    trenutna = (trenutna + 1) % slike.length;
    imgEl.src = slike[trenutna];
    // Fade in
    imgEl.style.opacity = "1";
  }, 600);
}

window.addEventListener("DOMContentLoaded", function() {
  setInterval(menjavaSlike, 5000); // Menja vsake 5 sekund
});
