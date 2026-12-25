/*
 * حقل رفع ملف واضح بكل المنصة: منطقة سحب وإفلات، ومعاينة للي انختار (صورة، فيديو، أو ملف باسمه وحجمه)
 * مع زر استبدال وزر حذف. بيشتغل لحاله على أي <input type="file" data-up> (حتى اللي بينضاف بعدين للصفحة).
 *
 *   data-up-hint     سطر مساعدة تحت العنوان (الأنواع والحجم)
 *   data-up-max      أكبر حجم بالميغا
 *   data-up-current  رابط الملف الحالي (للمعاينة) و data-up-name اسمه
 *   data-up-rm       اسم حقل مخفي بينبعت فيه 1 لما ينحذف الملف الحالي
 *   data-up-instant  الرفع بيصير فورًا (الصفحة بتسمع change)، والحذف بيبعث حدث up-remove
 *   data-up-nodel    بدون زر حذف للملف الحالي
 * input._up.set(url, name) بيغيّر الملف الحالي، و input._up.reset() بيرجّع الحقل لحالته الأولى.
 * input._up.progress(loaded, total, note) بيعرض شريط تقدّم الرفع (وزر إيقاف بيبعث حدث up-cancel)، و input._up.idle() بيرجّعه.
 * input._up.hint(text) بيغيّر سطر المساعدة.
 */
import { confirmBox, alertError } from './alert.js';
import { t } from "../core/i18n.js";

