/* Wimpole brands slider: slow auto-scroll, arrows move by one logo */
(($) => {
  const SPEED = 21; // px per second

  const init = (root) => {
    if (!root || root.dataset.ready) return;
    root.dataset.ready = "1";

    const viewport = root.querySelector(".wmp-brands__viewport");
    const track = root.querySelector(".wmp-brands__track");
    const originals = Array.from(track.children);
    if (!originals.length) return;

    const cloneSet = () => originals.forEach((li) => {
      const clone = li.cloneNode(true);
      clone.setAttribute("aria-hidden", "true");
      clone.querySelectorAll("a").forEach((a) => (a.tabIndex = -1));
      track.appendChild(clone);
    });
    cloneSet();

    // width of one full set, including the gap after it
    const loop = () => track.children[originals.length].offsetLeft - originals[0].offsetLeft;
    // with only a few logos, repeat the set until the row covers the screen
    const fill = () => {
      while (loop() > 0 && track.scrollWidth < loop() + viewport.offsetWidth) cloneSet();
    };
    new ResizeObserver(fill).observe(viewport);

    let offset = 0, nudge = 0, hover = false, focus = false, last;

    const step = (now) => {
      // the Elementor editor re-renders widgets, so stop the loop of a removed one
      if (!root.isConnected) return;
      const dt = Math.min(now - (last ?? now), 100) / 1000;
      last = now;
      const width = loop();
      if (width > 0) {
        if (!hover && !focus) offset += SPEED * dt;
        const d = nudge * Math.min(dt * 9, 1);
        offset += d;
        nudge -= d;
        offset = ((offset % width) + width) % width;
        track.style.transform = `translateX(${-offset}px)`;
      }
      requestAnimationFrame(step);
    };

    // pause for a real mouse only, so a tap on a phone does not stop it for good
    viewport.addEventListener("pointerenter", (e) => { if (e.pointerType === "mouse") hover = true; });
    viewport.addEventListener("pointerleave", (e) => { if (e.pointerType === "mouse") hover = false; });

    // keyboard: bring the focused logo into view
    viewport.addEventListener("focusin", (e) => {
      if (!e.target.matches(":focus-visible")) return;
      const li = e.target.closest("li");
      focus = true;
      nudge = 0;
      offset = Math.max(0, li.offsetLeft - originals[0].offsetLeft - (viewport.offsetWidth - li.offsetWidth) / 2);
    });
    viewport.addEventListener("focusout", () => (focus = false));

    const itemStep = () => track.children[1].offsetLeft - track.children[0].offsetLeft;
    root.querySelector(".wmp-brands__prev").addEventListener("click", () => (nudge -= itemStep()));
    root.querySelector(".wmp-brands__next").addEventListener("click", () => (nudge += itemStep()));

    requestAnimationFrame(step);
  };

  // Elementor editor and frontend
  $(window).on("elementor/frontend/init", () => {
    window.elementorFrontend.hooks.addAction("frontend/element_ready/wimpole_brands_slider.default", ($scope) =>
      init($scope[0].querySelector(".wmp-brands")));
  });
  $(() => document.querySelectorAll(".wmp-brands").forEach(init));
})(jQuery);