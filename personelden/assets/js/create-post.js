// create-post.js

(() => {
  const companyInput = document.getElementById("companyInput");
  const suggestBox = document.getElementById("companySuggest");

  const titleInput = document.getElementById("titleInput");
  const contentInput = document.getElementById("contentInput");
  const titleCount = document.getElementById("titleCount");
  const contentCount = document.getElementById("contentCount");

  // Sayaç
  function updateCounters() {
    if (titleInput && titleCount) titleCount.textContent = titleInput.value.length;
    if (contentInput && contentCount) contentCount.textContent = contentInput.value.length;
  }
  updateCounters();

  if (titleInput) titleInput.addEventListener("input", updateCounters);
  if (contentInput) contentInput.addEventListener("input", updateCounters);

  // Firma öneri
  let timer = null;

  function hideSuggest() {
    if (!suggestBox) return;
    suggestBox.style.display = "none";
    suggestBox.innerHTML = "";
  }

  function showSuggest(items) {
    if (!suggestBox) return;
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


  if (companyInput && suggestBox) {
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
      }, 250);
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
  }
})();

(() => {
  const hideCompanyCheck = document.getElementById("hideCompanyCheck");
  const companyInput = document.getElementById("companyInput");

  if (!hideCompanyCheck || !companyInput) return;

  hideCompanyCheck.addEventListener("change", () => {
    if (hideCompanyCheck.checked) {
      companyInput.value = "Anonim";
      companyInput.setAttribute("readonly", "readonly");
      companyInput.classList.add("is-disabled");
    } else {
      companyInput.value = "";
      companyInput.removeAttribute("readonly");
      companyInput.classList.remove("is-disabled");
    }
  });
})();


(() => {
  const input = document.getElementById("imageInput");
  const progressWrap = document.getElementById("imageProgressWrap");
  const bar = document.getElementById("imageProgressBar");
  const text = document.getElementById("imageProgressText");
  const clearBtn = document.getElementById("imageClearBtn");
  const submitBtn = document.getElementById("submitBtn");
  const hiddenPath = document.getElementById("uploadedImagePath");

  if (!input || !submitBtn) return;

  let uploading = false;

  input.addEventListener("change", () => {
    const file = input.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
      alert("Maksimum 2 MB görsel yükleyebilirsin.");
      input.value = "";
      return;
    }

    progressWrap.style.display = "block";
    bar.style.width = "0%";
    text.textContent = "%0";
    submitBtn.disabled = true;
    uploading = true;

    const formData = new FormData();
    formData.append("image", file);

    const xhr = new XMLHttpRequest();
    xhr.open("POST", window.BASE_URL + "/upload-post-image.php");

    xhr.upload.onprogress = (e) => {
      if (!e.lengthComputable) return;
      const percent = Math.round((e.loaded / e.total) * 100);
      bar.style.width = percent + "%";
      text.textContent = "%" + percent;
    };

    xhr.onload = () => {
      uploading = false;
      submitBtn.disabled = false;

      if (xhr.status !== 200) {
        alert("Görsel yüklenemedi.");
        return;
      }

      const res = JSON.parse(xhr.responseText);
      if (!res.ok) {
        alert(res.error || "Yükleme hatası");
        return;
      }

      hiddenPath.value = res.path;
    };

    xhr.onerror = () => {
      uploading = false;
      submitBtn.disabled = false;
      alert("Bağlantı hatası");
    };

    xhr.send(formData);
  });

  clearBtn.addEventListener("click", () => {
    input.value = "";
    hiddenPath.value = "";
    progressWrap.style.display = "none";
    bar.style.width = "0%";
    text.textContent = "%0";
    submitBtn.disabled = false;
  });
})();
