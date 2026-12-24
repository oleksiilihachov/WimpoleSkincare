/* Wimpole hero slider */
(($) => {
  const init = (hero) => {
    if (!hero || hero.dataset.ready) return;
    hero.dataset.ready = "1";

    const slides = hero.querySelectorAll(".wmp-slide");
    if (slides.length < 2) return;

    const bars = hero.querySelectorAll(".wmp-hero__bars i");
    const dots = hero.querySelectorAll(".wmp-hero__dots i");
    const controls = hero.querySelector(".wmp-hero__controls");
    const dotsWrap = hero.querySelector(".wmp-hero__dots");
    const current = hero.querySelector(".wmp-hero__current");
    const delay = Number(hero.dataset.delay);
    const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    let i = 0, timer;

    const go = (n) => {
      slides[i].classList.remove("is-active");
      slides[i].setAttribute("aria-hidden", "true");
      i = (n + slides.length) % slides.length;
      slides[i].classList.add("is-active");
      slides[i].removeAttribute("aria-hidden");
      bars.forEach((b, k) => b.classList.toggle("is-active", k === i));
      dots.forEach((d, k) => d.classList.toggle("is-active", k === i));
      current.textContent = String(i + 1).padStart(2, "0");
      const theme = slides[i].classList.contains("wmp-slide--offer") ? "dark" : "light";
      controls.dataset.theme = theme;
      dotsWrap.dataset.theme = theme;
    };

    const stop = () => clearInterval(timer);
    const start = () => {
      stop();
      if (!delay || reduce) return;
      // the Elementor editor re-renders widgets, so drop the timer of a removed one
      timer = setInterval(() => (hero.isConnected ? go(i + 1) : stop()), delay);
    };

    hero.querySelector(".wmp-hero__prev").addEventListener("click", () => { go(i - 1); start(); });
    hero.querySelector(".wmp-hero__next").addEventListener("click", () => { go(i + 1); start(); });
    // pause for a real mouse only: a tap also fires mouseenter and would stop autoplay for good
    hero.addEventListener("pointerenter", (e) => { if (e.pointerType === "mouse") stop(); });
    hero.addEventListener("pointerleave", (e) => { if (e.pointerType === "mouse") start(); });

    let x0 = null, y0 = null;
    hero.addEventListener("touchstart", (e) => { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; }, { passive: true });
    hero.addEventListener("touchend", (e) => {
      if (x0 === null) return;
      const dx = e.changedTouches[0].clientX - x0;
      const dy = e.changedTouches[0].clientY - y0;
      if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) { go(i + (dx < 0 ? 1 : -1)); start(); }
      x0 = null;
    });

    start();
  };

  // Elementor editor and frontend
  $(window).on("elementor/frontend/init", () => {
    window.elementorFrontend.hooks.addAction("frontend/element_ready/wimpole_hero_slider.default", ($scope) =>
      init($scope[0].querySelector(".wmp-hero")));
  });
  $(() => document.querySelectorAll(".wmp-hero").forEach(init));
})(jQuery);