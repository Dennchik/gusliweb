(() => {
  const scene = document.querySelector('[data-gw-hero-scene]');
  if (!scene || !('IntersectionObserver' in window)) return;

  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let inView = false;

  function update() {
    const shouldPlay = inView && !document.hidden && !motion.matches;
    if (shouldPlay) scene.classList.add('is-ready');
    scene.classList.toggle('is-playing', shouldPlay);
  }

  const observer = new IntersectionObserver(([entry]) => {
    inView = entry.isIntersecting && entry.intersectionRatio >= 0.15;
    update();
  }, { threshold: [0, 0.15] });

  observer.observe(scene);
  motion.addEventListener('change', update);
  document.addEventListener('visibilitychange', update);
})();
