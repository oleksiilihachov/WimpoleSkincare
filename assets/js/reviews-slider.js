/**
 * Horizontal sliders: arrows [data-scroll="#track-id"] and dots with a counter [data-pager="track-id"].
 */
document.querySelectorAll('[data-scroll]').forEach((button) => {
  button.addEventListener('click', () => {
    const track = document.querySelector(button.dataset.scroll);
    const card = track?.firstElementChild;

    if (!card) {
      return;
    }

    const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
    track.scrollBy({ left: (card.offsetWidth + gap) * Number(button.dataset.dir), behavior: 'smooth' });
  });
});

document.querySelectorAll('[data-pager]').forEach((pager) => {
  const track = document.getElementById(pager.dataset.pager);
  const dots = [...pager.querySelectorAll('i')];
  const count = pager.querySelector('[data-pager-count]');
  const pad = (number) => String(number).padStart(2, '0');

  if (!track || !dots.length) {
    return;
  }

  const update = () => {
    const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
    const step = track.firstElementChild.offsetWidth + gap;
    // The last cards never reach the left edge, so the end of the track counts as the last one.
    const atEnd = track.scrollLeft > 0 && track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
    const index = atEnd ? dots.length - 1 : Math.round(track.scrollLeft / step);

    dots.forEach((dot, i) => dot.classList.toggle('is-active', i === index));
    count.textContent = `${pad(index + 1)} / ${pad(dots.length)}`;
  };

  track.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
  window.addEventListener('resize', update);
  update();
});