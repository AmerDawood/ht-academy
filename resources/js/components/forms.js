/* أدوات النماذج: إظهار الخطأ، التحقق من البريد والجوال، زر إظهار كلمة السر */
import { $, $$, ic } from '../core/dom.js';
import { formErrors, popFieldErrors, alertError } from './alert.js';
import { t } from "../core/i18n.js";

export { popFieldErrors };
/* السيرفر رفض النموذج: أخطاء الحقول بنافذة «راجع الحقول»، وأي خطأ ثاني بنافذة خطأ */
export const showFail = (r, fallback = t("صار خطأ، جرّب مرة ثانية.")) => Object.keys(r.errors || {}).length ? formErrors(r.errors) : alertError(r.message || fallback);

export const setErr = (inp, msg) => { const f = inp.closest(".field") || inp; f.classList.toggle("bad", !!msg); const e = $("#" + inp.id + "-e"); if (e) e.textContent = msg || ""; return !msg; };
export const isMail = v => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
export const isPhone = v => /^[0-9]{8,10}$/.test(v.replace(/\D/g, "")) ;

export function initPasswordToggles() {
  $$(".eye").forEach(b => b.addEventListener("click", () => { const i = $("#" + b.dataset.for); const s = i.type === "password"; i.type = s ? "text" : "password"; b.innerHTML = ic(s ? "eye-off" : "eye"); b.setAttribute("aria-label", s ? t("إخفاء كلمة السر") : t("إظهار كلمة السر")); }));
}
