(function () {
  const y = document.getElementById("y");
  if (y) y.textContent = new Date().getFullYear();

  const burger = document.querySelector(".burger");
  const mobileNav = document.querySelector(".mobile-nav");

  if (burger && mobileNav) {
    const toggle = () => {
      const expanded = burger.getAttribute("aria-expanded") === "true";
      burger.setAttribute("aria-expanded", String(!expanded));
      mobileNav.hidden = expanded;
      burger.classList.toggle("is-open", !expanded);
    };

    burger.addEventListener("click", toggle);

    mobileNav.querySelectorAll("a").forEach((a) =>
      a.addEventListener("click", () => {
        burger.setAttribute("aria-expanded", "false");
        mobileNav.hidden = true;
        burger.classList.remove("is-open");
      })
    );
  }
})();

// Contact modal
(function () {
  const modal = document.getElementById("contactModal");
  const openBtn = document.getElementById("openContactModal");

  if (!modal || !openBtn) return;

  
  const DELAY_MS = 30000; 

  const overlay = modal.querySelector(".wh-modal__backdrop");
  const closeBtn = modal.querySelector(".wh-modal__close");
  const closeEls = modal.querySelectorAll('[data-close="1"]');

  const open = () => {
    modal.hidden = false;
    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    document.body.classList.add("no-scroll");
  };

  const close = () => {
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
    modal.hidden = true;
    document.body.classList.remove("no-scroll");
    if (document.activeElement) document.activeElement.blur();
  };

  // Open
  openBtn.addEventListener("pointerup", open);
  openBtn.addEventListener("click", open);

  // Close by overlay
  if (overlay) {
    overlay.addEventListener("pointerup", close);
    overlay.addEventListener("click", close);
  }

  // Close by X
  if (closeBtn) {
    closeBtn.addEventListener("pointerup", close);
    closeBtn.addEventListener("click", close);
  }

  // Close by any data-close="1"
  if (closeEls && closeEls.length) {
    closeEls.forEach((el) => {
      el.addEventListener("pointerup", close);
      el.addEventListener("click", close);
    });
  }

  // ESC
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") close();
  });

  //CF7 success
  document.addEventListener(
    "wpcf7mailsent",
    (e) => {
      
      if (e && typeof e.stopImmediatePropagation === "function") {
        e.stopImmediatePropagation();
      }

      
      if (modal.hidden) return;

      setTimeout(() => {
        const form = modal.querySelector("form");
        if (form) form.reset();
        close();
      }, DELAY_MS);
    },
    true 
  );
})();