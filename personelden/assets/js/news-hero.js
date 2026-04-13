(() => {
  const slides = document.querySelectorAll(".p-newsHero__slide");
  const dots   = document.querySelectorAll(".p-newsHero__dots button");

  if (!slides.length || !dots.length) return;

  let index = 0;
  let timer = null;

  function show(i){
    slides.forEach(s => s.classList.remove("is-active"));
    dots.forEach(d => d.classList.remove("is-active"));

    slides[i].classList.add("is-active");
    dots[i].classList.add("is-active");
    index = i;
  }

  dots.forEach((btn, i) => {
    btn.addEventListener("click", () => {
      stop();
      show(i);
      auto();
    });
  });

  function auto(){
    timer = setInterval(() => {
      let next = index + 1;
      if (next >= slides.length) next = 0;
      show(next);
    }, 5000);
  }

  function stop(){
    if (timer) clearInterval(timer);
  }

  auto();
})();
