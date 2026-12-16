const REDUCED_MOTION_QUERY = '(prefers-reduced-motion: reduce)';

let sharedObserver = null;

function getObserver() {
  if (sharedObserver) return sharedObserver;
  if (typeof IntersectionObserver === 'undefined') return null;

  sharedObserver = new IntersectionObserver(
    (entries) => {
      for (const entry of entries) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          sharedObserver.unobserve(entry.target);
        }
      }
    },
    {
      threshold: 0.08,
      rootMargin: '0px 0px -48px 0px',
    }
  );

  return sharedObserver;
}

/**
 * Vue directive: v-reveal or v-reveal="{ delay: 120, variant: 'up' | 'fade' | 'scale' }"
 * Uses a single shared IntersectionObserver and respects prefers-reduced-motion.
 */
export const vReveal = {
  mounted(el, binding) {
    const opts = typeof binding.value === 'object' && binding.value !== null
      ? binding.value
      : { delay: typeof binding.value === 'number' ? binding.value : 0 };

    const variant = opts.variant || 'up';
    const delay = Number(opts.delay) || 0;

    el.classList.add('reveal-el', `reveal-${variant}`);
    if (delay > 0) {
      el.style.setProperty('--reveal-delay', `${delay}ms`);
    }

    const prefersReduced =
      typeof window !== 'undefined' &&
      window.matchMedia &&
      window.matchMedia(REDUCED_MOTION_QUERY).matches;

    const observer = getObserver();
    if (prefersReduced || !observer) {
      el.classList.add('is-revealed');
      return;
    }

    observer.observe(el);
  },

  unmounted(el) {
    sharedObserver?.unobserve(el);
  },
};
