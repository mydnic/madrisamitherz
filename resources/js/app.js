import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Cross-page anchors (/#kontakt): RaiseNow embed + lazy images grow after the
// browser's initial hash jump, pushing the target down. Re-pin until user takes over.
const target = location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)));
if (target) {
    const pin = () => target.scrollIntoView({ behavior: 'instant' });
    const ro = new ResizeObserver(pin);
    const stop = () => ro.disconnect();
    ro.observe(document.body);
    ['wheel', 'touchstart', 'keydown', 'mousedown'].forEach((e) => addEventListener(e, stop, { once: true, passive: true }));
    setTimeout(stop, 5000); // ponytail: fixed window, extend if RaiseNow loads slower on bad networks
}
