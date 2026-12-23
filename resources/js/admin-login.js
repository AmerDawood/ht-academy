import { notify, formErrors } from "./components/alert.js";
import { t } from "./core/i18n.js";
/*
 * تسجيل دخول الإدارة: تحقق من الحقول، إظهار كلمة السر، وبعدين POST لـ Laravel (/admin/login).
 * بنسخة المعاينة (بدون سيرفر) بينتقل للوحة مباشرة.
 */
const $=s=>document.querySelector(s);
const ADMIN=(window.HTA&&window.HTA.adminUrl)||"index.html";
const toast=(m,k)=>notify(m,k);
const err=(id,m)=>{$("#"+id+"-e").textContent=m;$("#"+id).closest(".f").classList.toggle("bad",!!m)};
$("#aleye").addEventListener("click",e=>{const p=$("#alp"),show=p.type==="password";p.type=show?"text":"password";
  e.currentTarget.setAttribute("aria-label",show?t("إخفاء كلمة السر"):t("إظهار كلمة السر"));e.currentTarget.querySelector("use").setAttribute("href",show?"#i-eye-off":"#i-eye")});
$("#alforgot").addEventListener("click",()=>toast("تواصل مع المدير العام ليعيد تعيين كلمة السر.","info"));
["ale","alp"].forEach(id=>$("#"+id).addEventListener("input",()=>err(id,"")));
$("#alf").addEventListener("submit",e=>{e.preventDefault();
  const m=$("#ale").value.trim(),p=$("#alp").value;let ok=true;
  if(!m){err("ale",t("اكتب بريدك الإلكتروني."));ok=false}else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(m)){err("ale",t("البريد الإلكتروني مش مكتوب صح."));ok=false}
  if(!p){err("alp",t("اكتب كلمة السر."));ok=false}else if(p.length<8){err("alp",t("كلمة السر 8 خانات على الأقل."));ok=false}
  if(!ok){(document.querySelector(".f.bad input")||$("#ale")).focus();formErrors([$("#ale-e").textContent,$("#alp-e").textContent]);return}
  const b=$(".alog-go"),label=b.lastChild.textContent;b.setAttribute("aria-busy","true");b.lastChild.textContent=t("جاري الدخول…");
  const done=()=>{b.removeAttribute("aria-busy");b.lastChild.textContent=label};
  if(!window.HTA||!window.HTA.loginUrl){setTimeout(()=>{location.href=ADMIN},700);return}
  fetch(window.HTA.loginUrl,{method:"POST",credentials:"same-origin",headers:{"Content-Type":"application/json","Accept":"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({email:m,password:p,remember:$("#alrem").checked})})
    .then(async r=>{const j=await r.json().catch(()=>({}));
      if(r.ok){location.href=j.redirect||ADMIN;return}
      done();
      if(r.status===429){err("ale",t("محاولات كثيرة. استنى دقيقة وجرّب."));toast("محاولات كثيرة. استنى دقيقة وجرّب.","error");return}
      if(r.status===419){toast("انتهت صلاحية الصفحة، بنحدّثها.");setTimeout(()=>location.reload(),1200);return}
      const e=j.errors||{};err("ale",(e.email||[])[0]||"");err("alp",(e.password||[])[0]||"");if(Object.keys(e).length)formErrors(e);else toast("صار خطأ، جرّب مرة ثانية.","error")})
    .catch(()=>{done();toast("ما في اتصال بالسيرفر.","error")});
});
