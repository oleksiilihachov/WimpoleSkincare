// "On this page" widget: underlines the link of the section being read.
document.querySelectorAll("[data-toc]").forEach((nav) => {
  const list = nav.querySelector("ol");
  const sections = [...nav.querySelectorAll('a[href^="#"]')]
    .map((link) => ({ link, heading: document.getElementById(link.getAttribute("href").slice(1)) }))
    .filter(({ heading }) => heading);
  if (!sections.length) return;

  // Just below where a clicked heading lands, so a short section does not hand over to the next one.
  const line = 80;
  let current = null;
  let clicked = null;
  let queued = false;

  const update = () => {
    queued = false;
    // The last sections may not reach the top of the window: at the very end trust the click,
    // but only while the clicked heading is still below the line.
    const root = document.documentElement;
    const atEnd = Math.ceil(window.scrollY + window.innerHeight) >= root.scrollHeight - 1;
    const isAbove = ({ heading }) => heading.getBoundingClientRect().top <= line;
    const active = (atEnd && clicked && !isAbove(clicked) ? clicked : sections.filter(isAbove).pop())?.link ?? null;
    if (active === current) return;

    current?.removeAttribute("aria-current");
    active?.setAttribute("aria-current", "location");
    current = active;

    // Long lists scroll on their own, so keep the current link visible without moving the page.
    if (active) {
      const box = list.getBoundingClientRect();
      const item = active.getBoundingClientRect();
      if (item.top < box.top) list.scrollTop -= box.top - item.top;
      else if (item.bottom > box.bottom) list.scrollTop += item.bottom - box.bottom;
    }
  };

  const queue = () => {
    if (queued) return;
    queued = true;
    requestAnimationFrame(update);
  };

  list.addEventListener("click", (event) => {
    clicked = sections.find(({ link }) => link === event.target.closest("a")) ?? null;
    queue();
  });
  window.addEventListener("scroll", queue, { passive: true });
  window.addEventListener("resize", queue);
  update();
});
