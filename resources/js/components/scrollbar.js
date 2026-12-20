/* شريط تمرير خاص ثابت على يمين الصفحة (للماوس فقط). الشكل في resources/css/components/scrollbar.css */
export default function initScrollbar() {
  if (!matchMedia("(pointer:fine)").matches) return;
  const doc = document.documentElement;
  const bar = document.createElement("div");
  bar.className = "sbar";
  bar.setAttribute("aria-hidden", "true");
  const thumb = document.createElement("div");
  thumb.className = "sbar-thumb";
  bar.append(thumb);
  document.body.append(bar);
  doc.classList.add("has-sbar");

  const metrics = () => {
    const vh = innerHeight, sh = doc.scrollHeight;
    const h = Math.max(40, (vh * vh) / sh);
    return { vh, sh, h, max: sh - vh };
  };
  const update = () => {
    const { vh, h, max } = metrics();
    bar.classList.toggle("off", max <= 1);
    if (max <= 1) return;
    thumb.style.height = h + "px";
    thumb.style.transform = `translateY(${(vh - h) * Math.min(1, scrollY / max)}px)`;
  };
  addEventListener("scroll", update, { passive: true });
  addEventListener("resize", update);
  new ResizeObserver(update).observe(document.body);
  update();

  let startY = 0, startScroll = 0;
  thumb.addEventListener("pointerdown", e => {
    e.preventDefault();
    startY = e.clientY; startScroll = scrollY;
    bar.classList.add("drag");
    thumb.setPointerCapture(e.pointerId);
  });
  thumb.addEventListener("pointermove", e => {
    if (!bar.classList.contains("drag")) return;
    const { vh, h, max } = metrics();
    scrollTo({ top: startScroll + ((e.clientY - startY) * max) / (vh - h), behavior: "instant" });
  });
  const end = () => bar.classList.remove("drag");
  thumb.addEventListener("pointerup", end);
  thumb.addEventListener("pointercancel", end);

  // الضغط على المسار بينقل للمكان
  bar.addEventListener("pointerdown", e => {
    if (e.target !== bar) return;
    const { vh, h, max } = metrics();
    scrollTo({ top: ((e.clientY - h / 2) / (vh - h)) * max, behavior: "smooth" });
  });
}
