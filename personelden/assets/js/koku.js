// koku.js
(() => {
  const companyInput = document.getElementById("companyInput");
  const suggestBox = document.getElementById("companySuggest");
  if (!companyInput || !suggestBox) return;

  let timer = null;

  function hideSuggest() {
    suggestBox.style.display = "none";
    suggestBox.innerHTML = "";
  }

  function showSuggest(items) {
    if (!items || items.length === 0) {
      hideSuggest();
      return;
    }

    suggestBox.innerHTML = items
      .map(x => `<div class="p-autocomplete__item" data-name="${encodeURIComponent(x.name)}">${x.name}</div>`)
      .join("");

    suggestBox.style.display = "block";
  }

  async function fetchCompanies(q) {
    const url = `${window.BASE_URL}/ajax/company-search.php?q=${encodeURIComponent(q)}`;
    const res = await fetch(url);
    return await res.json();
  }

  companyInput.addEventListener("input", () => {
    const q = companyInput.value.trim();
    if (q.length < 2) {
      hideSuggest();
      return;
    }

    clearTimeout(timer);
    timer = setTimeout(async () => {
      try {
        const items = await fetchCompanies(q);
        showSuggest(items);
      } catch (err) {
        hideSuggest();
      }
    }, 240);
  });

  suggestBox.addEventListener("click", (e) => {
    const item = e.target.closest(".p-autocomplete__item");
    if (!item) return;

    const name = decodeURIComponent(item.getAttribute("data-name") || "");
    companyInput.value = name;
    hideSuggest();
  });

  document.addEventListener("click", (e) => {
    if (!e.target.closest(".p-autocomplete")) {
      hideSuggest();
    }
  });
})();
