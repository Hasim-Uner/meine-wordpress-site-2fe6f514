/* Die Enddarstellung steht im HTML. Nur Kapitel bleiben für den Rückweg beobachtet. */
(() => {
  const page = document.querySelector('[data-motion-page]');
  if (!page || !window.IntersectionObserver) return;

  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  const connection = navigator.connection;
  if (reduce.matches || connection?.saveData) return;

  const story = page.querySelector('[data-motion="linie"]');
  const chapters = story ? [...story.querySelectorAll('[data-motion-step]')] : [];
  function step(index) {
    story.dataset.step = index;
    story.style.setProperty('--fortschritt', index / chapters.length);
  }
  const groups = [...page.querySelectorAll('[data-motion="aufbau"]')];
  const initial = new Set(groups);
  const observer = new IntersectionObserver(entries => {
    if (!page.hasAttribute('data-motion-ready')) return;
    for (const {target, isIntersecting, boundingClientRect, rootBounds} of entries) {
      // Der erste Bericht enthält bereits die Geometrie, auch außerhalb
      // der Lesekante. Kein synchrones Layout beim Laden erzwingen.
      if (initial.delete(target) && (!rootBounds || boundingClientRect.top < rootBounds.bottom / .6)) {
        observer.unobserve(target);
        continue;
      }
      if (!isIntersecting) continue;
      if (target.dataset.motion === 'aufbau') {
        observer.unobserve(target);
        if (!target.matches(':focus-within')) target.dataset.motionSeen = '';
      } else {
        step(chapters.indexOf(target) + 1);
      }
    }
  }, { rootMargin: '-59% 0px -40%' });

  // Erst nach dem Opt-in dürfen zwei Dokumente einen Übergang aushandeln.
  const navigation = document.createElement('style');
  navigation.textContent = '@media (prefers-reduced-motion: no-preference) { @view-transition { navigation: auto; } }';
  document.head.append(navigation);
  if (story && chapters.length) {
    chapters.forEach(item => observer.observe(item));
    step(1);
  }
  page.dataset.motionReady = '';
  groups.forEach(group => {
    observer.observe(group);
    group.addEventListener('focusin', () => {
      observer.unobserve(group);
      delete group.dataset.motionSeen;
    }, { once: true });
  });

  function stop() {
    if (!reduce.matches && !connection?.saveData) return;
    observer.disconnect();
    navigation.remove();
    delete page.dataset.motionReady;
    if (story) {
      delete story.dataset.step;
      story.style.removeProperty('--fortschritt');
    }
    groups.forEach(group => delete group.dataset.motionSeen);
  }
  reduce.addEventListener?.('change', stop);
  connection?.addEventListener?.('change', stop);
})();
