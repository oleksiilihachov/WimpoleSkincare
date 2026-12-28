(() => {
  const { __, _n, sprintf } = wp.i18n;
  const normalise = (value) => value.toLowerCase().normalize("NFKD").replace(/\p{M}/gu, "");
  const terms = (value) => normalise(value).match(/[\p{L}\p{N}]+/gu) || [];
  const matches = (value, words) => {
    const text = normalise(value);
    return words.every((word) => text.includes(word));
  };
  const originalOpen = new WeakMap();
  const indexes = new WeakMap();

  function filterAccordion(group, words) {
    const accordions = document.querySelectorAll("[data-help-accordion]");
    accordions.forEach((accordion) => {
      if (accordion.dataset.helpAccordion !== group) return;

      const items = accordion.querySelectorAll("[data-help-question]");
      let visible = 0;
      items.forEach((item) => {
        const show = matches(item.textContent, words);
        item.hidden = !show;
        if (show) visible++;
        if (words.length && !originalOpen.has(item)) {
          originalOpen.set(item, item.open);
        }
        if (words.length && show) item.open = true;
        if (!words.length && originalOpen.has(item)) {
          item.open = originalOpen.get(item);
          originalOpen.delete(item);
        }
      });

      const label = accordion.querySelector("[data-help-count]");
      if (label) {
        label.textContent = words.length
          ? sprintf(_n("%1$d of %2$d question", "%1$d of %2$d questions", items.length, "hello-elementor-child"), visible, items.length)
          : sprintf(_n("%d question", "%d questions", items.length, "hello-elementor-child"), items.length);
      }
      accordion.querySelector("[data-help-empty]").hidden = visible > 0;
    });
  }

  function showResults(widget, words) {
    const results = widget.querySelector("[data-help-results]");
    const status = widget.querySelector("[data-help-results-status]");
    results.replaceChildren();
    results.hidden = !words.length;
    status.textContent = "";
    if (!words.length) return;

    if (!indexes.has(widget)) {
      indexes.set(widget, JSON.parse(widget.querySelector("[data-help-index]").textContent));
    }
    const matchesForQuery = indexes.get(widget)
      .filter(({ question, answer, topic }) => matches(`${question} ${answer} ${topic}`, words));
    const visible = matchesForQuery.slice(0, 12);
    if (!visible.length) {
      const empty = document.createElement("p");
      empty.textContent = __("No questions match that search.", "hello-elementor-child");
      results.append(empty);
    }

    visible.forEach(({ question, topic, url }) => {
      const link = document.createElement("a");
      link.href = url;
      link.textContent = question;
      const label = document.createElement("span");
      label.textContent = topic;
      link.append(label);
      results.append(link);
    });
    status.textContent = visible.length
      ? sprintf(__("Showing %1$d of %2$d matching questions.", "hello-elementor-child"), visible.length, matchesForQuery.length)
      : __("No matching questions.", "hello-elementor-child");
  }

  function runSearch(widget) {
    const words = terms(widget.querySelector('input[type="search"]').value);
    if (widget.dataset.helpSearch === "hub") {
      showResults(widget, words);
    } else {
      filterAccordion(widget.dataset.helpGroup, words);
    }
  }

  function openLinkedQuestion() {
    let id;
    try {
      id = decodeURIComponent(location.hash.slice(1));
    } catch {
      return;
    }
    const item = document.getElementById(id);
    if (item?.matches("[data-help-question]")) {
      item.open = true;
      item.scrollIntoView({ block: "start" });
    }
  }

  document.addEventListener("input", (event) => {
    const widget = event.target.closest("[data-help-search]");
    if (widget && event.target.matches('input[type="search"]')) runSearch(widget);
  });
  document.addEventListener("submit", (event) => {
    const widget = event.target.closest("[data-help-search]");
    if (!widget) return;
    event.preventDefault();
    runSearch(widget);
  });
  window.addEventListener("hashchange", openLinkedQuestion);
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", openLinkedQuestion, { once: true });
  } else {
    openLinkedQuestion();
  }
})();
