// post-view.js
(() => {


  const reportBtn = document.getElementById("reportBtn");

  const form = document.getElementById("commentForm");
  const input = document.getElementById("commentInput");
  const count = document.getElementById("commentCount");
  const list = document.getElementById("commentList");

  // yorum sayaç
  if (input && count) {
    const update = () => (count.textContent = input.value.length);
    input.addEventListener("input", update);
    update();
  }

  // +1 destekle
  

  // bildir
  if (reportBtn) {
    reportBtn.addEventListener("click", async () => {
      const postId = reportBtn.dataset.postId;

      const reason = prompt("Bildir sebebi yaz (ör: Hakaret / Kişisel bilgi / Spam):");
      if (!reason) return;

      try {
        const res = await fetch(`${window.BASE_URL}/ajax/report-post.php`, {
          method: "POST",
          headers: {"Content-Type":"application/x-www-form-urlencoded"},
          body: new URLSearchParams({ post_id: postId, reason })
        });

        const data = await res.json();
        if (!data.ok) {
          alert(data.error || "Bir hata oluştu.");
          return;
        }

        alert(data.message || "Bildirimin alındı.");
      } catch (e) {
        alert("Bağlantı hatası.");
      }
    });
  }

  // yorum ekle (AJAX)
  if (form && input && list) {
    form.addEventListener("submit", async (e) => {
      e.preventDefault();

      const postId = form.querySelector('input[name="post_id"]').value;
      const content = input.value.trim();
      if (!content) return;

      try {
        const res = await fetch(`${window.BASE_URL}/ajax/add-comment.php`, {
          method: "POST",
          headers: {"Content-Type":"application/x-www-form-urlencoded"},
          body: new URLSearchParams({ post_id: postId, content })
        });

        const data = await res.json();
        if (!data.ok) {
          alert(data.error || "Yorum eklenemedi.");
          return;
        }

        // yeni yorum kartı ekle
        const el = document.createElement("div");
        el.className = "p-commentCard";
        el.innerHTML = `
          <div class="p-commentCard__top">
            <div class="p-commentCard__user">${data.comment.user_name}</div>
            <div class="p-commentCard__time">Az önce</div>
          </div>
          <div class="p-commentCard__text"></div>
        `;
        el.querySelector(".p-commentCard__text").textContent = data.comment.content;

        // en üste ekle
        const empty = list.querySelector(".p-commentEmpty");
        if (empty) empty.remove();

        list.prepend(el);

        // temizle
        input.value = "";
        if (count) count.textContent = "0";
      } catch (e2) {
        alert("Bağlantı hatası.");
      }
    });
  }
})();

const supportBtn = document.querySelector(".p-supportBtn");
if (supportBtn) {
  supportBtn.addEventListener("click", async () => {
    if (supportBtn.disabled) return;

    const postId = supportBtn.dataset.postId;

    const res = await fetch(`${window.BASE_URL}/ajax/support-post.php`, {
      method: "POST",
      headers: {"Content-Type":"application/x-www-form-urlencoded"},
      body: new URLSearchParams({ post_id: postId })
    });

    const data = await res.json();
    if (data.ok) {
      supportBtn.disabled = true;
      supportBtn.classList.add("is-disabled");
      document.querySelector(".p-supportText").innerHTML =
        `<b>${data.count}</b> kişi destekliyor!`;
    }
  });
}
