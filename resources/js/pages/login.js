/* صفحة تسجيل الدخول: بريد + كلمة سر */
import { $, toast } from '../core/dom.js';
import { setErr, isMail } from '../components/forms.js';

export default function init() {
  $("#lform").addEventListener("submit", e => {
    e.preventDefault();
    const ok = [
      setErr($("#lm"), !isMail($("#lm").value) ? "البريد الإلكتروني غير صحيح" : ""),
      setErr($("#lpw"), $("#lpw").value.length < 8 ? "كلمة السر 8 أحرف على الأقل" : ""),
    ].every(Boolean);
    if (!ok) return;
    $("#lform").hidden = true; $("#ldone").classList.add("on");
  });
  $("#forgot").addEventListener("click", e => { e.preventDefault(); toast("استعادة كلمة السر تُفعَّل مع ربط الموقع بالنظام"); });
}
