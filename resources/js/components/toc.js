/* فهرس صفحات الشروط والخصوصية: يبيّن البند الحالي */
import { $, $$ } from '../core/dom.js';

export default function initToc() {
  const toc = $(".toc");
  if (!toc) return;
  const links = $$("a", toc);
  const so = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) links.forEach(a => a.classList.toggle("on", a.hash === "#" + e.target.id)); }), { rootMargin: "-30% 0px -60% 0px" });
  $$(".doc section").forEach(s => so.observe(s));
}
