// navbar.js
(() => {
  const burger = document.getElementById("pNavBurger");
  const mobile = document.getElementById("pNavMobile");
  if(!burger || !mobile) return;

  burger.addEventListener("click", () => {
    const isOpen = mobile.style.display === "block";
    mobile.style.display = isOpen ? "none" : "block";
  });
})();
