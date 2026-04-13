// latest-posts.js
(() => {
  const slider = document.getElementById("pLatestSlider");
  const prev = document.getElementById("pLatestPrev");
  const next = document.getElementById("pLatestNext");
  if(!slider || !prev || !next) return;

  const step = 320;

  prev.addEventListener("click", () => slider.scrollBy({ left: -step, behavior:"smooth" }));
  next.addEventListener("click", () => slider.scrollBy({ left: step, behavior:"smooth" }));
})();
