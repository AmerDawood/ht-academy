/* الصفحة الرئيسية: الأكثر طلبًا، الدورات، لوحة الطالب، رحلة التعلّم، الاختبار */
import { $, $$, esc, store } from '../core/dom.js';
import { C, CATS, img, url } from '../core/data.js';
import { card } from '../components/course-card.js';
import { watch } from '../components/reveal.js';

export default function init() {
  const rk = $("#trend");
  rk.innerHTML = C.filter(c => c.hot).sort((a, b) => a.hot - b.hot).map((c, i) => `<a class="rk" href="${url.course(c.id)}"><span class="n" aria-hidden="true">${i + 1}</span><div class="p"><img src="${img(c.img, 1)}" alt="" loading="lazy"><div><b>${esc(c.t)}</b><small>${esc(c.mode)} · ${c.hours} ساعة</small></div></div></a>`).join("");
  $$(".rnav button").forEach(b => b.addEventListener("click", () => { const w = (rk.querySelector(".rk")?.offsetWidth || 250) + 20; rk.scrollBy({ left: (b.dataset.d === "n" ? -1 : 1) * w * 2, behavior: "smooth" }); }));
  rk.addEventListener("keydown", e => { if (e.key === "ArrowLeft") rk.scrollBy({ left: -260, behavior: "smooth" }); if (e.key === "ArrowRight") rk.scrollBy({ left: 260, behavior: "smooth" }); });

  const chips = $("#home-chips"), grid = $("#home-grid");
  chips.innerHTML = [{ id: "all", t: "الكل" }, ...CATS].map((c, i) => `<button class="chip" aria-pressed="${i === 0}" data-c="${c.id}">${esc(c.t)}</button>`).join("");
  const draw = c => { grid.innerHTML = C.filter(x => c === "all" || x.cat === c).slice(0, 6).map(card).join(""); watch(); };
  chips.addEventListener("click", e => { const b = e.target.closest(".chip"); if (!b) return; $$(".chip", chips).forEach(x => x.setAttribute("aria-pressed", x === b)); draw(b.dataset.c); });
  draw("all");

  $("#hsearch").addEventListener("submit", e => { e.preventDefault(); store.set("q", $("#hq").value.trim()); location.href = url.courses(); });

  // dashboard tabs
  const tabs = $$("[data-tab]");
  tabs.forEach(t => t.addEventListener("click", () => {
    tabs.forEach(x => x.setAttribute("aria-selected", x.dataset.tab === t.dataset.tab));
    $$(".app .pane").forEach(p => p.classList.toggle("on", p.id === "p-" + t.dataset.tab));
  }));

  // timeline progress
  const tl = $(".tl"), fill = $(".tl .fill"), sts = $$(".st");
  const prog = () => {
    const r = tl.getBoundingClientRect(), mid = innerHeight * .55;
    const h = Math.max(0, Math.min(r.height, mid - r.top));
    fill.style.height = h + "px";
    sts.forEach(s => { const n = $(".nd", s).getBoundingClientRect(); s.classList.toggle("on", n.top < mid); });
  };
  addEventListener("scroll", prog, { passive: true }); addEventListener("resize", prog); prog();

  // quiz
  $$(".quiz .o").forEach(o => o.addEventListener("click", () => {
    $$(".quiz .o").forEach(x => x.classList.remove("y", "n"));
    const y = o.dataset.ok === "1"; o.classList.add(y ? "y" : "n");
    $(".quiz .fb").textContent = y ? "إجابة صحيحة: المعدل الموصى به 100 إلى 120 ضغطة في الدقيقة." : "حاول مرة أخرى.";
  }));
}
