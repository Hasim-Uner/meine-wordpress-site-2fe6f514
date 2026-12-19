/* Nur die Illustration folgt der Lesekante. Die Preise erscheinen einmal. */
(() => {
  const story = document.querySelector('.wd-sequence[data-motion="linie"]');
  if (!story || !window.IntersectionObserver || navigator.connection?.saveData) return;

  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  if (reduce.matches) return;

  const chapters = [...story.querySelectorAll('li')];
  const prices = document.querySelector('.wd-quote [data-motion="aufbau"]');
  const observer = new IntersectionObserver(entries => {
    if (reduce.matches) return;
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;
      if (entry.target === prices) {
        prices.classList.add('wd-seen');
        observer.unobserve(prices);
      } else {
        story.dataset.step = chapters.indexOf(entry.target) + 1;
      }
    }
  }, { rootMargin: '-59% 0px -40%' });

  chapters.forEach(item => observer.observe(item));
  if (prices) observer.observe(prices);
  story.dataset.step = 1;
  reduce.addEventListener?.('change', () => {
    observer.disconnect();
    prices?.classList.remove('wd-seen');
    delete story.dataset.step;
  }, { once: true });
})();
