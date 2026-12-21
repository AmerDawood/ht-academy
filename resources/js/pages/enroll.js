/* صفحة التسجيل في دورة (3 خطوات). الطلب بينحفظ (POST /enroll) وبيظهر بلوحة الإدارة → طلبات التسجيل */
import { $, $$, esc, toast } from '../core/dom.js';
import { phoneValue, phoneOk } from '../components/phone.js';
import { C, MODES, catName, img, currentCourseId } from '../core/data.js';
import { setErr, isMail, isPhone } from '../components/forms.js';
import { post } from '../core/api.js';
import { url } from '../core/data.js';

export default function init() {
  const sel = $("#ecourse");
  sel.innerHTML = C.map(c => `<option value="${c.id}">${esc(c.t)}</option>`).join("");
  const pre = C.find(c => c.id === currentCourseId()); if (pre) sel.value = pre.id;
  const me = (window.HTA || {}).me; // الطالب المسجّل: نعبّي اسمه وبريده
  if (me) { if (!$("#en").value) $("#en").value = me.name || ""; if (!$("#em").value) $("#em").value = me.email || ""; }
  let step = 0;
  const cohorts = () => { const d = new Date(); const out = []; for (let i = 1; i <= 3; i++) { const x = new Date(d.getFullYear(), d.getMonth() + i, 1 + ((7 - new Date(d.getFullYear(), d.getMonth() + i, 1).getDay()) % 7)); out.push(x.toLocaleDateString("ar-EG-u-nu-latn", { weekday: "long", day: "numeric", month: "long", year: "numeric" })); } return out; };
  $("#ecoh").innerHTML = cohorts().map((d, i) => `<label class="opt"><input type="radio" name="coh" id="coh${i}" value="${d}" ${i === 0 ? "checked" : ""}><span><b>${d}</b><small>${["الفترة الصباحية", "الفترة المسائية", "أيام السبت فقط"][i]}</small></span></label>`).join("");
  const sum = () => {
    const c = C.find(x => x.id === sel.value), mode = ($("input[name=mode]:checked") || {}).value || c.mode, coh = ($("input[name=coh]:checked") || {}).value || "";
    $("#s-img").src = img(c.img, 1); $("#s-t").textContent = c.t;
    $("#s-rows").innerHTML = [["التخصص", catName(c.cat)], ["النمط", mode], ["الدفعة", coh], ["المدة", c.hours + " ساعة"], ["الرسوم", c.price + " ₪"]].map(([a, b]) => `<div class="row"><span>${a}</span><b>${esc(b)}</b></div>`).join("");
    return { c, mode, coh };
  };
  $("#emodes").innerHTML = MODES.map((m, i) => `<label class="opt"><input type="radio" name="mode" id="mode${i}" value="${m}"><span><b>${m}</b><small>${["في مقر الأكاديمية ومختبر المهارات", "محاضرات مباشرة عبر الإنترنت", "نظري أونلاين وعملي حضوري"][i]}</small></span></label>`).join("");
  const setMode = () => { const c = C.find(x => x.id === sel.value); const r = $(`input[name=mode][value="${c.mode}"]`); if (r) r.checked = true; };
  sel.addEventListener("change", () => { setMode(); sum(); });
  $("#eform").addEventListener("change", sum);
  setMode(); sum();
  const go = n => {
    if (n > step && step === 1) {
      const ok = [setErr($("#en"), $("#en").value.trim().split(/\s+/).length < 2 ? "اكتب الاسم الأول والعائلة على الأقل" : ""), setErr($("#ep"), !phoneOk($("#ep")) ? "رقم الجوال غير صحيح" : ""), setErr($("#em"), !me && !$("#em").value.trim() ? "اكتب بريدك الإلكتروني، عليه بينعمل حسابك" : ($("#em").value && !isMail($("#em").value) ? "البريد الإلكتروني غير صحيح" : ""))].every(Boolean);
      if (!ok) return;
    }
    step = n;
    $$(".stp").forEach((s, i) => s.classList.toggle("on", i === step));
    $$(".steps-h div").forEach((s, i) => s.classList.toggle("on", i <= step));
    if (step === 2) {
      const { c, mode, coh } = sum();
      $("#erev").innerHTML = [["الدورة", c.t], ["النمط", mode], ["الدفعة", coh], ["الاسم", $("#en").value], ["الجوال", $("#ecc").value + " " + $("#ep").value], ["البريد", $("#em").value || "غير مُدخل"], ["المؤهل", $("#eq").value]].map(([a, b]) => `<div class="row"><span>${a}</span><b>${esc(b)}</b></div>`).join("");
    }
    $("#eform").scrollIntoView({ behavior: "smooth", block: "start" });
  };
  $$("[data-go]").forEach(b => b.addEventListener("click", () => go(+b.dataset.go)));
  $("#ercpt").addEventListener("change", e => {
    const f = e.target.files[0], d = $(".rdrop");
    d.classList.toggle("has", !!f); d.classList.remove("bad"); $("#ercpt-e").textContent = "";
    $(".rdrop b").textContent = f ? f.name : "ارفع صورة إشعار الدفع";
  });
  $("#eform").addEventListener("submit", async e => {
    e.preventDefault();
    const rc = $("#ercpt");
    if (!rc.files.length) { $("#ercpt-e").textContent = "ارفع صورة إشعار الدفع"; $(".rdrop").classList.add("bad"); toast("ارفع صورة إشعار الدفع عشان نقدر نقبل طلبك"); return; }
    if (!$("#eagree").checked) { toast("يلزم الموافقة على الشروط والأحكام وسياسة الخصوصية"); return; }
    const { c, mode, coh } = sum(), btn = $("#eform button[type=submit]");
    if (btn) btn.disabled = true;
    const fd = new FormData();
    Object.entries({ course: c.id, name: $("#en").value.trim(), phone: phoneValue($("#ep")), email: $("#em").value.trim(), qualification: $("#eq").value, mode, cohort: coh, note: ($("#enote") || {}).value || "" })
      .forEach(([k, v]) => { if (v) fd.append(k, v); });
    fd.append("receipt", rc.files[0]);
    const r = await post(url.enrollPost(), fd);
    if (btn) btn.disabled = false;
    if (!r.ok) {
      const first = Object.values(r.errors)[0];
      if (r.errors.name || r.errors.phone || r.errors.email) { go(1); if (r.errors.email) setErr($("#em"), r.errors.email); }
      if (r.errors.receipt) { $("#ercpt-e").textContent = r.errors.receipt; $(".rdrop").classList.add("bad"); }
      toast(first || r.message || "صار خطأ، جرّب مرة ثانية.");
      return;
    }
    $("#eform").hidden = true; $(".steps-h").hidden = true; $("#edone").classList.add("on");
    // بعد الطلب بننقله على لوحة الطالب (الزائر انعمل له حساب ودخل تلقائيًا)
    const to = r.data && r.data.redirect;
    if (to) { $("#edgo").href = to; setTimeout(() => location.assign(to), 2800); }
  });
}
