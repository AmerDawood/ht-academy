/* صفحة تواصل معنا */
import { $ } from '../core/dom.js';
import { setErr, isMail, isPhone } from '../components/forms.js';

export default function init() {
  const f = $("#cform");
  f.addEventListener("submit", e => {
    e.preventDefault();
    const ok = [setErr($("#cn"), $("#cn").value.trim().length < 3 ? "اكتب اسمك الكامل" : ""), setErr($("#cp"), !isPhone($("#cp").value) ? "رقم الجوال غير صحيح" : ""), setErr($("#cm"), $("#cm").value && !isMail($("#cm").value) ? "البريد الإلكتروني غير صحيح" : ""), setErr($("#cx"), $("#cx").value.trim().length < 10 ? "اكتب رسالتك (10 أحرف على الأقل)" : "")].every(Boolean);
    if (!ok) return;
    f.hidden = true; $("#cdone").classList.add("on"); f.reset();
  });
  $("#cagain").addEventListener("click", () => { f.hidden = false; $("#cdone").classList.remove("on"); });
}
