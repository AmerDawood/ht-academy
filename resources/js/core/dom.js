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

export const toast = msg => {
  let t = $(".toast"); if (!t) { t = document.createElement("div"); t.className = "toast"; t.setAttribute("role", "status"); document.body.append(t); }
  t.textContent = msg; t.classList.add("on"); clearTimeout(t._h); t._h = setTimeout(() => t.classList.remove("on"), 3200);
};
