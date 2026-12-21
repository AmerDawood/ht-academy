import { notify } from '../components/alert.js';

/* أدوات مشتركة للتعامل مع الصفحة */
export const $ = (s, r = document) => r.querySelector(s);
export const $$ = (s, r = document) => [...r.querySelectorAll(s)];

/* أيقونة من ملف الأيقونات (resources/views/components/icon-sprite.blade.php) */
export const ic = (n, c = "") => `<svg class="ic ${c}" aria-hidden="true"><use href="#i-${n}"/></svg>`;

export const esc = s => String(s).replace(/[&<>"']/g, m => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[m]));

/* تخزين محلي بسيط (فلاتر صفحة الدورات وكلمة البحث) */
export const store = {
  get(k, d) { try { const v = localStorage.getItem("hta-" + k); return v == null ? d : JSON.parse(v); } catch { return d; } },
  set(k, v) { try { localStorage.setItem("hta-" + k, JSON.stringify(v)); } catch {} }
};

/* رسائل الإجراءات بنوافذ SweetAlert (kind: success | error | warning | info، أو بتنحزر من الرسالة) */
export const toast = (msg, kind) => notify(msg, kind);
