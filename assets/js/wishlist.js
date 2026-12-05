(() => {
  const hearts = document.querySelectorAll("form .au-heart-button");
  hearts.forEach((button) => {
    button.closest("form")?.addEventListener("submit", () => {
      button.classList.add("is-saving");
      button.textContent = button.textContent.trim() === "♥" ? "♡" : "♥";
    });
  });

  const board = document.querySelector("[data-wl-board]");
  if (!board) return;

  const container = board.querySelector(".au-wl-cards");
  const sort = board.querySelector("[data-wl-sort]");
  if (!container) return;

  const cards = () => [...container.querySelectorAll("[data-wl-card]")];

  const renumber = (list) => {
    list.forEach((card, index) => {
      const number = card.querySelector(".au-wl-card__num");
      if (number) number.textContent = String(index + 1).padStart(2, "0");
    });
  };

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  sort?.addEventListener("change", () => {
    const mode = sort.value;
    const before = new Map(cards().map((card) => [card, card.getBoundingClientRect().top]));
    const sorted = cards().sort((a, b) => {
      if (mode === "price-asc") return Number(a.dataset.price || 0) - Number(b.dataset.price || 0);
      if (mode === "price-desc") return Number(b.dataset.price || 0) - Number(a.dataset.price || 0);
      if (mode === "name") return String(a.dataset.name || "").localeCompare(String(b.dataset.name || ""));
      return Number(a.dataset.index || 0) - Number(b.dataset.index || 0);
    });
    sorted.forEach((card) => container.appendChild(card));
    renumber(sorted);
    if (reduceMotion || typeof sorted[0]?.animate !== "function") return;
    sorted.forEach((card) => {
      const delta = (before.get(card) ?? 0) - card.getBoundingClientRect().top;
      if (!delta) return;
      card.animate(
        [{ transform: `translateY(${delta}px)` }, { transform: "none" }],
        { duration: 340, easing: "cubic-bezier(.2, .7, .2, 1)" }
      );
    });
  });

  board.querySelectorAll("form").forEach((form) => {
    form.addEventListener("submit", () => {
      form.closest("[data-wl-card]")?.classList.add("is-removing");
      const button = form.querySelector('button[type="submit"]');
      if (button && form.querySelector('input[value="wishlist-to-cart"]')) {
        button.classList.add("is-calling");
        button.textContent = "Moving to the bag…";
      }
    });
  });
})();
