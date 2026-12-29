/**
 * Filters without page reload: the same URL is fetched and [data-shop] is swapped in,
 * so counters, chips and pagination are always rendered by PHP.
 */
(() => {
    const root = document.querySelector('[data-shop]');

    // Run once, even if the file is included twice: a second copy would undo every click.
    if (!root || root.dataset.ready || !window.fetch || !window.DOMParser) {
        return;
    }
    root.dataset.ready = 'true';

    const STORE = 'wimpoleShop';
    let saved = { closed: [], hidden: false };
    let controller;

    try {
        saved = { ...saved, ...JSON.parse(localStorage.getItem(STORE)) };
    } catch (e) { /* storage is optional */ }

    const save = () => {
        try {
            localStorage.setItem(STORE, JSON.stringify(saved));
        } catch (e) { /* storage is optional */ }
    };

    const applyGroups = () => {
        root.querySelectorAll('[data-group]').forEach((group) => {
            group.open = !saved.closed.includes(group.dataset.group);
        });
    };

    const buildUrl = () => {
        const url = new URL(root.dataset.base, location.href);
        const values = {};

        root.querySelectorAll('[data-param]:checked').forEach((input) => {
            (values[input.dataset.param] ||= []).push(input.value);
        });
        // An active quick filter without a checkbox (a sub-concern, say) must survive other changes.
        document.querySelectorAll('[data-narrow][aria-current="true"]').forEach((chip) => {
            const [param, value] = chip.dataset.narrow.split(':');
            if (!root.querySelector(`[data-param="${param}"][value="${value}"]`)) {
                (values[param] ||= []).push(value);
            }
        });
        Object.entries(values).forEach(([param, list]) => url.searchParams.set(param, list.join(',')));

        root.querySelectorAll('[data-price]').forEach((input) => {
            if (input.value !== '' && Number(input.value) !== Number(input.dataset.bound)) {
                url.searchParams.set(input.name, input.value);
            }
        });

        const sort = root.querySelector('[data-sort]');
        if (sort && sort.value !== 'menu_order') {
            url.searchParams.set('orderby', sort.value);
        }

        return url.toString().replaceAll('%2C', ',');
    };

    const markQuick = (chip, on) => {
        if (on) {
            chip.setAttribute('aria-current', 'true');
        } else {
            chip.removeAttribute('aria-current');
        }
    };

    // The quick filters sit outside [data-shop], so they follow the address after every load.
    const syncQuick = (address) => {
        const params = new URL(address, location.href).searchParams;

        document.querySelectorAll('[data-narrow]').forEach((chip) => {
            const [param, value] = chip.dataset.narrow.split(':');
            const list = (params.get(param) || '').split(',').filter(Boolean);
            const on = list.includes(value);
            const next = on ? list.filter((item) => item !== value) : [...list, value];
            const url = new URL(address, location.href);

            if (next.length) {
                url.searchParams.set(param, next.join(','));
            } else {
                url.searchParams.delete(param);
            }
            chip.href = url.toString().replaceAll('%2C', ',');
            markQuick(chip, on);
        });
    };

    const searchBrands = (input) => {
        const query = input.value.trim().toLowerCase();
        const group = input.closest('[data-group]');
        const expanded = group.dataset.expanded === 'true';

        group.querySelectorAll('[data-option]').forEach((option) => {
            const name = option.querySelector('[data-option-name]').textContent.toLowerCase();
            const extra = option.hasAttribute('data-extra') && !expanded;
            option.hidden = query ? !name.includes(query) : extra;
        });

        const more = group.querySelector('[data-more]');
        if (more) {
            more.hidden = Boolean(query);
        }
    };

    const setExpanded = (group, expanded) => {
        group.dataset.expanded = expanded;
        group.querySelectorAll('[data-extra]').forEach((option) => {
            option.hidden = !expanded;
        });

        const more = group.querySelector('[data-more]');
        more.textContent = expanded ? 'Show less' : more.dataset.label;
    };

    // What the visitor changed inside the filters and must survive the swap.
    const snapshot = () => {
        const focused = document.activeElement;

        return {
            scroll: root.querySelector('[data-shop-panel]')?.scrollTop || 0,
            query: root.querySelector('[data-brand-search]')?.value || '',
            expanded: [...root.querySelectorAll('[data-expanded="true"]')].map((group) => group.dataset.group),
            focus: focused?.dataset.param
                ? `[data-param="${focused.dataset.param}"][value="${CSS.escape(focused.value)}"]`
                : focused?.closest('[data-sort-open], [data-sort-menu]') ? '[data-sort-open]' : null,
        };
    };

    const restore = (state) => {
        applyGroups();
        state.expanded.forEach((name) => {
            const group = root.querySelector(`[data-group="${name}"]`);
            if (group?.querySelector('[data-more]')) {
                setExpanded(group, true);
            }
        });

        const search = root.querySelector('[data-brand-search]');
        if (search && state.query) {
            search.value = state.query;
            searchBrands(search);
        }

        const panel = root.querySelector('[data-shop-panel]');
        if (panel) {
            panel.scrollTop = state.scroll;
        }

        if (state.focus) {
            root.querySelector(state.focus)?.focus({ preventScroll: true });
        }
    };

    const load = async (url, { push = true, scroll = false } = {}) => {
        controller?.abort();
        controller = new AbortController();
        root.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, { signal: controller.signal });
            const html = await response.text();
            const next = new DOMParser().parseFromString(html, 'text/html').querySelector('[data-shop]');

            if (!response.ok || !next) {
                throw new Error('Listing not found');
            }

            const state = snapshot();
            sortMenu(false);
            root.innerHTML = next.innerHTML;
            restore(state);
            syncQuick(url);
            root.removeAttribute('aria-busy');

            if (push) {
                history.pushState(null, '', url);
            }
            if (scroll) {
                root.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                location.assign(url); // fall back to a normal page load
            }
        }
    };

    const sheet = (open) => {
        if (open) {
            root.dataset.sheet = 'open';
        } else {
            delete root.dataset.sheet;
        }
        document.documentElement.style.overflow = open ? 'hidden' : '';
    };

    const phone = window.matchMedia('(max-width: 767px)');
    const compact = window.matchMedia('(max-width: 1023px)'); // filters are a full-screen sheet

    const SORT = '[data-sort-open], [data-sort-menu]'; // does not depend on the wrapper

    // Sort: a dropdown on desktop, a bottom sheet on phones. Both are the same markup.
    function sortMenu(open) {
        const button = root.querySelector('[data-sort-open]');

        if (!button || (button.getAttribute('aria-expanded') === 'true') === open) {
            return;
        }

        button.setAttribute('aria-expanded', String(open));
        root.querySelector('[data-sort-menu]').hidden = !open;
        root.querySelector('[data-sort-scrim]').hidden = !open;
        document.documentElement.style.overflow = open && phone.matches ? 'hidden' : '';

        if (open) {
            root.querySelector('[data-sort-option][aria-current="true"]')?.focus({ preventScroll: true });
        }
    }

    const closeSort = () => {
        sortMenu(false);
        root.querySelector('[data-sort-open]')?.focus({ preventScroll: true });
    };

    root.addEventListener('change', (event) => {
        const input = event.target;

        // A typed price stays inside the limits, and "min" never goes above "max".
        if (input.matches('[data-price]') && input.value !== '') {
            const [min, max] = input.closest('[data-price-range]').querySelectorAll('[data-price]');
            let value = Math.min(Math.max(Number(input.value), Number(input.min)), Number(input.max));

            if (input === min && max.value !== '') {
                value = Math.min(value, Number(max.value));
            }
            if (input === max && min.value !== '') {
                value = Math.max(value, Number(min.value));
            }
            input.value = value;
        }

        if (input.matches('[data-param], [data-price], [data-range]')) {
            load(buildUrl());
        }
    });

    root.addEventListener('input', (event) => {
        const input = event.target;

        if (input.matches('[data-brand-search]')) {
            searchBrands(input);
            return;
        }

        if (!input.matches('[data-range]')) {
            return;
        }

        const box = input.closest('[data-price-range]');
        const [low, high] = box.querySelectorAll('[data-range]');
        const index = Number(input.dataset.range);

        // The two handles cannot pass each other.
        if (Number(low.value) > Number(high.value)) {
            input.value = index === 0 ? high.value : low.value;
        }

        box.querySelectorAll('[data-price]')[index].value = input.value;

        const size = input.max - input.min;
        const fill = box.querySelector('[data-fill]');
        fill.style.left = `${((low.value - input.min) / size) * 100}%`;
        fill.style.right = `${((input.max - high.value) / size) * 100}%`;
    });

    root.addEventListener('click', (event) => {
        const target = event.target.closest('a[data-shop-link], [data-pagination] a, [data-shop-toggle], [data-shop-open], [data-shop-close], [data-sort-open], [data-sort-close], [data-more]');

        if (!target || event.metaKey || event.ctrlKey || event.shiftKey) {
            return;
        }

        if (target.matches('[data-sort-open]')) {
            sortMenu(target.getAttribute('aria-expanded') !== 'true');
        } else if (target.matches('[data-sort-close]')) {
            closeSort();
        } else if (target.matches('a')) {
            event.preventDefault();
            if (target.matches('[data-sort-option]')) {
                closeSort();
            }
            load(target.href, { scroll: Boolean(target.closest('[data-pagination]')) });
        } else if (target.matches('[data-shop-toggle]') && compact.matches) {
            sheet(true);
        } else if (target.matches('[data-shop-toggle]')) {
            saved.hidden = !saved.hidden;
            root.dataset.filters = saved.hidden ? 'hidden' : '';
            save();
        } else if (target.matches('[data-more]')) {
            const group = target.closest('[data-group]');
            setExpanded(group, group.dataset.expanded !== 'true');
        } else {
            sheet(target.matches('[data-shop-open]'));
        }
    });

    // Remember which groups are closed. "toggle" does not bubble, hence the capture phase.
    root.addEventListener('toggle', (event) => {
        const name = event.target.dataset?.group;

        if (name) {
            saved.closed = saved.closed.filter((item) => item !== name);
            if (!event.target.open) {
                saved.closed.push(name);
            }
            save();
        }
    }, true);

    root.addEventListener('submit', (event) => {
        event.preventDefault();
        load(buildUrl());
    });

    root.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && event.target.matches('[data-brand-search]')) {
            event.preventDefault();
        }
    });

    // Arrow keys move between the sort options.
    root.addEventListener('keydown', (event) => {
        if (!event.target.closest(SORT) || !['ArrowDown', 'ArrowUp'].includes(event.key)) {
            return;
        }

        event.preventDefault();
        sortMenu(true);

        const items = [...root.querySelectorAll('[data-sort-option]')];
        const step = event.key === 'ArrowDown' ? 1 : -1;
        const next = items.indexOf(document.activeElement) + step;
        items[(next + items.length) % items.length].focus();
    });

    // Close the sort menu when the focus or a click goes elsewhere.
    root.addEventListener('focusout', (event) => {
        const next = event.relatedTarget;

        if (event.target.closest(SORT) && next && !next.closest(SORT)) {
            sortMenu(false);
        }
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest(SORT)) {
            sortMenu(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        if (root.querySelector('[data-sort-open][aria-expanded="true"]')) {
            closeSort();
        } else if (root.dataset.sheet) {
            sheet(false);
        }
    });

    // Rotating a tablet must not leave the page locked behind a hidden sheet.
    compact.addEventListener('change', () => {
        sortMenu(false);
        sheet(false);
    });

    // Quick filters in the page header: toggle the value and jump to the products.
    document.addEventListener('click', (event) => {
        const chip = event.target.closest('a[data-narrow]');

        if (!chip || event.metaKey || event.ctrlKey || event.shiftKey) {
            return;
        }
        event.preventDefault();

        const [param, value] = chip.dataset.narrow.split(':');
        const on = chip.getAttribute('aria-current') !== 'true';
        const input = root.querySelector(`[data-param="${param}"][value="${value}"]`);

        if (input) {
            input.checked = on;
        }
        markQuick(chip, on);
        load(buildUrl(), { scroll: true });
    });

    window.addEventListener('popstate', () => load(location.href, { push: false }));

    if (saved.hidden) {
        root.dataset.filters = 'hidden';
    }
    applyGroups();
})();