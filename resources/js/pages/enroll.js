/* صفحة التسجيل في دورة (3 خطوات). الطلب بينحفظ (POST /enroll) وبيظهر بلوحة الإدارة → طلبات التسجيل */
import { $, $$, esc, ic, toast } from '../core/dom.js';
import { phoneValue, phoneOk } from '../components/phone.js';
import { C, MODES, MINE, catName, img, currentCourseId } from '../core/data.js';
import { mine } from '../components/course-card.js';
import { setErr, isMail, isPhone, popFieldErrors, showFail } from '../components/forms.js';
import { formErrors } from '../components/alert.js';
import { post } from '../core/api.js';
import { url } from '../core/data.js';
import { t, DATE_LOCALE } from "../core/i18n.js";

export default function init() {
  const sel = $("#ecourse");
  sel.innerHTML = C.map(c => `<option value="${c.id}">${esc(c.t)}${MINE[c.id] ? ` (${MINE[c.id] === "pending" ? t("تم التقديم") : t("مسجّل")})` : ""}</option>`).join("");
  const pre = C.find(c => c.id === currentCourseId()) || C.find(c => !MINE[c.id]); if (pre) sel.value = pre.id;
  /* دورة قدّم عليها من قبل: بنوقّف التسجيل عليها وبنوديه يتابع طلبه من لوحته */
  let taken = false;
  const check = () => {
    const id = sel.value, m = mine(id), s = MINE[id], box = $("#emine");
    taken = !!m;
    $$('.stp [data-go="1"]').forEach(b => { b.disabled = taken; });
    if (!m) { box.hidden = true; return; }
    const open = s === "active" || s === "graduated";
    const link = open ? [url.learn(id), t("ادخل الدورة")] : s === "pending" ? [url.dashboard() + "#payments", t("تابع طلبك من لوحتك")] : [url.dashboard() + "#support", t("تواصل مع الإدارة")];
    box.className = "mine-box " + m[0];
    box.innerHTML = `${ic(m[1])}<div><b>${m[2]}</b><small>${s === "pending" ? t("قدّمت على هالدورة من قبل وطلبك قيد المراجعة، فما بتحتاج تقدّم مرة ثانية.") : t("ما بتقدر تقدّم على هالدورة مرة ثانية.")}</small><a href="${link[0]}">${link[1]} ${ic("arrow-l")}</a></div>`;
    box.hidden = false;
  };
  const me = (window.HTA || {}).me; // الطالب المسجّل: نعبّي اسمه وبريده
  if (me) { if (!$("#en").value) $("#en").value = me.name || ""; if (!$("#em").value) $("#em").value = me.email || ""; }
  let step = 0;
  const cohorts = () => { const d = new Date(); const out = []; for (let i = 1; i <= 3; i++) { const x = new Date(d.getFullYear(), d.getMonth() + i, 1 + ((7 - new Date(d.getFullYear(), d.getMonth() + i, 1).getDay()) % 7)); out.push(x.toLocaleDateString(DATE_LOCALE, { weekday: "long", day: "numeric", month: "long", year: "numeric" })); } return out; };
  $("#ecoh").innerHTML = cohorts().map((d, i) => `<label class="opt"><input type="radio" name="coh" id="coh${i}" value="${d}" ${i === 0 ? "checked" : ""}><span><b>${d}</b><small>${[t("الفترة الصباحية"), t("الفترة المسائية"), t("أيام السبت فقط")][i]}</small></span></label>`).join("");
  const sum = () => {
    const c = C.find(x => x.id === sel.value), mode = ($("input[name=mode]:checked") || {}).value || c.mode, coh = ($("input[name=coh]:checked") || {}).value || "";
    $("#s-img").src = img(c.img, 1); $("#s-t").textContent = c.t;
    /* سطر مختصر للموبايل (الملخص بيصير صورة صغيرة وسطرين) */
    $("#s-meta").innerHTML = [esc(mode), `<span class="en">${c.hours}</span> ${t("ساعة")}`, `<b class="en">${c.price} ₪</b>`].join(" · ");
    $("#s-rows").innerHTML = [[t("التخصص"), catName(c.cat)], [t("النمط"), mode], [t("الدفعة"), coh], [t("المدة"), c.hours + (" "+t("ساعة"))], [t("الرسوم"), c.price + " ₪"]].filter(([, b]) => b).map(([a, b]) => `<div class="row"><span>${a}</span><b>${esc(b)}</b></div>`).join("");
    return { c, mode, coh };
  };
  $("#emodes").innerHTML = MODES.map((m, i) => `<label class="opt"><input type="radio" name="mode" id="mode${i}" value="${m}"><span><b>${m}</b><small>${[t("في مقر الأكاديمية ومختبر المهارات"), t("محاضرات مباشرة عبر الإنترنت"), t("نظري أونلاين وعملي حضوري")][i]}</small></span></label>`).join("");
  const setMode = () => { const c = C.find(x => x.id === sel.value); const r = $(`input[name=mode][value="${c.mode}"]`); if (r) r.checked = true; };
  sel.addEventListener("change", () => { setMode(); sum(); check(); });
  $("#eform").addEventListener("change", sum);
  setMode(); sum(); check();
  const go = n => {
    if (n === step) return;
    if (taken && n > 0) return;
    if (n > step + 1) n = step + 1; // التاب ما بيتخطّى خطوة لسا ما انعملت
    if (n > step && step === 1) {
      const ok = [setErr($("#en"), $("#en").value.trim().split(/\s+/).length < 2 ? t("اكتب الاسم الأول والعائلة على الأقل") : ""), setErr($("#ep"), !phoneOk($("#ep")) ? t("رقم الجوال غير صحيح") : ""), setErr($("#em"), !me && !$("#em").value.trim() ? t("اكتب بريدك الإلكتروني، عليه بينعمل حسابك") : ($("#em").value && !isMail($("#em").value) ? t("البريد الإلكتروني غير صحيح") : ""))].every(Boolean);
      if (!ok) { popFieldErrors($$(".stp")[step]); return; }
    }
    step = n;
    $$(".stp").forEach((s, i) => s.classList.toggle("on", i === step));
    $$(".steps-h button").forEach((s, i) => { s.classList.toggle("on", i === step); s.classList.toggle("done", i < step); s.setAttribute("aria-selected", i === step ? "true" : "false"); });
    if (step === 2) {
      const { c, mode, coh } = sum();
      $("#erev").innerHTML = [[t("الدورة"), c.t], [t("النمط"), mode], [t("الدفعة"), coh], [t("الاسم"), $("#en").value], [t("الجوال"), $("#ecc").value + " " + $("#ep").value], [t("البريد"), $("#em").value || t("غير مُدخل")], [t("المؤهل"), $("#eq").value]].map(([a, b]) => `<div class="row"><span>${a}</span><b>${esc(b)}</b></div>`).join("");
    }
    if ($(".steps-h").getBoundingClientRect().top < 70) $(".steps-h").scrollIntoView({ behavior: "smooth", block: "start" });
  };
  $$("[data-go]").forEach(b => b.addEventListener("click", () => go(+b.dataset.go)));
  const rbox = () => $("#ercpt").closest(".up");
  $("#ercpt").addEventListener("change", () => { rbox()?.classList.remove("bad"); $("#ercpt-e").textContent = ""; });
  $("#eform").addEventListener("submit", async e => {
    e.preventDefault();
    const rc = $("#ercpt");
    const miss = [];
    if (!rc.files.length) { $("#ercpt-e").textContent = t("ارفع صورة إشعار الدفع"); rbox()?.classList.add("bad"); miss.push(t("ارفع صورة إشعار الدفع عشان نقدر نقبل طلبك")); }
    if (!$("#eagree").checked) miss.push(t("لازم توافق على الشروط والأحكام وسياسة الخصوصية"));
    if (taken) { go(0); return; }
    if (miss.length) { formErrors(miss); return; }
    const { c, mode, coh } = sum(), btn = $("#eform button[type=submit]");
    if (btn) btn.disabled = true;
    const fd = new FormData();
    Object.entries({ course: c.id, name: $("#en").value.trim(), phone: phoneValue($("#ep")), email: $("#em").value.trim(), qualification: $("#eq").value, mode, cohort: coh, note: ($("#enote") || {}).value || "" })
      .forEach(([k, v]) => { if (v) fd.append(k, v); });
    fd.append("receipt", rc.files[0]);
    const r = await post(url.enrollPost(), fd);
    if (btn) btn.disabled = false;
    if (!r.ok) {
      if (r.errors.name || r.errors.phone || r.errors.email) { go(1); if (r.errors.email) setErr($("#em"), r.errors.email); }
      if (r.errors.receipt) { $("#ercpt-e").textContent = r.errors.receipt; rbox()?.classList.add("bad"); }
      showFail(r);
      return;
    }
    $("#eform").hidden = true; $(".steps-h").hidden = true; $("#edone").classList.add("on");
    // بعد الطلب بننقله على لوحة الطالب (الزائر انعمل له حساب ودخل تلقائيًا)
    const to = r.data && r.data.redirect;
    if (to) { $("#edgo").href = to; setTimeout(() => location.assign(to), 2800); }
  });
}
