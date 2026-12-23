/*
 * إرسال نموذج لـ Laravel (JSON) مع رمز الحماية CSRF.
 * بيرجع { ok, data, errors } : errors = { الحقل: "الرسالة" } لو السيرفر رفض البيانات.
 */
import { t } from "./i18n.js";
export async function post(url, body) {
  const token = document.querySelector('meta[name="csrf-token"]')?.content || "";
  const isForm = body instanceof FormData; // مع ملفات: بنبعت FormData كما هي
  const headers = { "Accept": "application/json", "X-CSRF-TOKEN": token, "X-Requested-With": "XMLHttpRequest" };
  if (!isForm) headers["Content-Type"] = "application/json";
  try {
    const r = await fetch(url, { method: "POST", credentials: "same-origin", headers, body: isForm ? body : JSON.stringify(body) });
    const data = await r.json().catch(() => ({}));
    if (r.ok) return { ok: true, data, errors: {} };
    const errors = Object.fromEntries(Object.entries(data.errors || {}).map(([k, v]) => [k, v[0]]));
    const message = r.status === 429 ? t("محاولات كثيرة، استنى دقيقة وجرّب.") : r.status === 419 ? t("انتهت صلاحية الصفحة، حدّثها وجرّب.") : (data.message && !data.errors && r.status < 500 ? data.message : t("صار خطأ، جرّب مرة ثانية."));
    return { ok: false, data, errors, message: Object.keys(errors).length ? "" : message };
  } catch {
    return { ok: false, data: {}, errors: {}, message: t("ما في اتصال بالإنترنت، جرّب مرة ثانية.") };
  }
}
