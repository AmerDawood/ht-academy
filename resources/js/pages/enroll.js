/* صفحة التسجيل في دورة (3 خطوات) */
import { $, $$, esc, toast } from '../core/dom.js';
import { C, MODES, catName, img, currentCourseId } from '../core/data.js';
import { setErr, isMail, isPhone } from '../components/forms.js';

export default function init() {
  const sel = $("#ecourse");
  sel.innerHTML = C.map(c => `<option value="${c.id}">${esc(c.t)}</option>`).join("");
  const pre = C.find(c => c.id === currentCourseId()); if (pre) sel.value = pre.id;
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
      const ok = [setErr($("#en"), $("#en").value.trim().split(/\s+/).length < 2 ? "اكتب الاسم الأول والعائلة على الأقل" : ""), setErr($("#ep"), !isPhone($("#ep").value) ? "رقم الجوال غير صحيح" : ""), setErr($("#em"), $("#em").value && !isMail($("#em").value) ? "البريد الإلكتروني غير صحيح" : "")].every(Boolean);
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
  $("#eform").addEventListener("submit", e => {
    e.preventDefault();
    if (!$("#eagree").checked) { toast("يلزم الموافقة على الشروط والأحكام وسياسة الخصوصية"); return; }
    $("#eform").hidden = true; $(".steps-h").hidden = true; $("#edone").classList.add("on");
  });
}
