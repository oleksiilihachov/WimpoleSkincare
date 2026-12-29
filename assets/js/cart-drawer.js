/**
 * Cart drawer.
 *  [data-add-to-cart="ID"]  adds the product and opens the drawer (the link is the fallback)
 *                           several products at once: data-add-to-cart="ID,ID,ID"
 *  [data-cart-open]         opens the drawer (bag icon in the header)
 */
(() => {
  const drawer = document.querySelector('[data-cart-drawer]');

  if (!drawer || drawer.dataset.ready || !window.fetch || !window.wimpoleCart) {
    return;
  }
  drawer.dataset.ready = 'true';

  const panel = drawer.querySelector('[data-cart-panel]');
  const added = drawer.querySelector('[data-cart-added]');
  const status = drawer.querySelector('[data-cart-status]');
  let queue = Promise.resolve(); // one cart request at a time
  let opener = null;
  let closeTimer;
  let addedTimer;
  let ownEvent = false;

  const request = (endpoint, data = {}) => {
    const run = queue.then(async () => {
      const response = await fetch(window.wimpoleCart.ajax.replace('%%endpoint%%', endpoint), {
        method: 'POST',
        credentials: 'same-origin',
        body: new URLSearchParams(data),
      });

      return response.json();
    });
    queue = run.catch(() => { });

    return run;
  };

  const apply = (fragments) => {
    const focused = document.activeElement;
    const inside = drawer.contains(focused);
    const { key, dir } = focused?.dataset || {};
    const scroll = drawer.querySelector('[data-cart-content] > div')?.scrollTop || 0;

    Object.entries(fragments || {}).forEach(([selector, html]) => {
      document.querySelectorAll(selector).forEach((element) => {
        element.outerHTML = html;
      });
    });

    const list = drawer.querySelector('[data-cart-content] > div');
    if (list) {
      list.scrollTop = scroll;
    }

    // Keep the keyboard where it was after the list is redrawn.
    if (inside && !drawer.contains(document.activeElement)) {
      const same = key && dir && drawer.querySelector(`[data-key="${key}"][data-dir="${dir}"]:not([disabled])`);
      (same || panel).focus({ preventScroll: true });
    }
  };

  const refresh = () => request('get_refreshed_fragments')
    .then((data) => apply(data.fragments))
    .catch(() => { });

  const open = () => {
    if (!drawer.hidden && drawer.hasAttribute('data-open')) {
      return;
    }

    clearTimeout(closeTimer);
    opener = document.activeElement;
    drawer.hidden = false;
    document.documentElement.style.overflow = 'hidden';
    drawer.offsetWidth; // start the slide from the closed position
    drawer.setAttribute('data-open', '');
    panel.focus({ preventScroll: true });
  };

  const close = () => {
    if (drawer.hidden) {
      return;
    }

    drawer.removeAttribute('data-open');
    document.documentElement.style.overflow = '';
    added.hidden = true;
    closeTimer = setTimeout(() => { drawer.hidden = true; }, 300);
    opener?.focus?.({ preventScroll: true });
  };

  const announceAdded = (name) => {
    clearTimeout(addedTimer);
    added.textContent = name ? `✓ Added: ${name}` : '✓ Added to your bag';
    added.hidden = false;
    status.textContent = added.textContent;
    addedTimer = setTimeout(() => { added.hidden = true; }, 4000);
  };

  const add = async (button) => {
    if (button.getAttribute('aria-busy')) {
      return;
    }
    button.setAttribute('aria-busy', 'true');

    try {
      const ids = button.dataset.addToCart.split(',').filter(Boolean);
      let data = null;
      let count = 0;
      let failed = null;

      // WooCommerce takes one product per request.
      for (const id of ids) {
        const result = await request('add_to_cart', { product_id: id, quantity: button.dataset.quantity || 1 });

        if (result.error) {
          failed = result;
        } else {
          data = result;
          count += 1;
        }
      }

      // Out of stock, needs options and so on: the product page explains why.
      if (!data) {
        location.assign(failed?.product_url || button.href);
        return;
      }

      apply(data.fragments);
      open();
      announceAdded(ids.length > 1 ? `${count} products` : button.dataset.name);

      // Shows WooCommerce's message about the one that could not be added.
      if (failed) {
        refresh();
      }

      // Lets analytics and other plugins know, the same way WooCommerce does.
      if (window.jQuery) {
        ownEvent = true;
        window.jQuery(document.body).trigger('added_to_cart', [data.fragments, data.cart_hash]);
        ownEvent = false;
      }
    } catch (error) {
      location.assign(button.href);
    } finally {
      button.removeAttribute('aria-busy');
    }
  };

  document.addEventListener('click', (event) => {
    if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey) {
      return;
    }

    const addButton = event.target.closest('[data-add-to-cart]');
    if (addButton) {
      event.preventDefault();
      add(addButton);
      return;
    }

    if (event.target.closest('[data-cart-open]')) {
      event.preventDefault();
      open();
      refresh();
      return;
    }

    if (event.target.closest('[data-cart-close]')) {
      close();
      return;
    }

    const step = event.target.closest('[data-cart-qty]');
    if (step && drawer.contains(step)) {
      drawer.setAttribute('aria-busy', 'true');
      request('wimpole_cart_qty', { key: step.dataset.key, quantity: step.dataset.cartQty })
        .then((data) => apply(data.fragments))
        .catch(() => location.reload())
        .finally(() => drawer.removeAttribute('aria-busy'));
    }
  });

  drawer.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      event.stopPropagation();
      close();
      return;
    }

    if (event.key !== 'Tab') {
      return;
    }

    // Keep Tab inside the dialog.
    const items = [...panel.querySelectorAll('a[href], button:not([disabled])')].filter((item) => item.offsetParent);
    const first = items[0];
    const last = items[items.length - 1];

    if (event.shiftKey && (document.activeElement === first || document.activeElement === panel)) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });

  // Products added by other scripts (WooCommerce buttons, plugins) open the drawer too.
  window.jQuery?.(document.body).on('added_to_cart', () => {
    if (!ownEvent) {
      open();
      refresh();
    }
  });

  // A cached page or the "Back" button can show an old number.
  if (document.cookie.includes('woocommerce_items_in_cart')) {
    refresh();
  }
  window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
      refresh();
    }
  });
})();