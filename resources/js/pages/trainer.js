/*
 * صفحات المدرّب: الدخول (/trainer/login)، نسيت كلمة السر (/trainer/forgot)،
 * وتعيين كلمة السر من رابط الإيميل (/trainer/password/...). كل نموذج بيبعت لرابطه بـ data-url.
 */
import { $ } from '../core/dom.js';
import { setErr, isMail, popFieldErrors, showFail } from '../components/forms.js';
import { post } from '../core/api.js';
import { t } from "../core/i18n.js";

const strong = v => v.length >= 8 && /[a-z]/.test(v) && /[A-Z]/.test(v) && /\d/.test(v);

/* بيبعت النموذج، وبيوزّع أخطاء السيرفر على الحقول (map: اسم الحقل -> id) */
async function send(f, body, map) {
  const btn = $("button[type=submit]", f);
  btn.disabled = true;
  const r = await post(f.dataset.url, body);
  btn.disabled = false;
  if (r.ok) return r.data;
  Object.entries(map).forEach(([k, id]) => setErr($(id), r.errors[k] || ""));
  showFail(r);
  return null;
}

export default function init() {
  const login = $("#tlform"), forgot = $("#tfform"), pass = $("#tpform");

  login?.addEventListener("submit", async e => {
    e.preventDefault();
    const ok = [
      setErr($("#tlm"), !isMail($("#tlm").value.trim()) ? t("البريد الإلكتروني غير صحيح") : ""),
      setErr($("#tlpw"), !$("#tlpw").value ? t("اكتب كلمة السر") : ""),
    ].every(Boolean);
    if (!ok) { popFieldErrors(login); return; }
    const d = await send(login, { email: $("#tlm").value.trim(), password: $("#tlpw").value, remember: $("#tlrem").checked }, { email: "#tlm", password: "#tlpw" });
    if (d) location.href = d.redirect;
  });

  forgot?.addEventListener("submit", async e => {
    e.preventDefault();
    if (!setErr($("#tfm"), !isMail($("#tfm").value.trim()) ? t("البريد الإلكتروني غير صحيح") : "")) { popFieldErrors(forgot); return; }
    const d = await send(forgot, { email: $("#tfm").value.trim() }, { email: "#tfm" });
    if (d) { forgot.hidden = true; $("#tfmsg").textContent = d.message || ""; $("#tfdone").classList.add("on"); }
  });

  pass?.addEventListener("submit", async e => {
    e.preventDefault();
    const pw = $("#tppw").value;
    const ok = [
      setErr($("#tpm"), !isMail($("#tpm").value.trim()) ? t("البريد الإلكتروني غير صحيح") : ""),
      setErr($("#tppw"), !strong(pw) ? t("8 أحرف فأكثر، فيها حرف كبير وصغير ورقم") : ""),
      setErr($("#tppw2"), $("#tppw2").value !== pw ? t("كلمتا السر مش متطابقتين") : ""),
    ].every(Boolean);
    if (!ok) { popFieldErrors(pass); return; }
    const d = await send(pass, { token: $("#tptok").value, email: $("#tpm").value.trim(), password: pw, password_confirmation: $("#tppw2").value }, { email: "#tpm", password: "#tppw" });
    if (d) location.href = d.redirect;
  });
}
