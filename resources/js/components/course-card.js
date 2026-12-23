/* بطاقة الدورة: تُستخدم في الرئيسية وصفحة الدورات والدورات المقترحة */
import { ic, esc } from '../core/dom.js';
import { catName, img, url, asset, MINE } from '../core/data.js';
import { t } from "../core/i18n.js";

export const price = c => `<div class="price"><b>${c.price} ₪</b><small>${c.hours} ${t("ساعة تدريبية")}</small></div>`;

/* حالة الطالب بالدورة لو قدّم عليها: [كلاس، أيقونة، النص] أو null */
export const mine = id => ({
  pending: ["wait", "clock", t("تم التقديم · بانتظار الموافقة")],
  active: ["ok", "check-c", t("أنت مسجّل بهالدورة")],
  graduated: ["ok", "award", t("أنهيت هالدورة")],
  suspended: ["off", "info", t("تسجيلك موقوف")],
})[MINE[id]] || null;

export const mineTag = id => { const m = mine(id); return m ? `<span class="mine ${m[0]}">${ic(m[1])}${m[2]}</span>` : ""; };

export const card = c => `<a class="cc rv" href="${url.course(c.id)}">
  <div class="im"><img src="${img(c.img, 1)}" alt="" loading="lazy">${mineTag(c.id)}
    <div class="bdg"><span class="pill w">${esc(c.mode)}</span><span class="pill d">${esc(c.lvl)}</span></div>
    <img class="mark" src="${asset("img/mark-white.png")}" alt=""></div>
  <div class="bd"><span class="cat">${esc(catName(c.cat))}</span><h3>${esc(c.t)}</h3>
    <div class="meta"><span>${ic("clock")}${c.hours} ${t("ساعة")}</span><span>${ic("calendar")}${c.weeks} ${c.weeks > 2 ? t("أسابيع") : c.weeks == 2 ? t("أسبوعان") : t("أسبوع")}</span><span>${ic("layers")}${c.mods.length} ${t("وحدات")}</span></div>
    <div class="ft">${price(c)}<span class="more">${t("تفاصيل الدورة")} ${ic("arrow-l")}</span></div></div></a>`;