const svg = n => `<svg class="ic" aria-hidden="true"><use href="#i-${n}"/></svg>`;
const esc = s => String(s ?? "").replace(/[&<>"']/g, m => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[m]));
const IMG = /\.(png|jpe?g|gif|webp|avif|svg)(\?|$)/i, VID = /\.(mp4|webm|mov|m4v|ogg)(\?|$)/i;
const size = b => b >= 1073741824 ? (b / 1073741824).toFixed(2) + " GB" : b > 1048576 ? (b / 1048576).toFixed(1) + " MB" : Math.max(1, Math.round(b / 1024)) + " KB";
const extOf = n => (String(n).split("?")[0].split(".").pop() || "file").slice(0, 4).toUpperCase();

function kindOf(input, name, type = "") {
  if (input.dataset.upKind) return input.dataset.upKind;
  if (type.startsWith("image/") || IMG.test(name)) return "image";
  if (type.startsWith("video/") || VID.test(name)) return "video";
  return "file";
}

function enhance(input) {
  if (input._up) return;
  const host = input.closest("label");
  const box = document.createElement(host ? "div" : "label");
  const accept = input.accept || "";
  const only = t => accept && accept.split(",").every(a => a.trim().startsWith(t));
  const what = only("image") ? t("الصورة") : only("video") ? t("الفيديو") : t("الملف");
  const zoneIc = only("image") ? "image" : only("video") ? "play" : "upload";
  box.className = "up" + ("upBig" in input.dataset ? " big" : "");
  box.innerHTML = `<div class="up-zone"><span class="up-ic">${svg(zoneIc)}</span><span class="up-tx"><b>${t("اسحب")} ${what} ${t("هون أو")} <u>${t("اختار من جهازك")}</u></b>${input.dataset.upHint ? `<small>${esc(input.dataset.upHint)}</small>` : ""}</span></div>
    <div class="up-card" hidden><div class="up-pv"></div><div class="up-meta"><b class="up-n"></b><small class="up-s"></small><div class="up-bar" hidden><i></i></div></div>
    <div class="up-acts"><button type="button" class="up-btn del" data-up-cancel hidden>${svg("x")}<span>${t("وقّف الرفع")}</span></button><button type="button" class="up-btn" data-up-re>${svg("upload")}<span>${t("استبدال")}</span></button><button type="button" class="up-btn del" data-up-del>${svg("trash")}<span>${t("حذف")}</span></button></div></div>`;
  input.after(box); box.prepend(input);
  if (host) host.classList.add("up-host");

  const card = box.querySelector(".up-card"), zone = box.querySelector(".up-zone"), pv = box.querySelector(".up-pv");
  let current = input.dataset.upCurrent ? { url: input.dataset.upCurrent, name: input.dataset.upName || t("الملف الحالي") } : (input.dataset.upName ? { url: "", name: input.dataset.upName } : null);
  let removed = false, blob = null;

  const rmField = on => {
    const n = input.dataset.upRm; if (!n) return;
    let h = box.querySelector(`input[type=hidden][name="${n}"]`);
    if (on && !h) { h = document.createElement("input"); h.type = "hidden"; h.name = n; h.value = "1"; box.append(h); }
    if (!on && h) h.remove();
  };
  const show = (name, url, meta, kind, isNew) => {
    zone.hidden = true; card.hidden = false; box.classList.add("has"); box.classList.toggle("is-new", !!isNew);
    box.querySelector(".up-n").textContent = name;
    box.querySelector(".up-s").textContent = meta;
    pv.className = "up-pv k-" + kind;
    pv.innerHTML = kind === "image" && url ? `<img src="${esc(url)}" alt="">`
      : kind === "video" && url ? `<video src="${esc(url)}" muted playsinline preload="metadata" controls></video>`
      : `<span class="up-ext">${esc(extOf(name))}</span>`;
    box.querySelector("[data-up-del]").hidden = !isNew && "upNodel" in input.dataset;
  };
  const render = () => {
    if (blob) { URL.revokeObjectURL(blob); blob = null; }
    const f = input.files[0];
    if (f) { const k = kindOf(input, f.name, f.type); if (k !== "file") blob = URL.createObjectURL(f); show(f.name, blob, size(f.size) + (" "+t("· جاهز للرفع")), k, true); return; }
    if (current && !removed) { show(current.name, current.url, current.url ? t("الملف الحالي") : t("مرفوع من قبل"), kindOf(input, current.url || current.name), false); return; }
    zone.hidden = false; card.hidden = true; box.classList.remove("has", "is-new");
  };
  const take = files => {
    const f = files?.[0]; if (!f) return;
    const max = +input.dataset.upMax;
    if (max && f.size > max * 1048576) { alertError(`${t("حجم")} ${what} ${t("أكبر من")} ${max} ${t("ميغا.")}`, t("الملف كبير")); return; }
    const acc = input.accept || "";
    if (acc && !acc.split(",").some(a => { a = a.trim(); return a.endsWith("/*") ? f.type.startsWith(a.slice(0, -1)) : a.startsWith(".") ? f.name.toLowerCase().endsWith(a) : f.type === a; })) { alertError(`${t("نوع الملف مش مناسب، اختار")} ${what}.`); return; }
    const dt = new DataTransfer(); dt.items.add(f); input.files = dt.files;
    input.dispatchEvent(new Event("change", { bubbles: true }));
  };

  input.addEventListener("change", () => { const max = +input.dataset.upMax, f = input.files[0];
    if (f && max && f.size > max * 1048576) { input.value = ""; alertError(`${t("حجم")} ${what} ${t("أكبر من")} ${max} ${t("ميغا.")}`, t("الملف كبير")); }
    render(); });
  ["dragenter", "dragover"].forEach(t => box.addEventListener(t, e => { e.preventDefault(); box.classList.add("ov"); }));
  ["dragleave", "drop"].forEach(t => box.addEventListener(t, e => { e.preventDefault(); box.classList.remove("ov"); }));
  box.addEventListener("drop", e => take(e.dataTransfer.files));
  box.addEventListener("click", async e => {
    if (e.target.closest("[data-up-cancel]")) { e.preventDefault(); input.dispatchEvent(new CustomEvent("up-cancel", { bubbles: true })); return; }
    if (box.classList.contains("busy")) { e.preventDefault(); return; }
    if (e.target.closest("[data-up-re]")) { e.preventDefault(); input.click(); return; }
    if (!e.target.closest("[data-up-del]")) return;
    e.preventDefault();
    if (input.files.length) { input.value = ""; input.dispatchEvent(new Event("change", { bubbles: true })); return; }
    if (!(await confirmBox({ title: `${t("تحذف")} ${what}${t("؟")}`, text: current?.name || "", confirm: t("حذف"), icon: "warning", danger: true }))) return;
    if ("upInstant" in input.dataset) { input.dispatchEvent(new CustomEvent("up-remove", { bubbles: true })); return; }
    removed = true; rmField(true); render(); input.dispatchEvent(new Event("change", { bubbles: true }));
  });

  input._up = {
    set(url, name) { current = url || name ? { url: url || "", name: name || t("الملف الحالي") } : null; removed = false; rmField(false); input.value = ""; render(); },
    reset() { removed = false; rmField(false); input.value = ""; render(); },
    get removed() { return removed; },
    progress(loaded, total, note) {
      const pct = total ? Math.min(100, Math.floor(loaded / total * 100)) : 0;
      box.classList.add("busy");
      box.querySelector(".up-bar").hidden = false;
      box.querySelector(".up-bar i").style.width = pct + "%";
      box.querySelector(".up-s").textContent = note || `${t("جاري الرفع")} \u2066${pct}%\u2069 · \u2066${size(loaded)}\u2069 ${t("من")} \u2066${size(total)}\u2069`;
      box.querySelector("[data-up-cancel]").hidden = !!note;
      box.querySelector("[data-up-re]").hidden = true; box.querySelector("[data-up-del]").hidden = true;
    },
    idle() {
      box.classList.remove("busy");
      box.querySelector(".up-bar").hidden = true;
      box.querySelector("[data-up-cancel]").hidden = true; box.querySelector("[data-up-re]").hidden = false;
      render();
    },
    hint(text) {
      input.dataset.upHint = text || "";
      let s = box.querySelector(".up-tx small");
      if (!s && text) { s = document.createElement("small"); box.querySelector(".up-tx").append(s); }
      if (s) s.textContent = text || "";
    },
  };
  render();
}

export function initUploads(root = document) { root.querySelectorAll("input[type=file][data-up]").forEach(enhance); }

if (typeof window !== "undefined" && !window.__htUp) {
  window.__htUp = true;
  const run = () => { initUploads(); new MutationObserver(ms => { if (ms.some(m => m.addedNodes.length)) initUploads(); }).observe(document.body, { childList: true, subtree: true }); };
  document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", run) : run();
}
