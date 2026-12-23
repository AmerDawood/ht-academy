/*
 * لوحة الطالب: التنقل بين الأقسام (#overview, #courses ...)، القائمة، الإشعارات، الفلاتر،
 * التقديم على دورة، الدعم، والإعدادات. المحتوى نفسه جاي من Laravel (resources/views/sections/student).
 */
import { send, $, $$, toast, showErrors, failed } from './api.js';
import { formErrors } from '../components/alert.js';
import { confirmBox } from '../components/alert.js';
import { initPhones, phoneValue } from '../components/phone.js';
import { t } from "../core/i18n.js";

initPhones();

const R = (window.HTA && window.HTA.routes) || {};

/* animations: bars, rings, chart */
function anim() {
  requestAnimationFrame(() => requestAnimationFrame(() => {
    $$(".view.on [data-w]").forEach(i => i.style.width = i.dataset.w + "%");
    $$(".view.on [data-h]").forEach(i => i.style.height = i.dataset.h + "%");
    $$(".view.on .ring").forEach(r => r.querySelector(".vl").style.strokeDashoffset = 377 * (1 - r.dataset.p / 100));
  }));
}

/* routing */
const links = $$(".sb nav a[data-v]");
const ids = links.map(a => a.dataset.v).filter(v => $("#v-" + v));
function show() {
  const h = location.hash.slice(1), v = ids.includes(h) ? h : "overview";
  $$(".view").forEach(s => s.classList.toggle("on", s.id === "v-" + v));
  links.forEach(a => { if (a.dataset.v === v) a.setAttribute("aria-current", "page"); else a.removeAttribute("aria-current"); });
  const l = links.find(a => a.dataset.v === v);
  $("#vtitle").textContent = l ? l.dataset.title : t("نظرة عامة");
  const back = $("#vback"); if (back) back.hidden = v === "overview";
  $$(".view:not(.on) [data-w]").forEach(i => i.style.width = 0);
  $$(".view:not(.on) [data-h]").forEach(i => i.style.height = 0);
  $$(".view:not(.on) .ring .vl").forEach(c => c.style.strokeDashoffset = 377);
  closeSb(); window.scrollTo({ top: 0 }); anim();
}
addEventListener("hashchange", show);

/* greeting */
const hr = new Date().getHours(), g = $("#greet");
g.textContent = (hr < 12 ? t("صباح الخير") : t("مساء الخير")) + (g.dataset.name ? (t("،")+" ") + g.dataset.name : "");

/* sidebar drawer */
const sb = $("#sb"), sc = $("#scrim");
function closeSb() { sb.classList.remove("open"); sc.classList.remove("on"); }
$("#burger").addEventListener("click", () => { sb.classList.add("open"); sc.classList.add("on"); });
$("#sbx").addEventListener("click", closeSb);
sc.addEventListener("click", closeSb);
addEventListener("keydown", e => { if (e.key === "Escape") { closeSb(); $("#pop").classList.remove("open"); closeModal(); } });

/* notifications */
$("#bell").addEventListener("click", e => {
  e.stopPropagation();
  const p = $("#pop"); p.classList.toggle("open");
  $("#bell").setAttribute("aria-expanded", p.classList.contains("open"));
});
document.addEventListener("click", e => {
  if (!e.target.closest("#pop,#bell") || e.target.closest("#pop a")) $("#pop").classList.remove("open");
});
$("#readall")?.addEventListener("click", async () => {
  $("#bell .dt")?.remove(); $("#pop").classList.remove("open");
  if ((await send("POST", R.seen)).ok) toast("تم تعليم الإشعارات كمقروءة.");
});

/* filters: الأزرار بتفلتر البطاقات حسب data-* */
function chips(bar, items, attr, empty) {
  if (!bar) return;
  bar.addEventListener("click", e => {
    const b = e.target.closest(".chip"); if (!b) return;
    $$(".chip", bar).forEach(x => x.setAttribute("aria-pressed", x === b));
    let n = 0;
    $$(items).forEach(c => { const on = b.dataset.f === "all" || c.dataset[attr] === b.dataset.f; c.hidden = !on; if (on) n++; });
    if (empty) $(empty).hidden = n > 0;
    if (bar.id === "mFilter") $("#mCount").innerHTML = `<span class="en">${n}</span> ${t("ملف")}`;
    anim();
  });
}
chips($("#cFilter"), "#cGrid .cc", "st", "#cEmpty");
chips($("#xFilter"), "#xGrid .xc", "cat");
chips($("#mFilter"), "#mList .li", "c");

/* search: بيفلتر الدورات والمواد بالاسم */
$("#q").addEventListener("keydown", e => {
  if (e.key !== "Enter") return;
  const q = e.target.value.trim();
  const match = el => !q || (el.dataset.q || "").includes(q);
  let hit = null;
  [["courses", "#cGrid .cc"], ["materials", "#mList .li"], ["explore", "#xGrid .xc"]].forEach(([v, sel]) => {
    const els = $$(sel); els.forEach(el => el.hidden = !match(el));
    if (!hit && q && els.some(match)) hit = v;
  });
  $$(".chips .chip").forEach(c => c.setAttribute("aria-pressed", c.dataset.f === "all"));
  if (!q) return;
  if (hit && ids.includes(hit)) { location.hash = hit; toast(`${t("نتائج البحث عن «")}${q}»`, "info"); }
  else toast(`${t("ما لقينا شي باسم «")}${q}»`, "info");
});

