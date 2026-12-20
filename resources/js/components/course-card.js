/* بطاقة الدورة: تُستخدم في الرئيسية وصفحة الدورات والدورات المقترحة */
import { ic, esc } from '../core/dom.js';
import { catName, img, url, asset } from '../core/data.js';

export const price = c => `<div class="price"><b>${c.price} ₪</b><small>${c.hours} ساعة تدريبية</small></div>`;

export const card = c => `<a class="cc rv" href="${url.course(c.id)}">
  <div class="im"><img src="${img(c.img, 1)}" alt="" loading="lazy">
    <div class="bdg"><span class="pill w">${esc(c.mode)}</span><span class="pill d">${esc(c.lvl)}</span></div>
    <img class="mark" src="${asset("img/mark-white.png")}" alt=""></div>
  <div class="bd"><span class="cat">${esc(catName(c.cat))}</span><h3>${esc(c.t)}</h3>
    <div class="meta"><span>${ic("clock")}${c.hours} ساعة</span><span>${ic("calendar")}${c.weeks} ${c.weeks > 2 ? "أسابيع" : c.weeks == 2 ? "أسبوعان" : "أسبوع"}</span><span>${ic("layers")}${c.mods.length} وحدات</span></div>
    <div class="ft">${price(c)}<span class="more">تفاصيل الدورة ${ic("arrow-l")}</span></div></div></a>`;
