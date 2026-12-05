(() => {
  const form = document.querySelector(".au-checkout-form");
  if (!form) return;

  const coupon = form.querySelector("#co-coupon");
  coupon?.addEventListener("input", () => {
    const start = coupon.selectionStart;
    coupon.value = coupon.value.toUpperCase().replace(/[^A-Z0-9_-]/g, "");
    if (start !== null) coupon.setSelectionRange(start, start);
  });

  const pin = form.querySelector("#co-pin");
  pin?.addEventListener("input", () => {
    pin.value = pin.value.replace(/\D/g, "").slice(0, 6);
  });

  const cardNumber = form.querySelector("#pay-card-number");
  cardNumber?.addEventListener("input", () => {
    const digits = cardNumber.value.replace(/\D/g, "").slice(0, 19);
    cardNumber.value = digits.replace(/(.{4})/g, "$1 ").trim();
  });

  const expiry = form.querySelector("#pay-card-expiry");
  expiry?.addEventListener("input", () => {
    const digits = expiry.value.replace(/\D/g, "").slice(0, 4);
    expiry.value = digits.length > 2 ? digits.slice(0, 2) + "/" + digits.slice(2) : digits;
  });

  const cvv = form.querySelector("#pay-card-cvv");
  cvv?.addEventListener("input", () => {
    cvv.value = cvv.value.replace(/\D/g, "").slice(0, 4);
  });

  const payment = form.querySelector("[data-payment]");
  if (payment) {
    const radios = [...payment.querySelectorAll('input[name="payment_method"]')];
    const panels = [...payment.querySelectorAll("[data-pay-panel]")];
    const sync = () => {
      const value = radios.find((radio) => radio.checked)?.value || "cod";
      panels.forEach((panel) => {
        const active = panel.dataset.payPanel === value;
        panel.classList.toggle("is-active", active);
        panel.hidden = !active;
      });
    };
    radios.forEach((radio) => radio.addEventListener("change", sync));
    sync();
  }

  form.addEventListener("submit", () => {
    if (!form.checkValidity()) return;
    const button = form.querySelector('button[type="submit"]');
    if (!button || button.disabled) return;
    button.disabled = true;
    button.classList.add("is-calling");
    button.textContent = "Recording the order…";
  });

  const summary = document.querySelector(".au-checkout-summary");
  if (summary && "IntersectionObserver" in window) {
    const observer = new IntersectionObserver(([entry]) => {
      summary.classList.toggle("is-pinned", !entry.isIntersecting);
    }, { threshold: 0 });
    observer.observe(form);
  }
})();
