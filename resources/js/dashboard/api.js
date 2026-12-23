import { notify, formErrors, alertError } from '../components/alert.js';
import { t } from "../core/i18n.js";

/*
 * طلبات لوحة الطالب لـ Laravel (JSON أو FormData) مع رمز CSRF.
 * بترجع { ok, data, errors, message } : errors = { الحقل: "الرسالة" }
 */
export async function send(method, url, body) {
  const token = document.querySelector('meta[name="csrf-token"]')?.content || "";
  const isForm = body instanceof FormData;
  const headers = { "Accept": "application/json", "X-CSRF-TOKEN": token, "X-Requested-With": "XMLHttpRequest" };
  if (!isForm) headers["Content-Type"] = "application/json";
  try {
    const r = await fetch(url, { method, credentials: "same-origin", headers, body: body === undefined ? undefined : (isForm ? body : JSON.stringify(body)) });
    const data = await r.json().catch(() => ({}));
    if (r.ok) return { ok: true, data, errors: {}, message: "" };
    const errors = Object.fromEntries(Object.entries(data.errors || {}).map(([k, v]) => [k, v[0]]));
    const message = r.status === 429 ? t("محاولات كثيرة، استنى دقيقة وجرّب.") : r.status === 419 ? t("انتهت صلاحية الصفحة، حدّثها وجرّب.") : r.status === 413 ? t("الملف كبير كثير.") : (data.message && r.status < 500 ? data.message : t("صار خطأ، جرّب مرة ثانية."));
    return { ok: false, data, errors, message };
  } catch {
    return { ok: false, data: {}, errors: {}, message: t("ما في اتصال بالإنترنت، جرّب مرة ثانية.") };
  }
}

export const $ = (s, r = document) => r.querySelector(s);
export const $$ = (s, r = document) => [...r.querySelectorAll(s)];

/* رسائل الإجراءات بنوافذ SweetAlert (kind: success | error | warning | info، أو بتنحزر من الرسالة) */
export const toast = (m, kind) => notify(m, kind);

/* الطلب فشل: أخطاء الحقول بنافذة «راجع الحقول» (وكمان جنب كل حقل)، وأي خطأ ثاني بنافذة خطأ */
export function failed(r, fallback = t("صار خطأ، جرّب مرة ثانية."), form) {
  if (form) showErrors(form, r.errors || {});
  return Object.keys(r.errors || {}).length ? formErrors(r.errors) : alertError(r.message || fallback);
}

/* أخطاء الحقول: <span class="er" data-e="name"> جنب كل حقل */
export function showErrors(form, errors) {
  $$(".er", form).forEach(e => { e.textContent = errors[e.dataset.e] || ""; });
  $$("[name]", form).forEach(i => i.classList.toggle("bad", !!errors[i.name]));
}
