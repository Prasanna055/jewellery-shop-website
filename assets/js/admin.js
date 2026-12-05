(() => {
  const shell = document.querySelector(".au-admin-shell");
  if (!shell) return;

  const coupon = document.querySelector('.au-admin-form input[name="code"]');
  coupon?.addEventListener("input", () => {
    const start = coupon.selectionStart;
    coupon.value = coupon.value.toUpperCase().replace(/[^A-Z0-9_-]/g, "");
    if (start !== null) coupon.setSelectionRange(start, start);
  });

  document.querySelectorAll(".au-admin-inline").forEach((form) => {
    const select = form.querySelector("select");
    const button = form.querySelector('button[type="submit"]');
    if (!select || !button) return;
    select.addEventListener("change", () => {
      form.classList.add("is-dirty");
      button.classList.add("is-calling");
    });
  });

  document.querySelectorAll(".au-admin-form, .au-admin-inline").forEach((form) => {
    form.addEventListener("submit", (event) => {
      if (!form.checkValidity()) return;
      if (form.dataset.submitting === "true") {
        event.preventDefault();
        return;
      }
      form.dataset.submitting = "true";
      const button = form.querySelector('button[type="submit"]');
      if (button) {
        button.disabled = true;
        button.classList.add("is-calling");
      }
    });
  });
})();
