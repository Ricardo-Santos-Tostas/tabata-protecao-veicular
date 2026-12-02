(() => {
  const header = document.querySelector("[data-header]");
  const toggle = document.querySelector("[data-nav-toggle]");
  const menu = document.querySelector("[data-menu]");
  const fab = document.querySelector("[data-fab]");
  const reveals = document.querySelectorAll("[data-reveal]");
  const modal = document.querySelector("[data-wa-modal]");
  const form = document.querySelector("[data-wa-form]");
  const waNumber = (window.TABATA_WA && window.TABATA_WA.number) || "5571996153773";

  const onScroll = () => {
    const y = window.scrollY || 0;
    if (header) header.classList.toggle("is-scrolled", y > 12);
    if (fab) fab.classList.toggle("is-visible", y > 420);
  };

  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  if (toggle && menu) {
    toggle.addEventListener("click", () => {
      const open = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", String(!open));
      menu.hidden = open;
    });

    menu.querySelectorAll("a, [data-wa-open]").forEach((link) => {
      link.addEventListener("click", () => {
        toggle.setAttribute("aria-expanded", "false");
        menu.hidden = true;
      });
    });
  }

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  if (!reduceMotion && "IntersectionObserver" in window) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-in");
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.16, rootMargin: "0px 0px -8% 0px" }
    );
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add("is-in"));
  }

  let lastFocus = null;

  const openModal = () => {
    if (!modal) return;
    lastFocus = document.activeElement;
    modal.hidden = false;
    document.body.classList.add("modal-open");
    const first = modal.querySelector('input[name="nome"]');
    if (first) first.focus();
  };

  const closeModal = () => {
    if (!modal) return;
    modal.hidden = true;
    document.body.classList.remove("modal-open");
    if (lastFocus && typeof lastFocus.focus === "function") lastFocus.focus();
  };

  document.querySelectorAll("[data-wa-open]").forEach((el) => {
    el.addEventListener("click", (e) => {
      e.preventDefault();
      openModal();
    });
  });

  if (modal) {
    modal.querySelectorAll("[data-wa-close]").forEach((el) => {
      el.addEventListener("click", closeModal);
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && !modal.hidden) closeModal();
    });
  }

  if (form) {
    const placaInput = form.querySelector('input[name="placa"]');
    if (placaInput) {
      placaInput.addEventListener("input", () => {
        const caret = placaInput.selectionStart;
        placaInput.value = placaInput.value.toUpperCase().replace(/\s+/g, "");
        if (typeof caret === "number") {
          placaInput.setSelectionRange(caret, caret);
        }
      });
    }

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const nome = String(form.nome.value || "").trim();
      const modelo = String(form.modelo.value || "").trim();
      const placa = String(form.placa.value || "").trim().toUpperCase();

      if (!nome) {
        form.nome.focus();
        return;
      }
      if (!modelo) {
        form.modelo.focus();
        return;
      }
      if (!placa) {
        form.placa.focus();
        return;
      }

      const text = `Olá Tábata! Meu nome é ${nome}. Tenho interesse em cotação para o veículo ${modelo}, placa ${placa}.`;
      const url = `https://wa.me/${waNumber}?text=${encodeURIComponent(text)}`;
      window.open(url, "_blank", "noopener,noreferrer");
      closeModal();
    });
  }
})();
