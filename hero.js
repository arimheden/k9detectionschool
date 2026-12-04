document.addEventListener('DOMContentLoaded', () => {
  // Respect user's reduced motion preference
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const hero = document.querySelector('.hero');
  const layers = document.querySelectorAll('.hero-layer');
  let ticking = false;

  function updateParallax() {
    const scrollY = window.scrollY;
    const heroHeight = hero.offsetHeight;

    // Only animate while the hero is visible in the viewport
    if (scrollY <= heroHeight) {
      layers.forEach((layer) => {
        const speed = parseFloat(layer.dataset.speed) || 0;
        const yOffset = scrollY * speed;
        layer.style.transform = `translate3d(0, ${yOffset}px, 0)`;
      });
    }

    ticking = false;
  }

  window.addEventListener('scroll', () => {
    if (!ticking) {
      window.requestAnimationFrame(updateParallax);
      ticking = true;
    }
  }, { passive: true });
});
