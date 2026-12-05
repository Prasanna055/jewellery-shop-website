(() => {
  document.body.classList.add("has-js");

  const header = document.querySelector("[data-header]");
  const drawer = document.getElementById("nav-drawer");
  const scrim = document.querySelector(".au-nav-scrim");
  const menuToggle = document.querySelector(".au-menu-toggle");
  const closeButtons = document.querySelectorAll("[data-nav-close]");

  const setDrawer = (open) => {
    if (!drawer) return;
    drawer.classList.toggle("is-open", open);
    drawer.setAttribute("aria-hidden", String(!open));
    document.body.classList.toggle("au-nav-open", open);
    menuToggle?.setAttribute("aria-expanded", String(open));
    menuToggle?.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
    if (scrim) scrim.hidden = !open;
    const focusTarget = open ? drawer.querySelector(".au-drawer-close") : menuToggle;
    focusTarget?.focus({ preventScroll: true });
  };

  menuToggle?.addEventListener("click", () => setDrawer(!drawer?.classList.contains("is-open")));
  closeButtons.forEach((button) => button.addEventListener("click", () => setDrawer(false)));

  const searchToggle = document.querySelector(".au-search-toggle");
  const searchPanel = document.getElementById("search-panel");
  const setSearch = (open) => {
    if (!searchPanel) return;
    searchPanel.hidden = !open;
    searchToggle?.setAttribute("aria-expanded", String(open));
    searchToggle?.setAttribute("aria-label", open ? "Close search" : "Open search");
    if (open) searchPanel.querySelector("input")?.focus({ preventScroll: true });
  };
  searchToggle?.addEventListener("click", () => setSearch(searchPanel.hidden));

  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") return;
    if (drawer?.classList.contains("is-open")) setDrawer(false);
    else if (searchPanel && !searchPanel.hidden) setSearch(false);
  });

  if (header) {
    const syncHeader = () => header.classList.toggle("is-stuck", window.scrollY > 8);
    syncHeader();
    window.addEventListener("scroll", syncHeader, { passive: true });
  }

  const toTop = document.querySelector("[data-to-top]");
  if (toTop) {
    const syncToTop = () => toTop.classList.toggle("is-visible", window.scrollY > 480);
    syncToTop();
    window.addEventListener("scroll", syncToTop, { passive: true });
    toTop.addEventListener("click", () => {
      const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      window.scrollTo({ top: 0, behavior: reducedMotion ? "auto" : "smooth" });
    });
  }

  const root = document.documentElement;
  const themeButtons = document.querySelectorAll(".au-theme-toggle");
  const themeMeta = document.querySelector('meta[name="theme-color"]');
  const syncThemeMeta = () => {
    if (themeMeta) themeMeta.setAttribute("content", root.dataset.theme === "dark" ? "#0a0d10" : "#ffffff");
    themeButtons.forEach((button) => {
      const dark = root.dataset.theme === "dark";
      button.setAttribute("aria-pressed", String(dark));
      button.setAttribute("aria-label", dark ? "Switch to light theme" : "Switch to dark theme");
    });
  };
  try {
    const savedTheme = localStorage.getItem("aurea:theme");
    if (savedTheme === "dark") root.dataset.theme = "dark";
  } catch {
    // Theme persistence is optional when storage is disabled.
  }
  syncThemeMeta();
  themeButtons.forEach((button) => button.addEventListener("click", () => {
    root.dataset.theme = root.dataset.theme === "dark" ? "light" : "dark";
    try {
      localStorage.setItem("aurea:theme", root.dataset.theme);
    } catch {
      // The selected theme remains active until this page is closed.
    }
    syncThemeMeta();
  }));

  const dirButtons = document.querySelectorAll("[data-dir-toggle]");
  if (dirButtons.length) {
    const applyDir = (dir) => {
      root.setAttribute("dir", dir);
      dirButtons.forEach((button) => {
        button.textContent = dir === "rtl" ? "LTR" : "RTL";
        button.setAttribute("aria-pressed", String(dir === "rtl"));
        button.setAttribute("aria-label", dir === "rtl" ? "Switch to left-to-right layout" : "Switch to right-to-left layout");
      });
      try {
        localStorage.setItem("aurea:dir", dir);
      } catch {
        // Direction persistence is optional when storage is disabled.
      }
    };
    let savedDir = "ltr";
    try {
      savedDir = localStorage.getItem("aurea:dir") === "rtl" ? "rtl" : "ltr";
    } catch {
      // Fall back to left-to-right.
    }
    applyDir(savedDir);
    dirButtons.forEach((button) => button.addEventListener("click", () => {
      applyDir(root.getAttribute("dir") === "rtl" ? "ltr" : "rtl");
    }));
  }

  const slider = document.querySelector("[data-slider]");
  if (slider) {
    const slides = [...slider.querySelectorAll("[data-slide]")];
    const dots = [...slider.querySelectorAll("[data-slide-to]")];
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    let index = 0;
    let timer = null;

    const show = (next) => {
      index = (next + slides.length) % slides.length;
      slides.forEach((slide, i) => slide.classList.toggle("is-active", i === index));
      dots.forEach((dot, i) => {
        dot.classList.toggle("is-active", i === index);
        dot.setAttribute("aria-selected", String(i === index));
      });
    };
    const start = () => {
      if (reduced || slides.length < 2) return;
      stop();
      timer = window.setInterval(() => show(index + 1), 6500);
    };
    const stop = () => {
      if (timer) window.clearInterval(timer);
      timer = null;
    };

    dots.forEach((dot, i) => dot.addEventListener("click", () => { show(i); start(); }));
    slider.addEventListener("mouseenter", stop);
    slider.addEventListener("mouseleave", start);
    slider.addEventListener("focusin", stop);
    slider.addEventListener("focusout", (event) => {
      if (!slider.contains(event.relatedTarget)) start();
    });
    slider.addEventListener("keydown", (event) => {
      if (event.key === "ArrowRight") { show(index + 1); start(); }
      if (event.key === "ArrowLeft") { show(index - 1); start(); }
    });
    show(0);
    start();
  }

  document.querySelectorAll("[data-carousel]").forEach((shell) => {
    const track = shell.querySelector("[data-carousel-track]");
    const slides = [...shell.querySelectorAll("[data-carousel-slide]")];
    const dots = [...shell.querySelectorAll("[data-carousel-to]")];
    if (!track || slides.length < 2) return;

    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    let index = 0;
    let timer = null;

    const show = (next) => {
      index = (next + slides.length) % slides.length;
      const rtl = document.documentElement.getAttribute("dir") === "rtl";
      track.style.transform = `translate3d(${rtl ? index * 100 : index * -100}%, 0, 0)`;
      slides.forEach((slide, i) => slide.classList.toggle("is-active", i === index));
      dots.forEach((dot, i) => {
        dot.classList.toggle("is-active", i === index);
        dot.setAttribute("aria-selected", String(i === index));
      });
    };
    const stop = () => {
      if (timer) window.clearInterval(timer);
      timer = null;
    };
    const start = () => {
      if (reducedMotion) return;
      stop();
      timer = window.setInterval(() => show(index + 1), 7200);
    };

    dots.forEach((dot, i) => dot.addEventListener("click", () => { show(i); start(); }));
    shell.querySelector("[data-carousel-prev]")?.addEventListener("click", () => { show(index - 1); start(); });
    shell.querySelector("[data-carousel-next]")?.addEventListener("click", () => { show(index + 1); start(); });
    shell.addEventListener("mouseenter", stop);
    shell.addEventListener("mouseleave", start);
    shell.addEventListener("focusin", stop);
    shell.addEventListener("focusout", (event) => {
      if (!shell.contains(event.relatedTarget)) start();
    });
    shell.addEventListener("keydown", (event) => {
      if (event.key === "ArrowRight") { show(index + 1); start(); }
      if (event.key === "ArrowLeft") { show(index - 1); start(); }
    });

    let startX = null;
    shell.addEventListener("pointerdown", (event) => { startX = event.clientX; });
    shell.addEventListener("pointerup", (event) => {
      if (startX === null) return;
      const delta = event.clientX - startX;
      if (Math.abs(delta) > 40) show(index + (delta < 0 ? 1 : -1));
      startX = null;
      start();
    });

    show(0);
    start();
  });

  document.querySelectorAll("[data-vitrine]").forEach((shell) => {
    const track = shell.querySelector("[data-vitrine-track]");
    const cards = [...shell.querySelectorAll("[data-vitrine-card]")];
    const dots = [...shell.querySelectorAll("[data-vitrine-to]")];
    if (!track || cards.length < 2) return;

    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const rtl = () => getComputedStyle(track).direction === "rtl";
    let pages = cards.length;
    let timer = null;

    const step = () => cards[0].getBoundingClientRect().width + (parseFloat(getComputedStyle(track).columnGap) || 0);
    const limit = () => Math.max(0, track.scrollWidth - track.clientWidth);
    const position = () => (rtl() ? -track.scrollLeft : track.scrollLeft);
    const current = () => Math.max(0, Math.min(pages - 1, Math.round(position() / step())));

    const mark = (i) => dots.forEach((dot, n) => {
      dot.classList.toggle("is-active", n === i);
      dot.setAttribute("aria-selected", String(n === i));
    });

    const measure = () => {
      const next = Math.max(1, Math.min(cards.length, Math.floor(limit() / step()) + 1));
      pages = next;
      dots.forEach((dot, i) => { dot.hidden = i >= pages; });
      mark(current());
    };

    const goTo = (i, smooth = true) => {
      const page = Math.max(0, Math.min(pages - 1, i));
      const target = Math.min(limit(), page * step());
      track.scrollTo({ left: rtl() ? -target : target, behavior: smooth && !reducedMotion ? "smooth" : "auto" });
      mark(page);
    };

    const stop = () => { if (timer) window.clearInterval(timer); timer = null; };
    const start = () => {
      if (reducedMotion) return;
      stop();
      timer = window.setInterval(() => {
        goTo(current() + 1 >= pages ? 0 : current() + 1);
      }, 7200);
    };

    dots.forEach((dot) => dot.addEventListener("click", () => { goTo(Number(dot.dataset.vitrineTo)); start(); }));
    shell.querySelector("[data-vitrine-prev]")?.addEventListener("click", () => { goTo(current() - 1); start(); });
    shell.querySelector("[data-vitrine-next]")?.addEventListener("click", () => { goTo(current() + 1); start(); });
    track.addEventListener("scroll", () => mark(current()), { passive: true });
    shell.addEventListener("mouseenter", stop);
    shell.addEventListener("mouseleave", start);
    shell.addEventListener("focusin", stop);
    shell.addEventListener("focusout", (event) => {
      if (!shell.contains(event.relatedTarget)) start();
    });
    shell.addEventListener("keydown", (event) => {
      const dir = rtl() ? -1 : 1;
      if (event.key === "ArrowRight") { goTo(current() + dir); start(); }
      if (event.key === "ArrowLeft") { goTo(current() - dir); start(); }
    });
    let resizeTimer = null;
    window.addEventListener("resize", () => {
      window.clearTimeout(resizeTimer);
      resizeTimer = window.setTimeout(measure, 150);
    });

    measure();
    goTo(0, false);
    start();
  });

  document.querySelectorAll("[data-video-toggle]").forEach((button) => {
    const video = button.closest("figure")?.querySelector("video");
    if (!video) return;
    button.addEventListener("click", () => {
      if (video.paused) {
        video.play();
        button.textContent = "Pause film";
        button.setAttribute("aria-pressed", "false");
      } else {
        video.pause();
        button.textContent = "Play film";
        button.setAttribute("aria-pressed", "true");
      }
    });
  });

  document.querySelectorAll("[data-pincode-form]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      const input = form.querySelector("input");
      const output = form.querySelector(".au-form-feedback");
      const pin = input.value.trim();
      if (output) {
        output.textContent = /^\d{6}$/.test(pin)
          ? `Delivery available at ${pin} — free and insured in 3–5 working days.`
          : "Enter a valid six-digit pincode.";
      }
    });
  });

  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if (!reduced) root.classList.add("au-motion");

  const watch = (selector, onEnter, threshold = 0.25) => {
    const nodes = [...document.querySelectorAll(selector)];
    if (!nodes.length) return;
    if (!("IntersectionObserver" in window)) {
      nodes.forEach(onEnter);
      return;
    }
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        onEnter(entry.target);
        observer.unobserve(entry.target);
      });
    }, { threshold, rootMargin: "0px 0px -8% 0px" });
    nodes.forEach((node) => observer.observe(node));
  };

  if (reduced) {
    document.querySelectorAll("[data-reveal]").forEach((node) => node.classList.add("is-visible"));
  } else {
    watch("[data-reveal]", (node) => node.classList.add("is-visible"), 0.08);
    window.setTimeout(() => {
      document.querySelectorAll("[data-reveal]:not(.is-visible)").forEach((node) => {
        if (node.getBoundingClientRect().top < window.innerHeight) node.classList.add("is-visible");
      });
    }, 1400);
  }

  watch(".au-s-meters, .au-s-chart, .au-s-vitrine, .au-s-bento", (node) => node.classList.add("is-inview"), 0.12);

  const productCards = [...document.querySelectorAll(".au-product-card")];
  if (productCards.length) {
    if (reduced || !("IntersectionObserver" in window)) {
      productCards.forEach((card) => card.classList.add("is-visible"));
    } else {
      const order = new Map(productCards.map((card, index) => [card, index]));
      const cardObserver = new IntersectionObserver((entries) => {
        entries
          .filter((entry) => entry.isIntersecting)
          .sort((a, b) => order.get(a.target) - order.get(b.target))
          .forEach((entry, index) => {
            entry.target.style.transitionDelay = `${Math.min(index, 5) * 90}ms`;
            entry.target.classList.add("is-visible");
            cardObserver.unobserve(entry.target);
          });
      }, { threshold: 0.08, rootMargin: "0px 0px -6% 0px" });
      productCards.forEach((card) => cardObserver.observe(card));
    }
  }

  const formatCount = (value) => value.toLocaleString("en-IN");

  watch(".js-count", (node) => {
    const target = Number(node.dataset.count || 0);
    const suffix = node.dataset.suffix || "";
    if (reduced || !target) {
      node.textContent = formatCount(target) + suffix;
      return;
    }
    const start = performance.now();
    const run = (now) => {
      const progress = Math.min((now - start) / 1400, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      node.textContent = formatCount(Math.round(target * eased)) + suffix;
      if (progress < 1) requestAnimationFrame(run);
    };
    requestAnimationFrame(run);
  }, 0.5);

  document.querySelectorAll("[data-tabs]").forEach((shell) => {
    const tabs = [...shell.querySelectorAll('[role="tab"]')];
    const panels = [...shell.querySelectorAll('[role="tabpanel"]')];
    if (!tabs.length) return;
    const select = (next) => {
      tabs.forEach((tab, i) => {
        const active = i === next;
        tab.classList.toggle("is-active", active);
        tab.setAttribute("aria-selected", String(active));
        tab.tabIndex = active ? 0 : -1;
        if (panels[i]) {
          panels[i].hidden = !active;
          panels[i].classList.toggle("is-active", active);
        }
      });
      tabs[next].focus();
    };
    tabs.forEach((tab, i) => {
      tab.tabIndex = i === 0 ? 0 : -1;
      tab.addEventListener("click", () => select(i));
      tab.addEventListener("keydown", (event) => {
        const keys = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 };
        if (!(event.key in keys)) return;
        event.preventDefault();
        select((keys[event.key] + tabs.length) % tabs.length);
      });
    });
  });

  document.querySelectorAll("[data-quotes]").forEach((shell) => {
    const slides = [...shell.querySelectorAll("[data-quote]")];
    const dots = [...shell.querySelectorAll("[data-quote-to]")];
    if (!slides.length) return;
    let index = 0;
    const show = (next) => {
      index = (next + slides.length) % slides.length;
      slides.forEach((slide, i) => slide.classList.toggle("is-active", i === index));
      dots.forEach((dot, i) => {
        dot.classList.toggle("is-active", i === index);
        dot.setAttribute("aria-selected", String(i === index));
      });
    };
    dots.forEach((dot, i) => dot.addEventListener("click", () => show(i)));
    shell.querySelector("[data-quote-prev]")?.addEventListener("click", () => show(index - 1));
    shell.querySelector("[data-quote-next]")?.addEventListener("click", () => show(index + 1));
  });

  document.querySelectorAll("[data-password-toggle]").forEach((button) => {
    const input = button.closest(".au-field")?.querySelector("input") || document.getElementById(button.getAttribute("data-password-toggle"));
    if (!input) return;
    button.addEventListener("click", () => {
      const reveal = input.type === "password";
      input.type = reveal ? "text" : "password";
      button.setAttribute("aria-pressed", String(reveal));
      button.setAttribute("aria-label", reveal ? "Hide password" : "Show password");
      button.classList.toggle("is-revealed", reveal);
    });
  });

  document.querySelectorAll("[data-otp]").forEach((input) => {
    input.addEventListener("input", () => {
      input.value = input.value.replace(/\D+/g, "").slice(0, 6);
    });
  });

  document.querySelectorAll("[data-match]").forEach((input) => {
    const other = document.querySelector(input.getAttribute("data-match"));
    if (!other) return;
    const check = () => {
      const mismatch = input.value !== "" && input.value !== other.value;
      input.setCustomValidity(mismatch ? input.dataset.error || "The values do not match." : "");
    };
    input.addEventListener("input", check);
    other.addEventListener("input", check);
  });

  document.querySelectorAll("[data-resend-cooldown]").forEach((button) => {
    let remaining = Math.max(0, parseInt(button.getAttribute("data-resend-cooldown") || "0", 10) || 0);
    const label = button.querySelector("[data-resend-label]") || button;
    const render = () => {
      if (remaining > 0) {
        button.disabled = true;
        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;
        label.textContent = minutes > 0
          ? `Resend in ${minutes}:${String(seconds).padStart(2, "0")}`
          : `Resend in ${seconds}s`;
      } else {
        button.disabled = false;
        label.textContent = "Resend code";
      }
    };
    render();
    if (remaining > 0) {
      const timer = setInterval(() => {
        remaining -= 1;
        render();
        if (remaining <= 0) clearInterval(timer);
      }, 1000);
    }
  });

  document.querySelectorAll("[data-strength]").forEach((meter) => {
    const input = document.querySelector(meter.getAttribute("data-strength"));
    if (!input) return;
    const fill = meter.querySelector("[data-strength-fill]");
    const label = meter.querySelector("[data-strength-label]");
    const score = (value) => {
      let points = 0;
      if (value.length >= 10) points += 1;
      if (value.length >= 14) points += 1;
      if (/[A-Z]/.test(value) && /[a-z]/.test(value)) points += 1;
      if (/\d/.test(value)) points += 1;
      if (/[^A-Za-z0-9]/.test(value)) points += 1;
      return Math.min(points, 4);
    };
    const words = ["Too short", "Building", "Fair", "Strong", "Excellent"];
    input.addEventListener("input", () => {
      const value = input.value;
      const level = value ? score(value) : 0;
      meter.dataset.level = String(level);
      if (fill) fill.style.setProperty("--level", `${(level / 4) * 100}%`);
      if (label) label.textContent = value ? words[level] : "Use 10 characters or more";
    });
  });

  document.querySelectorAll("form[data-validate]").forEach((form) => {
    const message = (field) => {
      if (field.validity.valueMissing) return field.dataset.error || "This field is required.";
      if (field.validity.typeMismatch && field.type === "email") return "Enter a valid email address.";
      if (field.validity.tooShort) return `Use at least ${field.minLength} characters.`;
      if (field.validity.patternMismatch) return field.dataset.error || "Check the format of this field.";
      return field.dataset.error || "Check this field.";
    };
    const fields = [...form.querySelectorAll("input, select, textarea")].filter((field) => field.type !== "hidden");
    const clear = (field) => {
      field.removeAttribute("aria-invalid");
      field.closest(".au-field")?.classList.remove("is-invalid");
      const hint = field.closest(".au-field")?.querySelector(".au-field-error");
      if (hint) hint.remove();
    };
    const show = (field) => {
      if (field.validity.valid) {
        clear(field);
        return;
      }
      const wrap = field.closest(".au-field") || field.parentElement;
      wrap.classList.add("is-invalid");
      field.setAttribute("aria-invalid", "true");
      let hint = wrap.querySelector(".au-field-error");
      if (!hint) {
        hint = document.createElement("small");
        hint.className = "au-field-error";
        hint.id = `${field.name || "field"}-error`;
        wrap.appendChild(hint);
      }
      hint.textContent = message(field);
      field.setAttribute("aria-describedby", hint.id);
    };
    fields.forEach((field) => {
      field.addEventListener("blur", () => {
        if (field.value) show(field);
      });
      field.addEventListener("input", () => clear(field));
    });
    form.addEventListener("submit", (event) => {
      if (event.submitter && event.submitter.hasAttribute("formnovalidate")) return;
      const invalid = fields.filter((field) => !field.checkValidity());
      if (!invalid.length) return;
      event.preventDefault();
      invalid.forEach(show);
      invalid[0].focus();
    });
  });

  document.querySelectorAll("[data-zoom] img").forEach((image) => {
    const frame = image.closest("[data-zoom]");
    frame?.addEventListener("pointermove", (event) => {
      const box = frame.getBoundingClientRect();
      const x = ((event.clientX - box.left) / box.width) * 100;
      const y = ((event.clientY - box.top) / box.height) * 100;
      image.style.transformOrigin = `${x}% ${y}%`;
      image.style.transform = "scale(1.35)";
    });
    frame?.addEventListener("pointerleave", () => {
      image.style.transform = "";
    });
  });
})();
