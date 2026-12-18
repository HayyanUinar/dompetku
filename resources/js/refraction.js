/**
 * Liquid Glass Rim Refraction (Chromium backdrop-filter SVG displacement)
 * Gracefully degrades to crisp frosted blur on Firefox/Safari and respects
 * prefers-reduced-transparency & prefers-reduced-motion.
 */
(function initLiquidGlassRefraction() {
  if (typeof window === 'undefined') return;

  const reduceTransparency = window.matchMedia('(prefers-reduced-transparency: reduce)').matches;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isChromium = !!window.chrome && !/Firefox|Safari/.test(navigator.userAgent.replace(/Chrome|Chromium|Edg/g, ''));

  if (reduceTransparency || reduceMotion || !isChromium) return;

  const svgNS = 'http://www.w3.org/2000/svg';
  const svg = document.createElementNS(svgNS, 'svg');
  svg.setAttribute('aria-hidden', 'true');
  svg.style.cssText = 'position:fixed;width:0;height:0;pointer-events:none;overflow:hidden;';

  svg.innerHTML = `
    <defs>
      <filter id="liquid-glass-refract" x="0%" y="0%" width="100%" height="100%" color-interpolation-filters="sRGB">
        <feTurbulence type="fractalNoise" baseFrequency="0.012 0.018" numOctaves="1" seed="7" result="noise"/>
        <feGaussianBlur in="noise" stdDeviation="2.5" result="smoothNoise"/>
        <feDisplacementMap in="SourceGraphic" in2="smoothNoise" scale="7" xChannelSelector="R" yChannelSelector="G"/>
      </filter>
    </defs>
  `;

  document.addEventListener('DOMContentLoaded', () => {
    document.body.appendChild(svg);
    document.querySelectorAll('[data-refract]').forEach((el) => {
      el.style.backdropFilter = 'url(#liquid-glass-refract) saturate(185%) blur(24px)';
      el.style.webkitBackdropFilter = 'saturate(185%) blur(24px)';
    });
  });
})();