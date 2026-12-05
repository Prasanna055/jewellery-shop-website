(() => {
  const form = document.querySelector(".au-tray-list");
  if (!form) return;

  const money = (value) =>
    "₹" + new Intl.NumberFormat("en-IN", { maximumFractionDigits: 0 }).format(Math.round(value));

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const pulse = (element) => {
    if (!element || reduceMotion) return;
    element.classList.remove("is-pulsing");
    void element.offsetWidth;
    element.classList.add("is-pulsing");
  };

  const updateButton = form.querySelector("[data-cart-update]");
  const summarySubtotal = document.querySelector("[data-cart-subtotal]");
  const summaryTotal = document.querySelector("[data-cart-total]");
  const items = [...form.querySelectorAll("[data-tray-item]")];
  let timer = null;
  let submitting = false;

  let primed = false;
  const recalc = () => {
    let subtotal = 0;
    items.forEach((item) => {
      const input = item.querySelector('input[name^="qty["]');
      if (!input) return;
      const price = Number(item.dataset.price || 0);
      const qty = Math.max(0, Number(input.value || 0));
      subtotal += price * qty;
      const line = item.querySelector("[data-line-total]");
      if (line) {
        line.textContent = money(price * qty);
        if (primed) pulse(line);
      }
    });
    if (summarySubtotal) summarySubtotal.textContent = money(subtotal);
    if (summaryTotal) {
      summaryTotal.textContent = money(subtotal);
      if (primed) pulse(summaryTotal);
    }
    primed = true;
  };

  const scheduleUpdate = () => {
    if (!updateButton || typeof form.requestSubmit !== "function") return;
    updateButton.classList.add("is-calling");
    updateButton.textContent = "Updating the tray…";
    window.clearTimeout(timer);
    timer = window.setTimeout(() => {
      submitting = true;
      form.requestSubmit(updateButton);
    }, 700);
  };

  const clamp = (input) => {
    const min = Number(input.min || 0);
    const max = Number(input.max || 99);
    let value = Number(input.value || 0);
    if (!Number.isFinite(value) || value < min) value = Math.max(1, min);
    if (value > max) value = max;
    input.value = String(value);
  };

  form.querySelectorAll("[data-stepper]").forEach((stepper) => {
    const input = stepper.querySelector("input");
    if (!input) return;
    stepper.querySelectorAll("[data-step]").forEach((button) => {
      button.addEventListener("click", () => {
        const step = Number(button.dataset.step || 0);
        input.value = String(Number(input.value || 0) + step);
        clamp(input);
        recalc();
        scheduleUpdate();
      });
    });
    input.addEventListener("change", () => {
      clamp(input);
      recalc();
      scheduleUpdate();
    });
    input.addEventListener("input", recalc);
  });

  form.querySelectorAll('button[type="submit"][form^="remove-"]').forEach((button) => {
    button.addEventListener("click", () => {
      button.closest("[data-tray-item]")?.classList.add("is-removing");
    });
  });

  form.addEventListener("submit", () => {
    if (submitting) return;
    submitting = true;
    if (updateButton) {
      updateButton.classList.add("is-calling");
      updateButton.textContent = "Updating the tray…";
    }
  });

  recalc();
})();
