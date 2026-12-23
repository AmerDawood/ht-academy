/*
 * نوافذ التنبيه والتأكيد بكل المنصة (الموقع، لوحة الطالب، لوحة الإدارة) بـ SweetAlert2، بألوان الأكاديمية.
 * success: نجح الإجراء (بتسكّر لحالها)، alertError: صار خطأ، confirmBox: تأكيد قبل إجراء (بترجع true/false)،
 * loading: جاري… (لحد ما تنفتح نافذة ثانية أو closeAlert)، notify: بتختار النوع من الرسالة.
 */
import Swal from 'sweetalert2';
import { t } from "../core/i18n.js";

const base = Swal.mixin({
  buttonsStyling: false,
  reverseButtons: false,
  customClass: { popup: 'hts', title: 'hts-t', htmlContainer: 'hts-x', actions: 'hts-a', confirmButton: 'hts-b hts-p', cancelButton: 'hts-b hts-o', denyButton: 'hts-b hts-d', icon: 'hts-i', timerProgressBar: 'hts-bar' },
  showClass: { popup: 'hts-in' }, hideClass: { popup: 'hts-out' },
});

export const success = (title, text = "") => base.fire({ icon: "success", title, text, timer: text ? 2600 : 1800, timerProgressBar: true, showConfirmButton: false });
export const info = (title, text = "") => base.fire({ icon: "info", title, text, confirmButtonText: t("تمام") });
export const warn = (title, text = "") => base.fire({ icon: "warning", title, text, confirmButtonText: t("تمام") });
export const alertError = (text = t("صار خطأ، جرّب مرة ثانية."), title = t("ما زبطت")) => base.fire({ icon: "error", title, text, confirmButtonText: t("تمام") });
export const loading = (title = t("لحظة…")) => base.fire({ title, allowOutsideClick: false, allowEscapeKey: false, showConfirmButton: false, didOpen: () => Swal.showLoading() });
export const closeAlert = () => Swal.close();

/*
 * الأرقام العربية (٠١٢٣ أو ۰۱۲۳) بالحقول الرقمية بتتحوّل لحالها لأرقام إنجليزية وهو بيكتب،
 * بدل ما الحقل يرفضها. بيشتغل على: number, tel, email, url, date والحقول اللي فيها inputmode رقمي أو data-digits.
 */
const AR_DIGITS = /[\u0660-\u0669\u06F0-\u06F9]/g, HAS_AR = /[\u0660-\u0669\u06F0-\u06F9]/;
export const toLatinDigits = s => String(s ?? "").replace(AR_DIGITS, d => String((d.charCodeAt(0) & 0xF) % 10));
const digitField = el => el instanceof HTMLInputElement && (/^(number|tel|email|url|date|datetime-local|time)$/.test(el.type) || /^(numeric|decimal|tel|email|url)$/.test(el.inputMode) || el.hasAttribute("data-digits"));
if (typeof document !== "undefined" && !window.__htDigits) {
  window.__htDigits = true;
  document.addEventListener("beforeinput", e => {
    const el = e.target; if (!digitField(el)) return;
    const txt = e.data ?? e.dataTransfer?.getData("text") ?? "";
    if (!HAS_AR.test(txt)) return;
    e.preventDefault();
    const conv = toLatinDigits(txt);
    // حقل الرقم ما بيعطي مكان المؤشر، فبنضيف بالآخر؛ الباقي بنحط مكان المؤشر
    if (el.selectionStart == null) el.value = (el.value || "") + conv;
    else el.setRangeText(conv, el.selectionStart, el.selectionEnd, "end");
    el.dispatchEvent(new Event("input", { bubbles: true }));
  }, true);
  document.addEventListener("input", e => {
    const el = e.target; if (!digitField(el) || el.type === "number") return;
    if (HAS_AR.test(el.value)) { const p = el.selectionStart; el.value = toLatinDigits(el.value); try { el.setSelectionRange(p, p); } catch {} }
  }, true);
}

export async function confirmBox({ title, text = "", confirm = t("تأكيد"), cancel = t("إلغاء"), icon = "question", danger = false, html } = {}) {
  const r = await base.fire({ icon, title, text, html, showCancelButton: true, confirmButtonText: confirm, cancelButtonText: cancel, focusCancel: danger,
    customClass: { popup: 'hts', title: 'hts-t', htmlContainer: 'hts-x', actions: 'hts-a', confirmButton: `hts-b ${danger ? "hts-d" : "hts-p"}`, cancelButton: 'hts-b hts-o', icon: 'hts-i' } });
  return r.isConfirmed;
}

const escHtml = s => String(s ?? "").replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

/*
 * أخطاء نموذج: نافذة وحدة «راجع الحقول» فيها كل رسالة بسطر.
 * errors: { الحقل: "رسالة" أو ["رسالة"] } أو مصفوفة رسائل. الرسائل المكررة بتظهر مرة.
 */
export function formErrors(errors, title = t("راجع الحقول")) {
  const list = [...new Set((Array.isArray(errors) ? errors : Object.values(errors || {})).flat().map(m => String(m || "").trim()).filter(Boolean))];
  if (!list.length) return null;
  if (list.length === 1) return base.fire({ icon: "error", title, text: list[0], confirmButtonText: t("تمام") });
  return base.fire({ icon: "error", title, html: `<ul class="hts-l">${list.map(m => `<li>${escHtml(m)}</li>`).join("")}</ul>`, confirmButtonText: t("تمام") });
}

/* بعد ما يفشل التحقق بنموذج: بنجمع رسائل الأخطاء الظاهرة جنب الحقول وبنعرضها بنافذة وحدة */
export function popFieldErrors(form) {
  const msgs = [...form.querySelectorAll('[id$="-e"], .er, .ferr')].map(e => e.textContent);
  return formErrors(msgs);
}

/* رسالة بدون نوع: بنحدد من كلامها إذا خطأ، تنبيه، معلومة، أو نجاح */
export function notify(msg, kind) {
  const m = String(msg || "");
  kind ||= /نموذج للعرض|بالمعاينة فقط|^ما في (?!اتصال)/.test(m) ? "info"
    : /خطأ|ما قدر|انتهت|كبير|محاولات|ما في اتصال|مش صحيح|غلط|ما زبط|لازم|مطلوب/.test(m) ? "error"
    : /أول\.?$|اختار|اكتب|أضف .*أول/.test(m) ? "warning" : "success";
  if (kind === "error") return alertError(m);
  if (kind === "warning") return warn(m);
  if (kind === "info") return info(m);
  return success(m);
}
