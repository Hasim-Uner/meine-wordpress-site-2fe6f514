/* Der Text bleibt die Quelle. Die Illustration folgt dem nächsten Kapitel. */
(() => {
  const story = document.querySelector('.wd-sequence');
  if (!story || !('IntersectionObserver' in window)) return;

  const chapters = [...story.querySelectorAll('.wd-chapters li')];
  const stage = story.querySelector('.wd-stage');
  let frame = 0;
  let active = -1;

  function update() {
    frame = 0;
    const screen = stage.getBoundingClientRect();
    const stacked = screen.width > story.clientWidth * 0.8;
    const line = stacked ? Math.max(innerHeight * 0.54, screen.bottom + (innerHeight - screen.bottom) * 0.4) : innerHeight * 0.52;
    let next = 0;
    chapters.forEach((chapter, i) => {
      if (chapter.getBoundingClientRect().top <= line) next = i;
    });
    if (next === active) return;
    active = next;
    story.dataset.step = String(active + 1);
    chapters.forEach((chapter, i) => chapter.classList.toggle('wd-current', i === active));
  }

  function schedule() {
    if (!frame) frame = requestAnimationFrame(update);
  }

  new IntersectionObserver(([entry]) => {
    if (entry.isIntersecting) {
      window.addEventListener('scroll', schedule, { passive: true });
      window.addEventListener('resize', schedule);
      schedule();
    } else {
      window.removeEventListener('scroll', schedule);
      window.removeEventListener('resize', schedule);
    }
  }).observe(story);
  story.classList.add('wd-ready');
  update();
})();
