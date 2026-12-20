/* أدوات النماذج: إظهار الخطأ، التحقق من البريد والجوال، زر إظهار كلمة السر */
import { $, $$, ic } from '../core/dom.js';

export const setErr = (inp, msg) => { const f = inp.closest(".field") || inp; f.classList.toggle("bad", !!msg); const e = $("#" + inp.id + "-e"); if (e) e.textContent = msg || ""; return !msg; };
export const isMail = v => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
export const isPhone = v => /^[0-9]{8,10}$/.test(v.replace(/\D/g, "")) ;

export function initPasswordToggles() {
  $$(".eye").forEach(b => b.addEventListener("click", () => { const i = $("#" + b.dataset.for); const s = i.type === "password"; i.type = s ? "text" : "password"; b.innerHTML = ic(s ? "eye-off" : "eye"); b.setAttribute("aria-label", s ? "إخفاء كلمة السر" : "إظهار كلمة السر"); }));
}
