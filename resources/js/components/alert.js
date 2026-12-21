/*
 * نوافذ التنبيه والتأكيد بكل المنصة (الموقع، لوحة الطالب، لوحة الإدارة) بـ SweetAlert2، بألوان الأكاديمية.
 * success: نجح الإجراء (بتسكّر لحالها)، alertError: صار خطأ، confirmBox: تأكيد قبل إجراء (بترجع true/false)،
 * loading: جاري… (لحد ما تنفتح نافذة ثانية أو closeAlert)، notify: بتختار النوع من الرسالة.
 */
import Swal from 'sweetalert2';

const base = Swal.mixin({
  buttonsStyling: false,
  reverseButtons: false,
  customClass: { popup: 'hts', title: 'hts-t', htmlContainer: 'hts-x', actions: 'hts-a', confirmButton: 'hts-b hts-p', cancelButton: 'hts-b hts-o', denyButton: 'hts-b hts-d', icon: 'hts-i', timerProgressBar: 'hts-bar' },
  showClass: { popup: 'hts-in' }, hideClass: { popup: 'hts-out' },
});

export const success = (title, text = "") => base.fire({ icon: "success", title, text, timer: text ? 2600 : 1800, timerProgressBar: true, showConfirmButton: false });
export const info = (title, text = "") => base.fire({ icon: "info", title, text, confirmButtonText: "تمام" });
export const warn = (title, text = "") => base.fire({ icon: "warning", title, text, confirmButtonText: "تمام" });
export const alertError = (text = "صار خطأ، جرّب مرة ثانية.", title = "ما زبطت") => base.fire({ icon: "error", title, text, confirmButtonText: "تمام" });
export const loading = (title = "لحظة…") => base.fire({ title, allowOutsideClick: false, allowEscapeKey: false, showConfirmButton: false, didOpen: () => Swal.showLoading() });
export const closeAlert = () => Swal.close();

export async function confirmBox({ title, text = "", confirm = "تأكيد", cancel = "إلغاء", icon = "question", danger = false, html } = {}) {
  const r = await base.fire({ icon, title, text, html, showCancelButton: true, confirmButtonText: confirm, cancelButtonText: cancel, focusCancel: danger,
    customClass: { popup: 'hts', title: 'hts-t', htmlContainer: 'hts-x', actions: 'hts-a', confirmButton: `hts-b ${danger ? "hts-d" : "hts-p"}`, cancelButton: 'hts-b hts-o', icon: 'hts-i' } });
  return r.isConfirmed;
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
