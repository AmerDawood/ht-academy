/* صفحة تفاصيل الدورة */
import { $, ic, esc, toast } from '../core/dom.js';
import { C, catName, img, url, currentCourseId } from '../core/data.js';
import { card, price } from '../components/course-card.js';
import { watch } from '../components/reveal.js';

export default function init() {
  const show = () => {
    const c = C.find(x => x.id === currentCourseId()) || C[0];
    document.title = c.t + " | أكاديمية حسن الطهراوي";
    $("#c-cat").textContent = catName(c.cat) + " · " + c.lvl;
    $("#c-crumb").textContent = c.t;
    $("#c-title").textContent = c.t;
    $("#c-en").textContent = c.en;
    $("#c-desc").textContent = c.d;
    $("#c-pills").innerHTML = [["clock", c.hours + " ساعة تدريبية"], ["calendar", c.weeks + (c.weeks > 2 ? " أسابيع" : c.weeks == 2 ? " أسبوعان" : " أسبوع")], ["layers", c.mods.length + " وحدات"], ["map-pin", c.mode], ["signal", c.lvl], ["award", "شهادة موثّقة"]].map(([i, t]) => `<span>${ic(i)}${esc(t)}</span>`).join("");
    $("#c-img").src = img(c.img);
    $("#c-price").innerHTML = `<b>${c.price} ₪</b><small>شامل المواد والتدريب العملي</small>`;
    $("#c-enroll").href = url.enroll(c.id);
    $("#c-learn").innerHTML = c.learn.map(l => `<li>${ic("check-c")}${esc(l)}</li>`).join("");
    $("#c-req").textContent = c.req;
    $("#c-who").innerHTML = c.who.map(w => `<span class="pill">${esc(w)}</span>`).join("");
    const nL = c.mods.reduce((a, m) => a + m[1].length, 0);
    $("#c-sum").textContent = `${c.mods.length} وحدات · ${nL} درسًا · ${c.hours} ساعة`;
    $("#c-mods").innerHTML = c.mods.map((m, i) => `<div class="mod${i === 0 ? " open" : ""}"><button aria-expanded="${i === 0}"><span class="n">${String(i + 1).padStart(2, "0")}</span>${esc(m[0])}<small>${m[1].length} دروس</small>${ic("chev", "cv")}</button><ul>${m[1].map((l, j) => `<li>${ic(j === m[1].length - 1 && i === c.mods.length - 1 ? "flask" : "play")}${esc(l)}${i === 0 && j === 0 ? "<em>معاينة</em>" : ""}<span>${(j + 2) * 15} دقيقة</span></li>`).join("")}</ul></div>`).join("");
    $("#c-cert").textContent = c.t;
    $("#c-pimg").src = img(c.mode === "أونلاين" ? "04" : "10", 1);
    $("#c-ptext").textContent = c.mode === "أونلاين" ? "الدورة أونلاين بالكامل، مع تمارين تفاعلية وحالات دراسية وجلسة مراجعة مباشرة مع المدرّب. يمكنك إضافة جلسة عملية حضورية اختيارية في مختبر المهارات." : "جزء أساسي من الدورة يتم في مختبر المهارات على دمى ومحاكيات وأدوات حقيقية، بمجموعات صغيرة وبإشراف مباشر من المدرّب، حتى تتقن المهارة قبل تطبيقها في بيئة العمل.";
    $("#c-related").innerHTML = C.filter(x => x.cat === c.cat && x.id !== c.id).concat(C.filter(x => x.cat !== c.cat)).slice(0, 3).map(card).join("");
    watch();
    scrollTo({ top: 0 });
  };
  $("#c-mods").addEventListener("click", e => { const b = e.target.closest(".mod>button"); if (!b) return; const m = b.parentElement; m.classList.toggle("open"); b.setAttribute("aria-expanded", m.classList.contains("open")); });
  $(".play").addEventListener("click", () => toast("الفيديو التعريفي يُضاف عند توفره"));
  addEventListener("hashchange", show); show();
}
