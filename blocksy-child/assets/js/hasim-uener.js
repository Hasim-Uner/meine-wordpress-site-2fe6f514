(() => {
  'use strict';

  const root = document.querySelector('[data-about-story]');
  if (!root || !('IntersectionObserver' in window)) {
    return;
  }

  const steps = Array.from(root.querySelectorAll('[data-about-step]'));
  const indexLinks = Array.from(document.querySelectorAll('.about-index a[href^="#"]'));

  if (!steps.length) {
    return;
  }

  const setActive = (step) => {
    if (!step) {
      return;
    }

    steps.forEach((item) => {
      item.classList.toggle('aktiv', item === step);
    });

    const targetHref = `#${step.id}`;
    indexLinks.forEach((link) => {
      const isCurrent = link.getAttribute('href') === targetHref;
      link.classList.toggle('is-current', isCurrent);

      if (isCurrent) {
        link.setAttribute('aria-current', 'location');
      } else {
        link.removeAttribute('aria-current');
      }
    });
  };

  const visible = new Map();

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          visible.set(entry.target, entry.intersectionRatio);
        } else {
          visible.delete(entry.target);
        }
      });

      if (!visible.size) {
        return;
      }

      const active = Array.from(visible.entries())
        .sort((a, b) => b[1] - a[1])[0][0];

      setActive(active);
    },
    {
      rootMargin: '-22% 0px -48% 0px',
      threshold: [0.08, 0.25, 0.5],
    }
  );

  steps.forEach((step) => observer.observe(step));
  setActive(steps[0]);
})();
