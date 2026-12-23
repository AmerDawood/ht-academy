/* صفحة تفاصيل الدورة */
import { $, ic, esc, toast } from '../core/dom.js';
import { C, catName, img, url, currentCourseId, MINE } from '../core/data.js';
import { card, price, mine } from '../components/course-card.js';
import { watch } from '../components/reveal.js';
import { t } from "../core/i18n.js";

// معاينة درس مجاني للزائر: فيديو، نص، أو ملف
let cur = null;
function preview(li) {
  const [i, j] = li.dataset.pv.split("-").map(Number), x = cur?.mods[i]?.[1][j], pv = x?.pv;
  if (!pv) return;
  if (pv.k === "link") { open(pv.u, "_blank", "noopener"); return; }
  let d = document.getElementById("pvDlg");
  if (!d) {
    d = document.createElement("dialog"); d.id = "pvDlg"; d.className = "pv-dlg";
    d.addEventListener("click", e => { if (e.target === d || e.target.closest("[data-x]")) d.close(); });
    d.addEventListener("close", () => { d.querySelector(".pv-b").innerHTML = ""; });
    d.innerHTML = `<div class="pv-in"><header><b></b><button type="button" data-x aria-label="${t("إغلاق")}">${ic("x")}</button></header><div class="pv-b"></div></div>`;
    document.body.append(d);
  }
  d.querySelector("header b").textContent = x.t;
  const body = pv.k === "embed" ? `<div class="pv-media"><iframe src="${esc(pv.u)}" title="${esc(x.t)}" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe></div>`
    : pv.k === "video" ? `<div class="pv-media"><video src="${esc(pv.u)}" controls autoplay></video></div>`
    : pv.k === "file" ? `${pv.b ? `<p class="pv-t">${esc(pv.b).replace(/\n/g, "<br>")}</p>` : ""}<a class="btn btn-p" href="${esc(pv.u)}" target="_blank" rel="noopener" download>${ic("download")}${t("حمّل الملف")}</a>`
    : `<div class="pv-t">${esc(pv.b).replace(/\n/g, "<br>")}</div>`;
  d.querySelector(".pv-b").innerHTML = body;
  d.showModal();
}

/* زر التسجيل: لو الطالب قدّم على الدورة من قبل، بيظهر «تم التقديم» وبيصير الزر لمتابعة الطلب بدل ما يقدّم مرة ثانية */
function enrollBtn(id) {
  const en = $("#c-enroll"), m = mine(id), s = MINE[id];
  en.dataset.html ??= en.innerHTML;
  $("#c-mine")?.remove();
  if (!m) { en.innerHTML = en.dataset.html; en.href = url.enroll(id); return; }
  const open = s === "active" || s === "graduated";
  const note = { pending: t("طلبك وصل والإدارة بتراجعه، ما في داعي تقدّم مرة ثانية."), suspended: t("تواصل مع الإدارة لتعرف التفاصيل.") }[s] || "";
  en.insertAdjacentHTML("beforebegin", `<div class="mine-box ${m[0]}" id="c-mine">${ic(m[1])}<div><b>${m[2]}</b>${note ? `<small>${note}</small>` : ""}</div></div>`);
  en.href = open ? url.learn(id) : url.dashboard() + (s === "pending" ? "#payments" : "#support");
  en.innerHTML = `${open ? t("ادخل الدورة") : s === "pending" ? t("تابع طلبك من لوحتك") : t("تواصل مع الإدارة")} ${ic("arrow-l")}`;
}