/* apply modal: التقديم على دورة */
const mdl = $("#applyMdl");
function closeModal() {
  if (!mdl || mdl.hidden) return;
  mdl.classList.remove("on"); document.body.style.overflow = "";
  setTimeout(() => { mdl.hidden = true; }, 200);
}
document.addEventListener("click", e => {
  const b = e.target.closest("[data-apply]");
  if (b && mdl) {
    $("#apImg").src = b.dataset.img; $("#apT").textContent = b.dataset.title; $("#apMeta").textContent = b.dataset.meta;
    $("#apPrice").textContent = b.dataset.price; $("#apUrl").href = b.dataset.url;
    const f = $("#applyForm"); f.course.value = b.dataset.apply; f.note.value = ""; f.receipt.value = "";
    f.receipt._up?.reset(); f.receipt.closest(".up")?.classList.remove("bad"); showErrors(f, {});
    mdl.hidden = false; requestAnimationFrame(() => mdl.classList.add("on"));
    document.body.style.overflow = "hidden";
    setTimeout(() => $("#apBtn").focus(), 60);
    return;
  }
  if (mdl && (e.target === mdl || e.target.closest("[data-close]"))) closeModal();
});
$("#applyForm")?.addEventListener("submit", async e => {
  e.preventDefault();
  const f = e.target, btn = $("#apBtn"); btn.disabled = true;
  if (!f.receipt.files.length) { const er = { receipt: t("ارفع صورة إشعار الدفع عشان نقدر نقبل طلبك") }; showErrors(f, er); f.receipt.closest(".up")?.classList.add("bad"); btn.disabled = false; formErrors(er); return; }
  const r = await send("POST", R.apply, new FormData(f));
  btn.disabled = false;
  if (!r.ok) { failed(r, t("ما قدرنا نبعت الطلب."), f); return; }
  closeModal(); toast("وصل طلبك! الإدارة بتراجعه وبتبلغك.");
  setTimeout(() => { location.hash = "overview"; location.reload(); }, 900);
});

$("#apRcpt")?.addEventListener("change", e => { e.target.closest(".up")?.classList.remove("bad"); showErrors($("#applyForm"), {}); });

/* إلغاء طلب قيد المراجعة: بنتأكد بنافذة قبل الإلغاء */
document.addEventListener("click", async e => {
  const b = e.target.closest("[data-cancel]"); if (!b) return;
  if (!(await confirmBox({ title: t("تلغي طلب التسجيل؟"), text: `${t("طلبك لدورة «")}${b.dataset.title}${t("» رح ينلغى، وبتقدر تقدّم من جديد بعدين.")}`, confirm: t("إلغاء الطلب"), cancel: t("رجوع"), icon: "warning", danger: true }))) return;
  b.disabled = true;
  const r = await send("POST", `${R.cancel}/${b.dataset.cancel}/cancel`);
  if (!r.ok) { b.disabled = false; failed(r); return; }
  toast(`${t("انلغى طلبك لدورة «")}${b.dataset.title}».`);
  setTimeout(() => location.reload(), 700);
});

/* نسخ رقم الشهادة */
document.addEventListener("click", async e => {
  const b = e.target.closest("[data-copy]"); if (!b) return;
  try { await navigator.clipboard.writeText(b.dataset.copy); toast("انسخ رقم الشهادة."); } catch { toast(b.dataset.copy, "info"); }
});

/* forms */
function form(id, method, url, done) {
  const f = $(id); if (!f) return;
  f.addEventListener("submit", async e => {
    e.preventDefault();
    const btn = $("button[type=submit]", f); btn.disabled = true;
    const body = Object.fromEntries(new FormData(f));
    $$("input[data-intl][name]", f).forEach(i => { body[i.name] = phoneValue(i); });
    const r = await send(method, url, body);
    btn.disabled = false;
    showErrors(f, r.errors);
    if (!r.ok) { failed(r); return; }
    done(f, r.data);
  });
}
form("#supForm", "POST", R.support, () => { toast("وصلت رسالتك، وبنرد عليك قريبًا."); setTimeout(() => { location.hash = "support"; location.reload(); }, 900); });
form("#setForm", "PUT", R.profile, () => { toast("انحفظت بياناتك."); setTimeout(() => location.reload(), 900); });
form("#pwForm", "PUT", R.password, f => { f.reset(); toast("تغيّرت كلمة السر."); });

/* أول دخول لحساب انعمل من طلب تسجيل: كلمة سر إجبارية (النافذة ما بتتسكّر قبل الحفظ) */
const pw = $("#pwSet");
if (pw) {
  document.body.style.overflow = "hidden";
  requestAnimationFrame(() => pw.classList.add("on"));
  setTimeout(() => $("input[name=password]", pw).focus(), 300);
  $("#pwSetForm").addEventListener("submit", async e => {
    e.preventDefault();
    const f = e.target, btn = $("button[type=submit]", f); btn.disabled = true;
    const r = await send("POST", R.setPassword, Object.fromEntries(new FormData(f)));
    btn.disabled = false; showErrors(f, r.errors);
    if (!r.ok) { failed(r); return; }
    pw.classList.remove("on"); document.body.style.overflow = "";
    setTimeout(() => pw.remove(), 250);
    toast("تمام، صار لحسابك كلمة سر. بتدخل فيها مع بريدك.");
  });
}

/* topbar border on scroll */
addEventListener("scroll", () => $("#tb").classList.toggle("scr", scrollY > 8), { passive: true });

show();
