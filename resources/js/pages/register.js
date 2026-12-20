/* صفحة إنشاء حساب: الاسم، البريد، الهاتف، الدولة، الجنس، كلمة السر */
import { $, $$ } from '../core/dom.js';
import { setErr, isMail, isPhone } from '../components/forms.js';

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

  $("#rform").addEventListener("submit", e => {
    e.preventDefault();
    const gender = $("input[name=gender]:checked");
    gs.classList.toggle("bad", !gender);
    $("#rg-e").textContent = gender ? "" : "اختر الجنس";
    $("#ragree-e").textContent = ag.checked ? "" : "لازم توافق على الشروط";
    const ok = [
      setErr($("#rn"), $("#rn").value.trim().split(/\s+/).length < 2 ? "اكتب الاسم الأول والعائلة على الأقل" : ""),
      setErr($("#rm"), !isMail($("#rm").value) ? "البريد الإلكتروني غير صحيح" : ""),
      setErr($("#rp"), !isPhone($("#rp").value) ? "رقم الهاتف غير صحيح" : ""),
      setErr($("#rc"), !$("#rc").value ? "اختر دولتك" : ""),
      setErr(pw, strength(pw.value) < 4 ? "8 أحرف فأكثر، فيها حرف كبير وصغير ورقم" : ""),
      !!gender, ag.checked,
    ].every(Boolean);
    if (!ok) return;
    $("#rdone-name").textContent = $("#rn").value.trim().split(/\s+/)[0];
    $("#rform").hidden = true; $("#rdone").classList.add("on");
  });
}
