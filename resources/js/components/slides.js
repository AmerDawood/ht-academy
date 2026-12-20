/* شرائح الصور في صفحات الدخول وإنشاء الحساب */
import { $, $$ } from '../core/dom.js';

export default function initSlides() {
  const tr = $(".slides .track");
  if (!tr) return;
  const dots = $$(".dots button"), sl = $$(".sl", tr);
  const goS = i => sl[i].scrollIntoView({ behavior: "smooth", block: "nearest", inline: "center" });
  dots.forEach((d, i) => d.addEventListener("click", () => goS(i)));
  const so = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { const i = sl.indexOf(e.target); dots.forEach((d, k) => d.setAttribute("aria-current", k === i)); } }), { root: tr, threshold: .6 });
  sl.forEach(s => so.observe(s));
  let cur = 0; const auto = setInterval(() => { if (matchMedia("(prefers-reduced-motion:reduce)").matches) return clearInterval(auto); cur = (cur + 1) % sl.length; tr.scrollTo({ left: sl[cur].offsetLeft - tr.offsetLeft, behavior: "smooth" }); }, 4500);
  tr.addEventListener("pointerdown", () => clearInterval(auto), { once: true });
}
