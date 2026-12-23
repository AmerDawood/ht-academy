/* صفحة إنشاء حساب: الاسم، البريد، الهاتف، الدولة، الجنس، كلمة السر. بتبعت لـ Laravel (POST /register) */
import { $, $$, toast } from '../core/dom.js';
import { phoneValue, phoneOk } from '../components/phone.js';
import { setErr, isMail, isPhone, popFieldErrors, showFail } from '../components/forms.js';
import { post } from '../core/api.js';
import { url } from '../core/data.js';
import { t } from "../core/i18n.js";

const RULES = [v => v.length >= 8, v => /[A-Z]/.test(v), v => /[a-z]/.test(v), v => /\d/.test(v)];
const strength = v => RULES.filter(f => f(v)).length;

export default function init() {
  const pw = $("#rpw"), ag = $("#ragree"), gs = $(".gsel");
  pw.addEventListener("input", () => {
    const n = strength(pw.value), col = ["var(--line)", "var(--bad)", "var(--warn)", "var(--bright)", "var(--ok)"][n];
    $$(".meter i").forEach((i, k) => i.style.background = k < n ? col : "var(--line)");
  });
  $$("input[name=gender]").forEach(r => r.addEventListener("change", () => { gs.classList.remove("bad"); $("#rg-e").textContent = ""; }));
  ag.addEventListener("change", () => { if (ag.checked) $("#ragree-e").textContent = ""; });

  $("#rform").addEventListener("submit", async e => {
    e.preventDefault();
    const gender = $("input[name=gender]:checked");
    gs.classList.toggle("bad", !gender);
    $("#rg-e").textContent = gender ? "" : t("اختر الجنس");
    $("#ragree-e").textContent = ag.checked ? "" : t("لازم توافق على الشروط");
    const ok = [
      setErr($("#rn"), $("#rn").value.trim().split(/\s+/).length < 2 ? t("اكتب الاسم الأول والعائلة على الأقل") : ""),
      setErr($("#rm"), !isMail($("#rm").value) ? t("البريد الإلكتروني غير صحيح") : ""),
      setErr($("#rp"), !phoneOk($("#rp")) ? t("رقم الهاتف غير صحيح") : ""),
      setErr($("#rc"), !$("#rc").value ? t("اختر دولتك") : ""),
      setErr(pw, strength(pw.value) < 4 ? t("8 أحرف فأكثر، فيها حرف كبير وصغير ورقم") : ""),
      !!gender, ag.checked,
    ].every(Boolean);
    if (!ok) { popFieldErrors($("#rform")); return; }
    const btn = $("#rbtn"); btn.disabled = true;
    const r = await post(url.register(), { name: $("#rn").value.trim(), email: $("#rm").value.trim(), phone: phoneValue($("#rp")), country: $("#rc").value, gender: gender.value, password: pw.value });
    btn.disabled = false;
    if (!r.ok) {
      const map = { name: "#rn", email: "#rm", phone: "#rp", country: "#rc", password: "#rpw" };
      for (const [k, sel] of Object.entries(map)) if (r.errors[k]) setErr($(sel), r.errors[k]);
      if (r.errors.gender) { gs.classList.add("bad"); $("#rg-e").textContent = r.errors.gender; }
      showFail(r);
      return;
    }
    // نافذة ترحيب، وبعد ثواني بننقله على لوحة الطالب (أو فورًا لو ضغط الزر)
    $("#rdone-name").textContent = $("#rn").value.trim().split(/\s+/)[0];
    const to = (r.data && r.data.redirect) || $("#rgo").href, m = $("#rmdl");
    $("#rgo").href = to;
    document.body.appendChild(m); // برا أي عنصر متحرّك عشان تغطي الشاشة كلها
    m.hidden = false; requestAnimationFrame(() => m.classList.add("on"));
    $("#rgo").focus();
    setTimeout(() => location.assign(to), 2600);
  });
}
