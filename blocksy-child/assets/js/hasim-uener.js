(() => {
  'use strict';

  const root = document.querySelector('[data-about-story]');
  if (!root) {
    return;
  }

  const steps = Array.from(root.querySelectorAll('[data-about-step]'));
  const indexLinks = Array.from(document.querySelectorAll('.about-index a[href^="#"]'));

  if (!steps.length) {
    return;
  }

  let currentId = '';
  let ticking = false;

  const applyActive = (step) => {
    if (!step || step.id === currentId) {
      return;
    }

    currentId = step.id;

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

  const updateActiveStep = () => {
    ticking = false;

    const triggerY = window.innerHeight * 0.35;
    const atBottom =
      window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;

    let active = steps[0];

    if (atBottom) {
      active = steps[steps.length - 1];
    } else {
      for (const step of steps) {
        if (step.getBoundingClientRect().top <= triggerY) {
          active = step;
        }
      }
    }

    applyActive(active);
  };

  const scheduleUpdate = () => {
    if (ticking) {
      return;
    }

    ticking = true;
    window.requestAnimationFrame(updateActiveStep);
  };

  window.addEventListener('scroll', scheduleUpdate, { passive: true });
  window.addEventListener('resize', scheduleUpdate, { passive: true });
  window.addEventListener('hashchange', scheduleUpdate);
  updateActiveStep();
})();
