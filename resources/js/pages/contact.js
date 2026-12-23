/* صفحة تواصل معنا: الرسالة بتنحفظ (POST /contact) وبتظهر بلوحة الإدارة → الرسائل */
import { $, toast } from '../core/dom.js';
import { phoneValue, phoneOk, setPhone } from '../components/phone.js';
import { setErr, isMail, isPhone, popFieldErrors, showFail } from '../components/forms.js';
import { post } from '../core/api.js';
import { url } from '../core/data.js';
import { t } from "../core/i18n.js";

export default function init() {
  const f = $("#cform");
  const me = (window.HTA || {}).me; // الطالب المسجّل: نعبّي بياناته
  if (me) { if (!$("#cn").value) $("#cn").value = me.name || ""; if (!$("#cp").value && me.phone && isPhone(me.phone)) setPhone($("#cp"), me.phone); if (!$("#cm").value) $("#cm").value = me.email || ""; }
  f.addEventListener("submit", async e => {
    e.preventDefault();
    const ok = [setErr($("#cn"), $("#cn").value.trim().length < 3 ? t("اكتب اسمك الكامل") : ""), setErr($("#cp"), !phoneOk($("#cp")) ? t("رقم الجوال غير صحيح") : ""), setErr($("#cm"), $("#cm").value && !isMail($("#cm").value) ? t("البريد الإلكتروني غير صحيح") : ""), setErr($("#cx"), $("#cx").value.trim().length < 10 ? t("اكتب رسالتك (10 أحرف على الأقل)") : "")].every(Boolean);
    if (!ok) { popFieldErrors(f); return; }
    const btn = $("button[type=submit]", f); if (btn) btn.disabled = true;
    const r = await post(url.contactPost(), { name: $("#cn").value.trim(), phone: phoneValue($("#cp")), email: $("#cm").value.trim() || null, subject: $("#cs").value || null, body: $("#cx").value.trim() });
    if (btn) btn.disabled = false;
    if (!r.ok) {
      const map = { name: "#cn", phone: "#cp", email: "#cm", body: "#cx" };
      for (const [k, sel] of Object.entries(map)) if (r.errors[k]) setErr($(sel), r.errors[k]);
      showFail(r);
      return;
    }
    f.hidden = true; $("#cdone").classList.add("on"); f.reset();
  });
  $("#cagain").addEventListener("click", () => { f.hidden = false; $("#cdone").classList.remove("on"); });
}
