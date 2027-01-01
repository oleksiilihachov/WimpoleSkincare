/**
 * Product page: gallery (swipe, thumbnails, zoom) and buy box (variation, quantity, delivery bar).
 */
const SCALE = 2.2;

function initGallery(root) {
  const track = root.querySelector('[data-gallery-track]');
  const slides = [...root.querySelectorAll('[data-gallery-slide]')];
  const thumbs = [...root.querySelectorAll('[data-gallery-thumb]')];
  const zoomButton = root.querySelector('[data-gallery-zoom]');
  let index = 0;
  let zoomed = null; // the zoomed <img>
  let origin = { x: 50, y: 50 };
  let start = null;
  let moved = false;

  if (!track || !slides.length) {
    return null;
  }

  const clamp = (n) => Math.min(100, Math.max(0, n));

  const setOrigin = (x, y) => {
    origin = { x: clamp(x), y: clamp(y) };
    zoomed.style.transformOrigin = `${origin.x}% ${origin.y}%`;
  };

  const fromPointer = (event) => {
    const box = track.getBoundingClientRect();
    setOrigin(((event.clientX - box.left) / box.width) * 100, ((event.clientY - box.top) / box.height) * 100);
  };

  const unzoom = () => {
    if (!zoomed) {
      return;
    }
    zoomed.style.transform = '';
    zoomed.style.touchAction = '';
    zoomed.classList.replace('cursor-zoom-out', 'cursor-zoom-in');
    zoomed = null;
    track.removeAttribute('data-zoomed');
    zoomButton?.setAttribute('aria-pressed', 'false');
  };

  const zoom = (event) => {
    zoomed = slides[index].querySelector('img');

    // The large file is loaded only when somebody zooms.
    const full = zoomed.dataset.full;
    if (full && zoomed.src !== full) {
      const image = new Image();
      const target = zoomed;
      image.onload = () => {
        target.removeAttribute('srcset');
        target.src = full;
      };
      image.src = full;
    }

    track.setAttribute('data-zoomed', '');
    zoomed.style.touchAction = 'none';
    zoomed.classList.replace('cursor-zoom-in', 'cursor-zoom-out');
    if (event) {
      fromPointer(event);
    } else {
      setOrigin(50, 50);
    }
    zoomed.style.transform = `scale(${SCALE})`;
    zoomButton?.setAttribute('aria-pressed', 'true');
  };

  const mark = (i) => {
    if (i === index) {
      return;
    }
    unzoom();
    index = i;
    thumbs.forEach((thumb, n) => thumb.setAttribute('aria-current', String(n === i)));
    // Keep the active thumbnail visible without scrolling the page.
    const thumb = thumbs[i];
    const list = thumb?.closest('ul');
    if (list) {
      list.scrollTo({ left: thumb.parentElement.offsetLeft - list.offsetLeft - list.clientWidth / 2 + thumb.clientWidth / 2, behavior: 'smooth' });
    }
  };

  const show = (i) => {
    const next = (i + slides.length) % slides.length;
    mark(next);
    track.scrollTo({ left: next * track.clientWidth, behavior: 'smooth' });
  };

  thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => show(i)));

  // Swiping: the thumbnails follow once the scroll settles.
  let timer;
  track.addEventListener('scroll', () => {
    clearTimeout(timer);
    timer = setTimeout(() => mark(Math.round(track.scrollLeft / track.clientWidth)), 80);
  }, { passive: true });

  window.addEventListener('resize', () => track.scrollTo({ left: index * track.clientWidth }));

  zoomButton?.addEventListener('click', () => (zoomed ? unzoom() : zoom()));

  track.addEventListener('pointerdown', (event) => {
    start = { x: event.clientX, y: event.clientY, origin: { ...origin } };
    moved = false;
  });

  track.addEventListener('pointermove', (event) => {
    if (start && Math.hypot(event.clientX - start.x, event.clientY - start.y) > 6) {
      moved = true;
    }
    if (!zoomed) {
      return;
    }
    // Mouse: the picture follows the cursor. Finger: drag the picture.
    if (event.pointerType === 'mouse') {
      fromPointer(event);
    } else if (start) {
      const box = track.getBoundingClientRect();
      setOrigin(
        start.origin.x - ((event.clientX - start.x) / box.width) * (100 / (SCALE - 1)),
        start.origin.y - ((event.clientY - start.y) / box.height) * (100 / (SCALE - 1)),
      );
    }
  });

  window.addEventListener('pointerup', () => { start = null; });

  track.addEventListener('click', (event) => {
    if (moved || !event.target.matches('img[data-full]')) {
      return;
    }
    if (zoomed) {
      unzoom();
    } else {
      zoom(event);
    }
  });

  root.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      unzoom();
    } else if (event.target === track && (event.key === 'ArrowRight' || event.key === 'ArrowLeft')) {
      event.preventDefault();
      show(index + (event.key === 'ArrowRight' ? 1 : -1));
    }
  });

  return {
    showImage(id) {
      const i = slides.findIndex((slide) => slide.dataset.id === String(id));
      if (i >= 0) {
        show(i);
      }
    },
  };
}

