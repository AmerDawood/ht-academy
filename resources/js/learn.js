/*
 * صفحة الدورة للطالب (زي Udemy): بتعرض خطوة وحدة كل مرة (#l12 درس، #t3 مهمة)،
 * بتحفظ آخر خطوة فتحها، بتعلّم الدروس كمكتملة، وبتسلّم المهام. المحتوى جاي من Blade (pages/student/learn).
 */
import './dashboard/table-labels.js';
import { send, $, $$, toast, showErrors } from './dashboard/api.js';

const lr = $("#lr");
const steps = $$(".step");
const keys = steps.map(s => s.dataset.key);
const done = new Set(JSON.parse(lr.dataset.done || "[]"));
const total = +lr.dataset.total;
const stepUrl = k => `${lr.dataset.stepUrl}/${k}`;
let cur = null, visitT;
const curr = $("#curr"), scrim = $("#cScrim");
function closeCurr() { curr.classList.remove("open"); scrim.classList.remove("on"); }

const kind = k => (k || "")[0] === "t" ? "task" : "lesson";

function ring() {
  const pct = total ? Math.floor(done.size / total * 100) : 0;
  $("#pPct").textContent = pct + "%";
  $("#pDone").textContent = done.size;
  const r = $("#pRing"); r.dataset.p = pct;
  requestAnimationFrame(() => r.querySelector(".vl").style.strokeDashoffset = 377 * (1 - pct / 100));
  $$(".sec").forEach(s => { const ks = JSON.parse(s.dataset.keys || "[]"); const el = $(".sd", s); if (el) el.textContent = ks.filter(k => done.has(k)).length; });
  $$(".it[data-key]").forEach(li => {
    const on = done.has(li.dataset.key); li.classList.toggle("ok", on);
    const b = $("button.ck", li); if (b) b.setAttribute("aria-pressed", on);
  });
  return pct;
}

function media(step, on) {
  $$("iframe[data-src], video[data-src]", step).forEach(m => {
    if (on) { if (!m.getAttribute("src")) m.src = m.dataset.src; }
    else if (m.tagName === "IFRAME") m.removeAttribute("src"); // بيوقف الفيديو
    else m.pause();
  });
}

function controls() {
  const i = keys.indexOf(cur);
  $("#prev").disabled = i <= 0;
  $("#next").disabled = i >= keys.length - 1;
  $("#sPos").textContent = `الخطوة ${i + 1} من ${keys.length}`;
  const b = $("#doneBtn"), label = $("span", b);
  if (kind(cur) === "task") {
    b.classList.toggle("is-done", done.has(cur));
    label.textContent = done.has(cur) ? "سلّمت المهمة، كمّل" : (i >= keys.length - 1 ? "سلّم المهمة لتكمل" : "تخطّاها هلأ وكمّل");
  } else {
    b.classList.toggle("is-done", done.has(cur));
    label.textContent = done.has(cur) ? (i >= keys.length - 1 ? "مكتملة" : "مكتملة، التالي") : (i >= keys.length - 1 ? "علّمها مكتملة" : "علّمها مكتملة وكمّل");
  }
}

function go(k, push = true) {
  if (!keys.includes(k)) k = lr.dataset.start || keys[0];
  if (!k) return;
  if (cur && cur !== k) { const old = $("#s-" + cur); if (old) { old.hidden = true; media(old, false); } }
  cur = k;
  const s = $("#s-" + k); s.hidden = false; media(s, true);
  $$(".it[data-key]").forEach(li => li.toggleAttribute("aria-current", false));
  const li = $(`.it[data-key="${k}"]`);
  if (li) { li.setAttribute("aria-current", "step"); li.closest("details").open = true; li.scrollIntoView({ block: "nearest" }); }
  if (push && location.hash.slice(1) !== k) history.replaceState(null, "", "#" + k);
  controls(); closeCurr();
  window.scrollTo({ top: 0, behavior: "smooth" });
  // آخر خطوة فتحها (عشان «تابع التعلّم» يرجّعه لهون)
  clearTimeout(visitT); visitT = setTimeout(() => send("POST", stepUrl(k)), 600);
}

async function mark(k, on) {
  const r = await send("POST", stepUrl(k), { done: on });
  if (!r.ok) { toast(r.message); return false; }
  done.clear(); (r.data.done || []).forEach(x => done.add(x));
  const before = ring();
  if (on && before === 100) toast("خلّصت كل خطوات الدورة! الإدارة بتراجع وبتصدر شهادتك.");
  controls();
  return true;
}

if (keys.length) {
  $("#prev").addEventListener("click", () => go(keys[keys.indexOf(cur) - 1]));
  $("#next").addEventListener("click", () => go(keys[keys.indexOf(cur) + 1]));
  $("#doneBtn").addEventListener("click", async () => {
    const i = keys.indexOf(cur), nxt = keys[i + 1];
    if (kind(cur) === "lesson" && !done.has(cur)) { if (!(await mark(cur, true))) return; }
    if (kind(cur) === "task" && !done.has(cur) && !nxt) { $("#s-" + cur + " textarea")?.focus(); return; }
    if (nxt) go(nxt);
  });
  addEventListener("hashchange", () => { const k = location.hash.slice(1); if (k !== cur) go(k, false); });
  go(location.hash.slice(1), true);
  ring();
}

/* علامة الإكمال جنب كل درس بالقائمة */
document.addEventListener("click", async e => {
  const b = e.target.closest("button[data-toggle]"); if (!b) return;
  const k = b.dataset.toggle; b.disabled = true;
  await mark(k, !done.has(k));
  b.disabled = false;
});

/* الفيديو المرفوع: لما يخلص بيتعلّم الدرس مكتمل */
$$("video[data-src]").forEach(v => v.addEventListener("ended", () => { const k = v.closest(".step").dataset.key; if (!done.has(k)) mark(k, true); }));

/* تسليم المهام */
$$(".tform").forEach(f => {
  const drop = $(".drop", f), inp = $("input[type=file]", f);
  inp.addEventListener("change", () => { drop.classList.toggle("has", !!inp.files.length); if (inp.files.length) $("span", drop).textContent = inp.files[0].name; });
  f.addEventListener("submit", async e => {
    e.preventDefault();
    const btn = $("button[type=submit]", f); btn.disabled = true;
    const fd = new FormData(f); if (!inp.files.length) fd.delete("file");
    const r = await send("POST", `${lr.dataset.taskUrl}/${f.dataset.task}`, fd);
    btn.disabled = false; showErrors(f, r.errors);
    if (!r.ok) { if (r.message && !Object.keys(r.errors).length) toast(r.message); return; }
    toast("وصل تسليمك للمدرّب.");
    setTimeout(() => location.reload(), 800);
  });
});
document.addEventListener("click", e => {
  const b = e.target.closest("[data-edit-sub]"); if (!b) return;
  const f = $(".tform", b.closest(".step")); f.hidden = false; b.hidden = true; $("textarea", f).focus();
});

/* تبويبات «عن الدورة» */
$$(".tabs [data-tab]").forEach(t => t.addEventListener("click", () => {
  $$(".tabs [data-tab]").forEach(x => { x.setAttribute("aria-selected", x === t); $("#" + x.dataset.tab).hidden = x !== t; });
}));

/* قائمة الأقسام على الجوال */
$("#currBtn").addEventListener("click", () => { curr.classList.add("open"); scrim.classList.add("on"); });
$("#currX").addEventListener("click", closeCurr);
scrim.addEventListener("click", closeCurr);
addEventListener("keydown", e => { if (e.key === "Escape") closeCurr(); });
