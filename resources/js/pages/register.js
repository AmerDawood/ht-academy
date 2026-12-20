/* صفحة إنشاء حساب */
import { $, $$ } from '../core/dom.js';
import { setErr, isMail, isPhone } from '../components/forms.js';

export default function init() {
  const pw = $("#rpw"), btn = $("#rbtn"), ag = $("#ragree");
  const rules = { len: v => v.length >= 8, up: v => /[A-Z]/.test(v), lo: v => /[a-z]/.test(v), num: v => /\d/.test(v) };
  const upd = () => {
    const v = pw.value, n = Object.entries(rules).filter(([k, f]) => { const y = f(v); $(`[data-r=${k}]`).classList.toggle("y", y); return y; }).length;
    const col = ["var(--line)", "var(--bad)", "var(--warn)", "var(--bright)", "var(--ok)"][n];
    $$(".meter i").forEach((i, k) => i.style.background = k < n ? col : "var(--line)");
    btn.disabled = !(n === 4 && ag.checked);
  };
  pw.addEventListener("input", upd); ag.addEventListener("change", upd); upd();
  $("#rform").addEventListener("submit", e => {
    e.preventDefault();
    const ok = [setErr($("#rn"), $("#rn").value.trim().split(/\s+/).length < 2 ? "اكتب الاسم الأول والعائلة على الأقل" : ""), setErr($("#rm"), !isMail($("#rm").value) ? "البريد الإلكتروني غير صحيح" : ""), setErr($("#rp"), !isPhone($("#rp").value) ? "رقم الجوال غير صحيح" : "")].every(Boolean);
    if (!ok) return;
    $("#rdone-name").textContent = $("#rn").value.trim().split(/\s+/)[0];
    $("#rform").hidden = true; $("#rdone").classList.add("on");
  });
}
