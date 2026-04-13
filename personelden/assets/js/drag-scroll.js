// drag-scroll.js
// Drag (mouse sürükleme) ile yatay kaydırma + tıklama/drag ayrımı

function enableDragScroll(el) {
  if (!el) return;

  let isDown = false;
  let startX = 0;
  let startY = 0;
  let scrollLeft = 0;

  let moved = false;
  const DRAG_THRESHOLD = 6; // px (bunu 8 de yapabiliriz)

  el.style.cursor = "grab";

  el.addEventListener("mousedown", (e) => {
    // sadece sol click
    if (e.button !== 0) return;

    isDown = true;
    moved = false;

    startX = e.pageX;
    startY = e.pageY;
    scrollLeft = el.scrollLeft;

    el.classList.add("is-dragging");
    el.style.cursor = "grabbing";
  });

  window.addEventListener("mouseup", () => {
    if (!isDown) return;
    isDown = false;

    el.classList.remove("is-dragging");
    el.style.cursor = "grab";

    // mouse bırakınca moved sıfırlansın
    setTimeout(() => {
      moved = false;
    }, 0);
  });

  window.addEventListener("mousemove", (e) => {
    if (!isDown) return;

    const dx = e.pageX - startX;
    const dy = e.pageY - startY;

    // Eğer kullanıcı gerçekten sürüklüyorsa drag aktif olsun
    if (Math.abs(dx) > DRAG_THRESHOLD && Math.abs(dy) < 60) {
      moved = true;
    }

    // Drag değilse scroll yaptırma (tıklama gibi kalsın)
    if (!moved) return;

    e.preventDefault();
    el.scrollLeft = scrollLeft - dx;
  });

  // Drag yapıldıysa link tıklamasını engelle
  el.addEventListener("click", (e) => {
    if (moved) {
      e.preventDefault();
      e.stopPropagation();
    }
  }, true);

  // Linklerde (a) görsel sürüklenmesini engelle
  el.querySelectorAll("a, img").forEach((node) => {
    node.setAttribute("draggable", "false");
  });
}

document.addEventListener("DOMContentLoaded", () => {
  enableDragScroll(document.getElementById("pLatestSlider"));
  enableDragScroll(document.getElementById("pTalkedRow"));
});
