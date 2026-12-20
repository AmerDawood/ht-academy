/* الأسئلة الشائعة (أكورديون) */
import { $, $$, ic, esc } from '../core/dom.js';
import { FAQ } from '../core/data.js';

export default function initFaq() {
  const faq = $("#faq-list");
  if (faq) {
    faq.innerHTML = FAQ.map((q, i) => `<div class="qa rv"><button aria-expanded="false" aria-controls="a${i}"><span class="n">${String(i + 1).padStart(2, "0")}</span>${esc(q[0])}<span class="pm">${ic("plus")}</span></button><div class="ans" id="a${i}"><div><p>${esc(q[1])}</p></div></div></div>`).join("");
    faq.addEventListener("click", e => {
      const b = e.target.closest("button"); if (!b) return;
      const q = b.parentElement, open = !q.hasAttribute("open-q");
      $$(".qa", faq).forEach(x => { x.removeAttribute("open-q"); $("button", x).setAttribute("aria-expanded", "false"); });
      if (open) { q.setAttribute("open-q", ""); b.setAttribute("aria-expanded", "true"); }
    });
  }
}
