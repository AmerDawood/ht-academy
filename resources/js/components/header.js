/* الهيدر: يصير صلب عند التمرير، والقائمة الجانبية للجوال */
import { $, $$ } from '../core/dom.js';

export default function initHeader() {
  const hdr = $(".hdr");
  if (hdr && hdr.classList.contains("over")) {
    const on = () => hdr.classList.toggle("solid", scrollY > 40);
    addEventListener("scroll", on, { passive: true }); on();
  }
  const drawer = $(".drawer");
  $(".burger")?.addEventListener("click", () => { drawer.classList.add("open"); $(".x", drawer).focus(); });
  drawer && $$(".scrim,.x", drawer).forEach(b => b.addEventListener("click", () => drawer.classList.remove("open")));
  addEventListener("keydown", e => { if (e.key === "Escape") { drawer?.classList.remove("open"); $(".filters")?.classList.remove("open"); } });
}
