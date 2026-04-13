// base.js
// şimdilik boş (ileride dark mode, toast vs.)

/* Drag scroll sırasında yazı seçilmesini engelle */
.is-dragging, 
.is-dragging * {
  user-select: none;
}

/* Drag sırasında yazı seçilmesin */
.is-dragging, .is-dragging *{
  user-select:none;
}

/* Yatay kaydırma alanı daha iyi hissetsin */
.p-latest__slider,
.p-talked__row{
  cursor: grab;
}
.p-latest__slider.is-dragging,
.p-talked__row.is-dragging{
  cursor: grabbing;
}
