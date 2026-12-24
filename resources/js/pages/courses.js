/* صفحة كل الدورات: البحث والفلاتر والترتيب */
import { $, $$, ic, esc, store } from '../core/dom.js';
import { C, CATS, MODES, LEVELS, catName } from '../core/data.js';
import { card } from '../components/course-card.js';
import { watch } from '../components/reveal.js';
import { t } from "../core/i18n.js";

export default function init() {
  const st = Object.assign({ q: "", cat: [], mode: [], lvl: [], sort: "pop" }, store.get("f", {}));
  const sq = store.get("q", ""); if (sq) { st.q = sq; store.set("q", ""); }
  const groups = [["cat", t("التخصص"), CATS.map(c => [c.id, c.t])], ["mode", t("نمط الدراسة"), MODES.map(m => [m, m])], ["lvl", t("المستوى"), LEVELS.map(l => [l, l])]];
  $("#fgroups").innerHTML = groups.map(([k, tx, opts]) => `<div class="fg"><h4>${tx}</h4>${opts.map(([v, l]) => `<label class="ck"><input type="checkbox" id="f-${k}-${v}" data-k="${k}" value="${esc(v)}">${esc(l)}<span class="c">${C.filter(c => c[k] === v).length}</span></label>`).join("")}</div>`).join("");
  const q = $("#fq"), sort = $("#fsort");
  const sync = () => { q.value = st.q; sort.value = st.sort; $$("[data-k]").forEach(i => i.checked = st[i.dataset.k].includes(i.value)); };
  const render = () => {
    store.set("f", st);
    const tx = st.q.toLowerCase();
    let list = C.filter(c => (!tx || (c.t + c.en + c.d + catName(c.cat)).toLowerCase().includes(tx)) && ["cat", "mode", "lvl"].every(k => !st[k].length || st[k].includes(c[k])));
    const sorters = { pop: (a, b) => (a.hot || 99) - (b.hot || 99), low: (a, b) => a.price - b.price, high: (a, b) => b.price - a.price, short: (a, b) => a.hours - b.hours };
    list.sort(sorters[st.sort]);
    $("#count").textContent = list.length;
    $("#cgrid").innerHTML = list.map(card).join("");
    $("#cempty").hidden = list.length > 0;
    const act = [...(st.q ? [["q", st.q, (t("بحث:")+" ") + st.q]] : []), ...["cat", "mode", "lvl"].flatMap(k => st[k].map(v => [k, v, k === "cat" ? catName(v) : v]))];
    $("#active").innerHTML = act.map(([k, v, l]) => `<button data-rk="${k}" data-rv="${esc(v)}">${esc(l)} ${ic("x")}</button>`).join("");
    $("#fcount").textContent = act.length ? `(${act.length})` : "";
    watch();
  };
  q.addEventListener("input", () => { st.q = q.value.trim(); render(); });
  sort.addEventListener("change", () => { st.sort = sort.value; render(); });
  $("#fgroups").addEventListener("change", e => { const i = e.target; const a = st[i.dataset.k]; i.checked ? a.push(i.value) : a.splice(a.indexOf(i.value), 1); render(); });
  $("#active").addEventListener("click", e => { const b = e.target.closest("button"); if (!b) return; const k = b.dataset.rk; if (k === "q") st.q = ""; else st[k] = st[k].filter(v => v !== b.dataset.rv); sync(); render(); });
  $$(".freset").forEach(b => b.addEventListener("click", () => { Object.assign(st, { q: "", cat: [], mode: [], lvl: [] }); sync(); render(); }));
  $("#fopen").addEventListener("click", () => $(".filters").classList.add("open"));
  $("#fclose").addEventListener("click", () => $(".filters").classList.remove("open"));
  // (export hook of the old preview removed)
  //addEventListener("claude:export", e => e.detail?.setRows?.("#cgrid", C.map(c => ({ "الدورة": c.t, "التخصص": catName(c.cat), "النمط": c.mode, "المستوى": c.lvl, "الساعات": c.hours, "السعر": c.price + " ₪" }))));
  sync(); render();
}