function initBuybox(box, gallery) {
  const input = box.querySelector('[data-qty]');
  const buy = box.querySelector('[data-buy]');
  const unavailable = box.querySelector('[data-unavailable]');
  const delivery = box.querySelector('[data-delivery]');
  let added = false; // the chosen quantity is already counted in the bag

  const quantity = () => {
    if (!input) {
      return 1;
    }
    const max = Number(input.dataset.max) > 0 ? Number(input.dataset.max) : 99;
    const value = Math.min(max, Math.max(1, parseInt(input.value, 10) || 1));
    input.value = value;
    return value;
  };

  const update = () => {
    const count = quantity();
    buy.dataset.quantity = count;

    const link = new URL(buy.href);
    link.searchParams.set('quantity', count);
    buy.href = link.toString();

    if (!delivery) {
      return;
    }

    const min = Number(delivery.dataset.min);
    const total = Number(delivery.querySelector('[data-bag-spent]')?.dataset.bagSpent || 0);
    const left = min - total;

    delivery.querySelector('[data-delivery-text]').textContent = left > 0.004
      ? `Add ${delivery.dataset.currency}${left.toFixed(2)} more for free UK delivery`
      : 'You’ve unlocked free UK delivery';
    delivery.querySelector('[data-delivery-bar]').style.width = `${Math.min(100, (total / min) * 100)}%`;
  };

  box.querySelectorAll('[data-qty-step]').forEach((button) => button.addEventListener('click', () => {
    input.value = quantity() + Number(button.dataset.qtyStep);
    added = false;
    update();
  }));

  input?.addEventListener('change', () => {
    added = false;
    update();
  });

  box.querySelectorAll('input[name="variation"]').forEach((radio) => radio.addEventListener('change', () => {
    const id = radio.value;
    added = false;

    box.querySelectorAll('[data-price-for]').forEach((price) => { price.hidden = price.dataset.priceFor !== id; });

    buy.hidden = !radio.dataset.buyable;
    unavailable.hidden = !!radio.dataset.buyable;
    unavailable.textContent = 'Out of stock';
    buy.dataset.addToCart = id;
    buy.dataset.name = `${box.dataset.productName} (${radio.nextElementSibling.textContent.trim()})`;

    const link = new URL(buy.href);
    link.searchParams.set('add-to-cart', id);
    buy.href = link.toString();

    if (input) {
      input.dataset.max = radio.dataset.max;
    }
    if (delivery) {
      delivery.dataset.unit = radio.dataset.unit;
    }

    gallery?.showImage(radio.dataset.image);
    update();
  }));

  // After "Proceed" the bag already holds this choice, so it is not counted twice.
  window.jQuery?.(document.body).on('added_to_cart', () => {
    added = true;
    update();
  });

  // Quantity changes and removals in the drawer replace the hidden tag with the new bag total.
  if (delivery) {
    new MutationObserver(update).observe(delivery, { childList: true });
  }
}

const galleryRoot = document.querySelector('[data-gallery]');
const gallery = galleryRoot ? initGallery(galleryRoot) : null;
const buybox = document.querySelector('[data-buybox]');

if (buybox) {
  initBuybox(buybox, gallery);
}

// Mini buy bar in the jump tabs: appears once the buy box has scrolled away.
const mini = document.querySelector('[data-jump-buy]');

if (mini && buybox) {
  const buy = buybox.querySelector('[data-buy]');
  const button = mini.querySelector('[data-jump-proceed]');

  // The chosen variation decides the price and whether it can be bought.
  const sync = () => {
    const price = buybox.querySelector('[data-price-for]:not([hidden]) strong');
    if (price) {
      mini.querySelector('[data-jump-price]').innerHTML = price.innerHTML;
    }
    button.hidden = buy.hidden;
  };

  // Same as pressing Proceed in the buy box, so variation and quantity are kept.
  button.addEventListener('click', () => buy.click());
  buybox.addEventListener('change', sync);
  sync();

  new IntersectionObserver(([entry]) => {
    const visible = !entry.isIntersecting && entry.boundingClientRect.bottom < 0;
    mini.classList.toggle('is-visible', visible);
    mini.inert = !visible;
  }).observe(buybox);
}

// Jump tabs: highlight the section that is on screen.
const jump = document.getElementById('jump');

if (jump) {
  const tabs = [...jump.querySelectorAll('nav a[href^="#"]')]
    .map((link) => ({ link, section: document.getElementById(link.hash.slice(1)) }))
    .filter((tab) => tab.section);
  let active = null;

  const spy = () => {
    // A little below the sticky bar, so a section counts as soon as its tab is clicked.
    const line = jump.offsetHeight + 24;
    const current = tabs.filter((tab) => tab.section.getBoundingClientRect().top <= line).pop() || tabs[0];

    if (current === active) {
      return;
    }
    active = current;

    tabs.forEach(({ link }) => {
      const on = link === current.link;
      link.classList.toggle('is-active', on);
      link.toggleAttribute('aria-current', on);
    });

    // Phones: keep the active tab in view inside the scrolling row.
    const nav = current.link.parentElement;
    const left = current.link.offsetLeft - nav.offsetLeft;
    if (left < nav.scrollLeft || left + current.link.offsetWidth > nav.scrollLeft + nav.clientWidth) {
      nav.scrollLeft = left - 16;
    }
  };

  if (tabs.length) {
    document.addEventListener('scroll', spy, { passive: true });
    window.addEventListener('resize', spy);
    spy();
  }
}