/* ظهور العناصر (.rv) بالتدريج عند التمرير */
import { $$ } from '../core/dom.js';

const io = new IntersectionObserver(es => {
  es.filter(e => e.isIntersecting).forEach((e, i) => {
    const el = e.target, sib = el.parentElement ? [...el.parentElement.children].filter(x => x.classList.contains("rv")) : [];
    const k = sib.length > 1 ? sib.indexOf(el) % 6 : i;
    el.style.setProperty("--d", (Math.max(0, k) * 90) + "ms");
    el.classList.add("in"); io.unobserve(el);
  });
}, { threshold: .12, rootMargin: "0px 0px -6% 0px" });

export const watch = () => $$(".rv:not(.in)").forEach(el => io.observe(el));
