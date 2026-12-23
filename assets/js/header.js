(() => {
  const nav = document.querySelector(".header__nav");
  if (!nav) return;

  const triggers = nav.querySelectorAll(".nav__trigger");
  let openTimer, closeTimer, current = null;

  const setOpen = (btn) => {
    triggers.forEach((t) => {
      const on = t === btn;
      t.setAttribute("aria-expanded", String(on));
      const panel = document.getElementById(t.getAttribute("aria-controls"));
      if (panel) panel.hidden = !on;
    });
    current = btn;
  };
  const closeAll = () => { clearTimeout(openTimer); setOpen(null); };

  triggers.forEach((btn) => {
    btn.addEventListener("click", () => {
      clearTimeout(openTimer);
      setOpen(current === btn ? null : btn);
    });
    // перше відкриття із затримкою, перемикання між пунктами миттєве
    btn.parentElement.addEventListener("mouseenter", () => {
      clearTimeout(openTimer);
      openTimer = setTimeout(() => setOpen(btn), current ? 0 : 120);
    });
  });

  nav.addEventListener("mouseenter", () => clearTimeout(closeTimer));
  nav.addEventListener("mouseleave", () => {
    clearTimeout(openTimer);
    closeTimer = setTimeout(closeAll, 200);
  });

  // наведення на звичайне посилання закриває меню
  nav.querySelectorAll(":scope > ul > li").forEach((li) => {
    if (!li.querySelector(".nav__trigger")) li.addEventListener("mouseenter", closeAll);
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && current) { const b = current; closeAll(); b.focus(); }
  });
  document.addEventListener("click", (e) => {
    if (current && !nav.contains(e.target)) closeAll();
  });
  nav.addEventListener("focusout", (e) => {
    if (current && e.relatedTarget && !nav.contains(e.relatedTarget)) closeAll();
  });
})();