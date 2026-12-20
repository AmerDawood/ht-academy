/*
 * تسجيل دخول الإدارة (واجهة فقط): تحقق بسيط من الحقول، إظهار كلمة السر، ثم الانتقال للوحة.
 * لما ينربط بالـ backend: النموذج بيبعت POST لـ Laravel والتحقق بيصير هناك.
 */
const $=s=>document.querySelector(s);
const ADMIN=(window.HTA&&window.HTA.adminUrl)||"index.html";
const toast=m=>{const t=$("#toast");t.querySelector("span").textContent=m;t.classList.add("on");clearTimeout(t._t);t._t=setTimeout(()=>t.classList.remove("on"),2800)};
const err=(id,m)=>{$("#"+id+"-e").textContent=m;$("#"+id).closest(".f").classList.toggle("bad",!!m)};
$("#aleye").addEventListener("click",e=>{const p=$("#alp"),show=p.type==="password";p.type=show?"text":"password";
  e.currentTarget.setAttribute("aria-label",show?"إخفاء كلمة السر":"إظهار كلمة السر");e.currentTarget.querySelector("use").setAttribute("href",show?"#i-eye-off":"#i-eye")});
$("#alforgot").addEventListener("click",()=>toast("تواصل مع المدير العام ليعيد تعيين كلمة السر."));
["ale","alp"].forEach(id=>$("#"+id).addEventListener("input",()=>err(id,"")));
$("#alf").addEventListener("submit",e=>{e.preventDefault();
  const m=$("#ale").value.trim(),p=$("#alp").value;let ok=true;
  if(!m){err("ale","اكتب بريدك الإلكتروني.");ok=false}else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(m)){err("ale","البريد الإلكتروني مش مكتوب صح.");ok=false}
  if(!p){err("alp","اكتب كلمة السر.");ok=false}else if(p.length<8){err("alp","كلمة السر 8 خانات على الأقل.");ok=false}
  if(!ok){(document.querySelector(".f.bad input")||$("#ale")).focus();return}
  const b=$(".alog-go");b.setAttribute("aria-busy","true");b.lastChild.textContent="جاري الدخول…";
  setTimeout(()=>{location.href=ADMIN},700);
});
