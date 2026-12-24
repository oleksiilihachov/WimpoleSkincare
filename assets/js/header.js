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

(() => {
  const menuBtn = document.querySelector(".header__menu");
  const drawer = document.getElementById("mobile-nav");
  if (!menuBtn || !drawer) return;

  const panel = drawer.querySelector(".drawer__panel");
  const views = drawer.querySelectorAll(".drawer__view");
  const main = drawer.querySelector('[data-view="main"]');
  let from = null, mainScroll = 0;

  const showView = (view) => views.forEach((v) => (v.hidden = v !== view));

  const toggle = (open) => {
    drawer.hidden = !open;
    menuBtn.setAttribute("aria-expanded", String(open));
    document.body.style.overflow = open ? "hidden" : "";
    showView(main);
    from = null;
    panel.scrollTop = 0;
    (open ? main.querySelector("[data-menu-close]") : menuBtn).focus();
  };

  const openSub = (btn) => {
    const view = drawer.querySelector(`[data-view="${btn.dataset.menuOpen}"]`);
    if (!view) return;
    from = btn;
    mainScroll = panel.scrollTop;
    showView(view);
    panel.scrollTop = 0;
    view.querySelector("[data-menu-back]").focus({ preventScroll: true });
  };

  const back = () => {
    showView(main);
    panel.scrollTop = mainScroll;
    from?.focus({ preventScroll: true });
    from = null;
  };

  menuBtn.addEventListener("click", () => toggle(drawer.hidden));

  drawer.addEventListener("click", (e) => {
    // клік по затемненню або ✕
    if (e.target === drawer || e.target.closest("[data-menu-close]")) return toggle(false);
    if (e.target.closest("[data-menu-back]")) return back();
    const btn = e.target.closest("[data-menu-open]");
    if (btn) openSub(btn);
  });

  document.addEventListener("keydown", (e) => {
    if (drawer.hidden) return;
    if (e.key === "Escape") return from ? back() : toggle(false);
    if (e.key !== "Tab") return;
    // фокус не виходить за межі меню
    const f = [...panel.querySelectorAll("a[href], button")].filter((n) => n.offsetParent);
    const first = f[0], last = f[f.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  });

  // закрити, якщо екран став десктопним
  window.matchMedia("(min-width: 1024px)").addEventListener("change", (m) => {
    if (m.matches && !drawer.hidden) toggle(false);
  });
})();


(() => {
  const form = document.querySelector(".search-pill");
  const panel = document.getElementById("suggestions");
  if (!form || !panel) return;

  const input = form.querySelector('input[type="search"]');
  const clear = form.querySelector(".search-pill__clear");
  const esc = (s) => String(s).replace(/[&<>"]/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]));
  let timer, controller;

  const show = (html) => {
    panel.innerHTML = html;
    panel.hidden = false;
    input.setAttribute("aria-expanded", "true");
  };
  const shut = () => {
    clearTimeout(timer);
    controller?.abort();
    panel.hidden = true;
    input.setAttribute("aria-expanded", "false");
  };
  const note = (text) => show(`<p class="m-0 text-[14px]">${esc(text)}</p>`);

  const render = (q, { products }) => {
    if (!products.length) return note(`Nothing matches “${q}” yet.`);

    const all = new URL(form.action);
    all.searchParams.set("s", q);
    all.searchParams.set("post_type", "product");

    const list = products.map((p) => `
      <li>
        <a class="flex items-center gap-[12px] p-[8px] rounded-[14px] text-ink hover:bg-sand" href="${esc(p.url)}">
          <img class="flex-none w-[48px] h-[56px] object-contain" src="${esc(p.image)}" alt="">
          <span class="flex-1 min-w-0 text-[14px] leading-[1.3]">${esc(p.name)}</span>
          <span class="text-[13px] whitespace-nowrap">${p.price}</span>
        </a>
      </li>`).join("");

    show(`
      <ul class="m-0 p-0 list-none">${list}</ul>
      <a class="block mt-[12px] text-[12px] font-semibold uppercase underline text-ink"
        href="${esc(all.href)}">See all results →</a>`);
  };

  const search = async () => {
    const q = input.value.trim();
    controller?.abort();
    if (q.length < 2) return shut();

    controller = new AbortController();
    const url = new URL(form.dataset.endpoint);
    url.searchParams.set("q", q);

    try {
      const res = await fetch(url, { signal: controller.signal });
      if (!res.ok) throw new Error(res.status);
      render(q, await res.json());
    } catch (err) {
      if (err.name !== "AbortError") note("Search is unavailable. Press Enter to see results.");
    }
  };

  input.addEventListener("input", () => {
    clear.hidden = !input.value;
    clearTimeout(timer);
    controller?.abort();
    timer = setTimeout(search, 250);
  });
  input.addEventListener("focus", () => { if (panel.hidden) search(); });
  clear.addEventListener("click", () => {
    input.value = "";
    clear.hidden = true;
    shut();
    input.focus();
  });
  form.addEventListener("submit", (e) => {
    if (!input.value.trim()) { e.preventDefault(); input.focus(); }
  });

  const inside = (node) => form.contains(node) || panel.contains(node);
  document.addEventListener("click", (e) => { if (!inside(e.target)) shut(); });

  [form, panel].forEach((el) => {
    el.addEventListener("focusout", (e) => { if (e.relatedTarget && !inside(e.relatedTarget)) shut(); });
    el.addEventListener("keydown", (e) => {
      if (panel.hidden) return;
      if (e.key === "Escape") { e.preventDefault(); input.focus(); shut(); return; }
      if (e.key !== "ArrowDown" && e.key !== "ArrowUp") return;
      const list = [input, ...panel.querySelectorAll("a")];
      const i = list.indexOf(document.activeElement);
      if (i < 0) return;
      e.preventDefault();
      list[(i + (e.key === "ArrowDown" ? 1 : -1) + list.length) % list.length].focus();
    });
  });
})();