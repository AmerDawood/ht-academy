/* صفحة تسجيل الدخول: بريد + كلمة سر، وبتبعت لـ Laravel (POST /login) */
import { $, toast } from '../core/dom.js';
import { setErr, isMail, popFieldErrors, showFail } from '../components/forms.js';
import { post } from '../core/api.js';
import { url } from '../core/data.js';
import { t } from "../core/i18n.js";

export default function init() {
  const f = $("#lform"), btn = $("button[type=submit]", f);
  f.addEventListener("submit", async e => {
    e.preventDefault();
    const ok = [
      setErr($("#lm"), !isMail($("#lm").value) ? t("البريد الإلكتروني غير صحيح") : ""),
      setErr($("#lpw"), !$("#lpw").value ? t("اكتب كلمة السر") : ""),
    ].every(Boolean);
    if (!ok) { popFieldErrors(f); return; }
    btn.disabled = true;
    const r = await post(url.login(), { email: $("#lm").value.trim(), password: $("#lpw").value, remember: $("#lrem").checked });
    btn.disabled = false;
    if (r.ok) { f.hidden = true; $("#ldone").classList.add("on"); location.href = r.data.redirect || url.dashboard(); return; }
    setErr($("#lm"), r.errors.email || "");
    setErr($("#lpw"), r.errors.password || "");
    showFail(r);
  });
  $("#forgot").addEventListener("click", e => { e.preventDefault(); toast("تواصل مع الأكاديمية عشان نعيد تعيين كلمة السر", "info"); });
}
