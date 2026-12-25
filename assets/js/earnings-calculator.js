(($) => {
  const money = (v) => {
    const decimals = Math.abs(v - Math.round(v)) < 0.005 ? 0 : 2;
    return v.toLocaleString("en-GB", { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
  };

  const init = (calc) => {
    if (!calc || calc.dataset.ready) return;
    calc.dataset.ready = "1";

    const range = calc.querySelector(".wmp-calc__range");
    const count = calc.querySelector(".wmp-calc__count");
    const month = calc.querySelector(".wmp-calc__month");
    const year = calc.querySelector(".wmp-calc__year");
    const order = Number(calc.dataset.order) || 0;
    const rate = Number(calc.dataset.rate) || 0;

    const update = () => {
      const n = Number(range.value);
      const min = Number(range.min);
      const max = Number(range.max);
      const perMonth = (n * order * rate) / 100;

      range.style.setProperty("--p", `${((n - min) / (max - min)) * 100}%`);
      count.textContent = n;
      month.textContent = `£${money(perMonth)}`;
      year.textContent = `£${money(perMonth * 12)}`;
    };

    range.addEventListener("input", update);
    update();
  };

  $(window).on("elementor/frontend/init", () => {
    window.elementorFrontend.hooks.addAction("frontend/element_ready/wimpole_earnings_calculator.default", ($scope) =>
      init($scope[0].querySelector(".wmp-calc")));
  });
  $(() => document.querySelectorAll(".wmp-calc").forEach(init));
})(jQuery);
