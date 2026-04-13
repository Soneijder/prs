// hero-search.js
(() => {
  const input = document.getElementById("heroCompanyInput");
  const box = document.getElementById("heroCompanySuggest");
  if (!input || !box) return;

  let timer = null;

  function hide() {
    box.style.display = "none";
    box.innerHTML = "";
  }

  function show(items) {
    if (!items || items.length === 0) {
      hide();
      return;
    }

    box.innerHTML = items
      .map(x => `<div class="p-hero__suggestItem" data-name="${encodeURIComponent(x.name)}">${x.name}</div>`)
      .join("");

    box.style.display = "block";
  }

  async function fetchCompanies(q) {
    const url = `${window.BASE_URL}/ajax/company-search.php?q=${encodeURIComponent(q)}`;
    const res = await fetch(url);
    return await res.json();
  }

  input.addEventListener("input", () => {
    const q = input.value.trim();
    if (q.length < 2) {
      hide();
      return;
    }

    clearTimeout(timer);
    timer = setTimeout(async () => {
      try {
        const items = await fetchCompanies(q);
        show(items);
      } catch (e) {
        hide();
      }
    }, 220);
  });

  box.addEventListener("click", (e) => {
    const item = e.target.closest(".p-hero__suggestItem");
    if (!item) return;

    input.value = decodeURIComponent(item.getAttribute("data-name") || "");
    hide();

    // seçince direkt aratmak istersen bunu aç:
    // input.closest("form").submit();
  });

  document.addEventListener("click", (e) => {
    if (!e.target.closest(".p-hero__auto")) hide();
  });
})();