export default function init() {
  const show = () => {
    const c = C.find(x => x.id === currentCourseId()) || C[0];
    document.title = c.t + (" "+t("| أكاديمية حسن الطهراوي"));
    $("#c-cat").textContent = catName(c.cat) + " · " + c.lvl;
    $("#c-crumb").textContent = c.t;
    $("#c-title").textContent = c.t;
    $("#c-en").textContent = c.en;
    $("#c-desc").textContent = c.d;
    $("#c-pills").innerHTML = [["clock", c.hours + (" "+t("ساعة تدريبية"))], ["calendar", c.weeks + (c.weeks > 2 ? (" "+t("أسابيع")) : c.weeks == 2 ? (" "+t("أسبوعان")) : (" "+t("أسبوع")))], ["layers", c.mods.length + (" "+t("وحدات"))], ["map-pin", c.mode], ["signal", c.lvl], ["award", t("شهادة موثّقة")]].map(([i, t]) => `<span>${ic(i)}${esc(t)}</span>`).join("");
    $("#c-img").src = img(c.img);
    $("#c-price").innerHTML = `<b>${c.price} ₪</b><small>${t("شامل المواد والتدريب العملي")}</small>`;
    enrollBtn(c.id);
    $("#c-learn").innerHTML = c.learn.map(l => `<li>${ic("check-c")}${esc(l)}</li>`).join("");
    $("#c-req").textContent = c.req;
    $("#c-who").innerHTML = c.who.map(w => `<span class="pill">${esc(w)}</span>`).join("");
    // الدروس جاية من لوحة الإدارة: {t, ty, du, free, pv}. البيانات التجريبية فيها عناوين بس
    const L = l => typeof l === "string" ? { t: l } : l;
    const TI = { video: "play", text: "doc", live: "users", quiz: "quiz", file: "download" };
    const nL = c.mods.reduce((a, m) => a + m[1].length, 0);
    $("#c-sum").textContent = `${c.mods.length} ${t("وحدات ·")} ${nL} ${t("درسًا ·")} ${c.hours} ${t("ساعة")}`;
    $("#c-mods").innerHTML = c.mods.map((m, i) => `<div class="mod${i === 0 ? " open" : ""}"><button aria-expanded="${i === 0}"><span class="n">${String(i + 1).padStart(2, "0")}</span>${esc(m[0])}<small>${m[1].length} ${t("دروس")}</small>${ic("chev", "cv")}</button><ul>${m[1].map((x, j) => { const l = L(x); return `<li${l.pv ? ` class="pv" data-pv="${i}-${j}" role="button" tabindex="0"` : ""}>${ic(TI[l.ty] || "play")}${esc(l.t)}${l.free ? `<em>${l.pv ? t("شاهد مجانًا") : t("معاينة")}</em>` : ""}${l.du ? `<span>${esc(l.du)}</span>` : ""}</li>`; }).join("")}</ul></div>`).join("");
    cur = c;
    $("#c-cert").textContent = c.t;
    $("#c-pimg").src = img(c.mode === t("أونلاين") ? "04" : "10", 1);
    $("#c-ptext").textContent = c.mode === t("أونلاين") ? t("الدورة أونلاين بالكامل، مع تمارين تفاعلية وحالات دراسية وجلسة مراجعة مباشرة مع المدرّب. يمكنك إضافة جلسة عملية حضورية اختيارية في مختبر المهارات.") : t("جزء أساسي من الدورة يتم في مختبر المهارات على دمى ومحاكيات وأدوات حقيقية، بمجموعات صغيرة وبإشراف مباشر من المدرّب، حتى تتقن المهارة قبل تطبيقها في بيئة العمل.");
    $("#c-related").innerHTML = C.filter(x => x.cat === c.cat && x.id !== c.id).concat(C.filter(x => x.cat !== c.cat)).slice(0, 3).map(card).join("");
    watch();
    scrollTo({ top: 0 });
  };
  $("#c-mods").addEventListener("click", e => { const p = e.target.closest("li[data-pv]"); if (p) return preview(p); const b = e.target.closest(".mod>button"); if (!b) return; const m = b.parentElement; m.classList.toggle("open"); b.setAttribute("aria-expanded", m.classList.contains("open")); });
  $("#c-mods").addEventListener("keydown", e => { const p = e.target.closest("li[data-pv]"); if (p && (e.key === "Enter" || e.key === " ")) { e.preventDefault(); preview(p); } });
  $(".play").addEventListener("click", () => toast("الفيديو التعريفي يُضاف عند توفره", "info"));
  addEventListener("hashchange", show); show();
}
