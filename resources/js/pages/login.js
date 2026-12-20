/* صفحة تسجيل الدخول */
import { $, $$, toast } from '../core/dom.js';
import { setErr, isMail, isPhone } from '../components/forms.js';

export default function init() {
  let via = "phone";
  $$("[data-via]").forEach(b => b.addEventListener("click", () => { via = b.dataset.via; $$("[data-via]").forEach(x => x.setAttribute("aria-selected", x === b)); $("#w-phone").hidden = via !== "phone"; $("#w-mail").hidden = via !== "mail"; }));
  $("#lform").addEventListener("submit", e => {
    e.preventDefault();
    const ok = [via === "phone" ? setErr($("#lp"), !isPhone($("#lp").value) ? "رقم الجوال غير صحيح" : "") : setErr($("#lm"), !isMail($("#lm").value) ? "البريد الإلكتروني غير صحيح" : ""), setErr($("#lpw"), $("#lpw").value.length < 8 ? "كلمة السر 8 أحرف على الأقل" : "")].every(Boolean);
    if (!ok) return;
    $("#lform").hidden = true; $("#ldone").classList.add("on");
  });
  $("#forgot").addEventListener("click", e => { e.preventDefault(); toast("استعادة كلمة السر تُفعَّل مع ربط الموقع بالنظام"); });
}
