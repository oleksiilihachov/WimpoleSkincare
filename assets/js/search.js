/* Wimpole · live product search in the header */
(() => {
  const form = document.querySelector("form.search-pill");
  const panel = document.getElementById("suggestions");
  if (!form || !panel) return;

  const input = form.querySelector('input[name="s"]');
  const clear = form.querySelector(".search-pill__clear");
  const cancel = form.querySelector(".search-pill__cancel");
  const phone = window.matchMedia("(max-width: 1023.98px)");
  const root = document.documentElement;
  let timer, request;

  const esc = (s) => String(s).replace(/[&<>"]/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]));
  const busy = (on) => {
    form.classList.toggle("is-loading", on);
    panel.setAttribute("aria-busy", String(on));
  };
  const stop = () => { clearTimeout(timer); request?.abort(); busy(false); };

  const show = (html) => {
    panel.innerHTML = html;
    panel.hidden = false;
    input.setAttribute("aria-expanded", "true");
    root.classList.toggle("is-searching", phone.matches);
  };

  const shut = () => {
    stop();
    panel.hidden = true;
    input.setAttribute("aria-expanded", "false");
    root.classList.remove("is-searching");
  };

  const note = (...lines) =>
    show(`<div class="suggest__none" role="status">${lines.map((l) => `<p>${esc(l)}</p>`).join("")}</div>`);

  const render = (q, products) => {
    busy(false);
    if (!products.length) return note(`Nothing matches “${q}” yet.`, "Try a more general word, a brand or a concern.");

    const all = new URL(form.action);
    all.searchParams.set("s", q);
    all.searchParams.set("post_type", "product");

    const list = products.map((p) => `
      <li><a class="suggest__prod" href="${esc(p.url)}">
        <span class="suggest__img"><img src="${esc(p.image)}" alt=""></span>
        <span class="suggest__name">${esc(p.name)}</span>
        <span class="suggest__price">${p.price}</span>
      </a></li>`).join("");

    show(`
      <p class="suggest__h">Products</p>
      <ul>${list}</ul>
      <a class="suggest__all" href="${esc(all.href)}">See all results for “${esc(q)}” →</a>
      <a class="suggest__btn" href="${esc(all.href)}">See all results →</a>`);
  };

  const search = async (q) => {
    request = new AbortController();
    const url = new URL(form.dataset.endpoint);
    url.searchParams.set("q", q);
    try {
      const response = await fetch(url, { signal: request.signal });
      if (!response.ok) throw new Error(response.status);
      render(q, (await response.json()).products);
    } catch (error) {
      if (error.name === "AbortError") return;
      busy(false);
      note("Search is unavailable. Press Enter to search.");
    }
  };

  const draw = () => {
    const q = input.value.trim();
    clear.hidden = !input.value;
    stop();
    // under 2 letters: phones keep the empty full-screen view, desktop closes
    if (q.length < 2) {
      panel.innerHTML = "";
      return phone.matches ? show("") : shut();
    }
    busy(true);
    // keep the old products (dimmed) while the new ones load
    if (!panel.querySelector(".suggest__prod")) note("Searching…");
    timer = setTimeout(search, 250, q);
  };

  input.addEventListener("input", draw);
  input.addEventListener("focus", () => { if (panel.hidden) draw(); });
  clear.addEventListener("click", () => { input.value = ""; input.focus(); draw(); });
  cancel.addEventListener("click", () => { shut(); input.blur(); });
  form.addEventListener("submit", (e) => { if (!input.value.trim()) { e.preventDefault(); input.focus(); } });
  phone.addEventListener("change", () => { shut(); input.blur(); });

  const inside = (node) => form.contains(node) || panel.contains(node);
  document.addEventListener("click", (e) => { if (!phone.matches && !inside(e.target)) shut(); });
  [form, panel].forEach((el) => {
    el.addEventListener("focusout", (e) => {
      if (!phone.matches && e.relatedTarget && !inside(e.relatedTarget)) shut();
    });
    el.addEventListener("keydown", (e) => {
      if (panel.hidden) return;
      if (e.key === "Escape") { e.preventDefault(); shut(); input.blur(); return; }
      if (e.key !== "ArrowDown" && e.key !== "ArrowUp") return;
      const items = [input, ...panel.querySelectorAll("a")].filter((x) => x.offsetParent !== null);
      const i = items.indexOf(document.activeElement);
      if (i < 0) return;
      e.preventDefault();
      items[(i + (e.key === "ArrowDown" ? 1 : -1) + items.length) % items.length].focus();
    });
  });
})();