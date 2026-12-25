/*
 * لوحة الإدارة: التنقل بين الأقسام، الجداول والفلاتر، الشارتات، محرر المحتوى، إدارة الدورة (دروس/مهام/ملفات)، النوافذ المنبثقة.
 * بمشروع Laravel (LIVE): كل تعديل بينبعت لـ /admin/api/... وبيرجع السيرفر البيانات كاملة، فبنحدّث الشاشة منها.
 * بنسخة المعاينة: التعديلات بالذاكرة فقط.
 */
import { notify, confirmBox, success, warn, loading, closeAlert, formErrors, alertError } from '../components/alert.js';
import '../components/upload.js';
import { chunkUpload } from '../components/chunked.js';
import { ADM, LIVE, TR, VIEWS, GROUPS, CATS, TRAINERS, COURSES, CST, S_CURRICULUM, DEF_CURR, LTYPE, TASKS, FILES, STUDENTS, SST, PST, REQUESTS, PAYMENTS, INV, MONTHS, REV, ENR, REV_W, CERTS, MSGS, ADMINS, NOTES, SECTIONS, STATS, METHODS, ACADEMY, ME } from './data.js';
import { t, DATE_LOCALE } from "../core/i18n.js";

const ASSET = ((ADM && ADM.asset) || (window.HTA && window.HTA.asset) || 'assets').replace(/\/$/, '');
const STORE = (ADM && ADM.storage) || '';
const $=s=>document.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
const I=(n,c="")=>`<svg class="ic ${c}"><use href="#i-${n}"/></svg>`;
const esc=s=>String(s??"").replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const N=n=>Number(n).toLocaleString("en-US");
const SH=n=>`<span class="en">${N(n)}</span> ₪`;
const clone=o=>JSON.parse(JSON.stringify(o));
const course=id=>COURSES.find(c=>c.id===id)||{t:"—",img:"01"};
const cat=id=>CATS.find(c=>c.id===id)||{t:"—",c:"#0a628e",ic:"grid"};
const trn=id=>TRAINERS.find(tx=>tx.id===id)||{n:"—"};
const pill=(a)=>a?`<span class="pill ${a[1]}">${a[0]}</span>`:"";
const ini=n=>n.replace(/^(أ\.|د\.|م\.)\s*/,"").split(" ").slice(0,2).map(w=>w[0]).join("");
const GRIP=`<svg viewBox="0 0 14 20" aria-hidden="true"><circle cx="4" cy="4" r="1.6"/><circle cx="10" cy="4" r="1.6"/><circle cx="4" cy="10" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="4" cy="16" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>`;
const stat=(s,i)=>`<div class="card stat s3" style="--d:${i*60}ms"><div class="top"><span class="ico">${I(s[0])}</span>${s[3]?`<span class="tr">${s[3]}</span>`:""}</div><div class="v">${s[1]}</div><div class="l">${s[2]}</div></div>`;
const growth=g=>g==null?"":`<span class="en ${g<0?"dn":""}">${g>=0?"+":""}${g}%</span>`;
/* صورة: uploads/... (مرفوعة) أو رقم صورة جاهزة أو اسم ملف من assets/img */
const imgSrc=(v,small=true)=>{v=String(v||"");if(v.startsWith("blob:"))return v;if(v.startsWith("uploads/"))return STORE+v;if(/^\d{1,2}$/.test(v))return `${ASSET}/img/photos/${v.padStart(2,"0")}${small?"-s":""}.webp`;return `${ASSET}/img/${v||"about.webp"}`};
const cimg=c=>c.imgUrl||imgSrc(c.img);

/* ---------- toast ---------- */
const toast=(m,k)=>notify(m,k);
document.addEventListener("click",e=>{const b=e.target.closest("[data-toast]");if(b){e.preventDefault();toast(b.dataset.toast)}});

/* ---------- السيرفر ---------- */
const put=(arr,v)=>{if(Array.isArray(v))arr.splice(0,arr.length,...v)};
let CS={};
function applyBoot(j,withContent=false){
  put(CATS,j.cats);put(TRAINERS,j.trainers);put(COURSES,j.courses);put(STUDENTS,j.students);put(REQUESTS,j.requests);put(PAYMENTS,j.payments);
  put(CERTS,j.certs);put(MSGS,j.msgs);put(ADMINS,j.admins);put(NOTES,j.notes);put(MONTHS,j.months);put(REV,j.rev);put(ENR,j.enr);put(REV_W,j.revW);put(METHODS,j.methods);
  Object.assign(STATS,j.stats||{});Object.assign(ACADEMY,j.academy||{});
  if(j.curriculum)CS=j.curriculum;
  if(withContent&&j.content){SEC=j.content;if(j.contentDirty)markDirty(true);else cleanState();$("#pubWhen").textContent=j.contentMeta||""}
  drawCounts();drawNotes();
}
const csrf=document.querySelector('meta[name="csrf-token"]')?.content||"";
/* طلب للسيرفر. بيرجع الرد (أو null بنسخة المعاينة، أو false لو فشل) */
async function api(method,path,body,withContent=false){
  if(!LIVE)return null;
  const isF=body instanceof FormData,up=isF&&[...body.values()].some(v=>v instanceof File&&v.size);
  if(up)loading(t("جاري رفع الملف…"));
  try{
    const r=await fetch(ADM.api+path,{method,credentials:"same-origin",headers:{"Accept":"application/json","X-CSRF-TOKEN":csrf,"X-Requested-With":"XMLHttpRequest",...(body&&!isF?{"Content-Type":"application/json"}:{})},body:isF?body:(body?JSON.stringify(body):undefined)});
    const j=await r.json().catch(()=>({}));
    if(!r.ok){
      if(r.status===401||r.status===419){toast("انتهت الجلسة، سجّل دخولك من جديد.","error");setTimeout(()=>location.reload(),1600);return false}
      closeAlert();if(j.errors&&Object.keys(j.errors).length){formErrors(j.errors);return false}
      toast((r.status===413?t("الملف أكبر من المسموح."):(j.message&&!/server error/i.test(j.message)?j.message:t("صار خطأ، جرّب مرة ثانية."))),"error");return false}
    if(up)closeAlert();
    if(j.courses)applyBoot(j,withContent);
    return j;
  }catch{toast("ما في اتصال بالسيرفر، جرّب مرة ثانية.","error");return false}
}
const fd=(form,extra={})=>{const f=new FormData(form);$$("input[type=checkbox]",form).forEach(c=>{f.delete(c.name);if(c.checked)f.append(c.name,"1")});$$("input[type=file]",form).forEach(c=>{if(!c.files.length)f.delete(c.name)});for(const[k,v]of Object.entries(extra)){f.delete(k);f.append(k,v)}return f};

/* ---------- nav ---------- */
$("#navs").innerHTML=Object.entries(GROUPS).map(([g,tx])=>`<h6>${tx}</h6><nav>${VIEWS.filter(v=>v[3]==g).map(v=>`<a href="#${v[0]}" data-v="${v[0]}">${I(v[2])}<span>${v[1]}</span>${v[4]!=null?`<span class="cnt en" id="cnt-${v[0]}">${v[4]}</span>`:""}</a>`).join("")}</nav>`).join("");
const setCnt=(v,n)=>{const e=$("#cnt-"+v);if(e){e.textContent=n;e.hidden=!n}};
const drawCounts=()=>{if(TR){setCnt("grading",toGrade().length);return}setCnt("requests",REQUESTS.length);setCnt("messages",MSGS.filter(m=>m.nw).length)};

/* ---------- modal ---------- */
const md=$("#md"),mdF=$("#mdF");
const fld=(l,n,tx="text",v="",o={})=>{
  const cls=o.full?"f full":"f",req=o.req?" required":"",dir=o.ltr?' dir="ltr" class="en"':"";
  if(tx==="select")return `<label class="${cls}">${l}<select name="${n}">${o.opts.map(x=>{const[val,lab]=Array.isArray(x)?x:[x,x];return `<option value="${esc(val)}"${val==v?" selected":""}>${esc(lab)}</option>`}).join("")}</select></label>`;
  if(tx==="textarea")return `<label class="${cls}">${l}<textarea name="${n}"${req}>${esc(v)}</textarea></label>`;
  if(tx==="check")return `<div class="tg ${o.full?"full":""}"><div><p>${l}</p>${o.hint?`<small>${o.hint}</small>`:""}</div><input class="sw" type="checkbox" name="${n}" aria-label="${l}"${v?" checked":""}></div>`;
  // ملف: حقل رفع بمعاينة (components/upload.js). cur رابط الملف الحالي، cn اسمه، rm حقل الحذف، hint، max بالميغا
  if(tx==="file"){const a=(k,v)=>v!=null&&v!==""?` ${k}="${esc(v)}"`:"";return `<label class="${cls}">${l}<input type="file" name="${n}" data-up${a("accept",o.accept)}${a("data-up-current",o.cur)}${a("data-up-name",o.cn)}${a("data-up-rm",o.rm)}${a("data-up-hint",o.hint)}${a("data-up-max",o.max)}${o.nodel?" data-up-nodel":""}${o.big?" data-up-big":""}${req}></label>`}
  return `<label class="${cls}">${l}<input name="${n}" type="${tx}" value="${esc(v)}"${req}${dir}${tx==="number"?' inputmode="numeric" min="0"':""}${tx==="password"?' autocomplete="new-password" minlength="8"':""}></label>`};
let mdDone=null;
function openModal(title,body,onSave,btn=t("حفظ"),danger=false){
  $("#mdT").textContent=title;
  mdF.innerHTML=body+`<footer class="full"><button type="button" class="btn b-o" data-close>${t("إلغاء")}</button><button class="btn ${danger?"b-d":"b-p"}" type="submit">${I(danger?"trash":"check")}${btn}</button></footer>`;
  mdDone=onSave;md.classList.add("on");setTimeout(()=>mdF.querySelector("input:not([type=checkbox]):not([type=file]),textarea,select")?.focus(),60);
}
const closeModal=()=>{md.classList.remove("on");mdDone=null};
mdF.addEventListener("submit",async e=>{e.preventDefault();if(!mdDone)return;const d=Object.fromEntries(new FormData(mdF));$$("input[type=checkbox]",mdF).forEach(c=>d[c.name]=c.checked);
  const b=mdF.querySelector("[type=submit]");b.disabled=true;const r=await mdDone(d,mdF);b.disabled=false;if(r!==false)closeModal()});
md.addEventListener("click",async e=>{if(!(e.target===md||e.target.closest("[data-close]")))return;
  // فيديو كبير لسا بينرفع: ما بنسكّر النافذة بالغلط
  if(upCtl){if(!(await confirmBox({title:t("توقف رفع الملف؟"),text:t("الملف لسا بينرفع، ولو سكّرت هلأ رح يوقف الرفع."),confirm:t("إيقاف الرفع"),cancel:t("كمّل الرفع"),icon:"warning",danger:true})))return;upCtl?.abort()}
  closeModal()});
const confirmDel=async(what,fn)=>{if(!(await confirmBox({title:t("متأكد من الحذف؟"),html:`${t("رح ينحذف")} <b>${esc(what)}</b>${t("، وما بنقدر نرجّعه.")}`,confirm:t("حذف"),icon:"warning",danger:true})))return;loading(t("جاري الحذف…"));const r=await fn();if(r===false)return;success(t("انحذف بنجاح."))};

/* ---------- drawer ---------- */
const dw=$("#dw"),dwS=$("#dwS");
const openDw=html=>{$("#dwB").innerHTML=html;dw.classList.add("on");dwS.classList.add("on")};
const closeDw=()=>{dw.classList.remove("on");dwS.classList.remove("on")};
dwS.addEventListener("click",closeDw);dw.addEventListener("click",e=>{if(e.target.closest("[data-close]"))closeDw()});

/* ---------- sortable (سحب لإعادة الترتيب، بيشتغل بالماوس واللمس) ---------- */
function sortable(box,sel,done){
  box._done=done;if(box._sort)return;box._sort=1;
  box.addEventListener("pointerdown",e=>{
    const g=e.target.closest("button.grip");if(!g||!box.contains(g))return;
    const it=g.closest(sel);if(!it||it.parentElement!==box)return;
    e.preventDefault();it.classList.add("drag");
    const mv=ev=>{ev.preventDefault();const sib=[...box.children].filter(x=>x!==it&&x.matches(sel));
      const after=sib.find(x=>{const r=x.getBoundingClientRect();return ev.clientY<r.top+r.height/2});
      if(after){if(it.nextElementSibling!==after)box.insertBefore(it,after)}else if(box.lastElementChild!==it)box.appendChild(it);};
    const up=()=>{removeEventListener("pointermove",mv);removeEventListener("pointerup",up);removeEventListener("pointercancel",up);it.classList.remove("drag");
      const idx=[...box.children].filter(x=>x.matches(sel)).map(x=>+x.dataset.i);if(idx.some((v,i)=>v!==i))box._done(idx)};
    addEventListener("pointermove",mv,{passive:false});addEventListener("pointerup",up);addEventListener("pointercancel",up);
  });
}
const reorder=(arr,idx)=>{const c=idx.map(i=>arr[i]);arr.splice(0,arr.length,...c)};

/* ---------- charts ---------- */
function areaChart(el,labels,vals,unit){
  const w=el.clientWidth||600,h=el.clientHeight||260,pl=14,pr=48,pt=14,pb=28;
  const max=Math.ceil(Math.max(...vals,1)*1.15/1000)*1000||10,n=vals.length;
  const X=i=>pl+(i*(w-pl-pr)/Math.max(1,n-1)),Y=v=>pt+(h-pt-pb)*(1-v/max);
  const pts=vals.map((v,i)=>[X(i),Y(v)]);
  const line=pts.map((p,i)=>(i?"L":"M")+p[0].toFixed(1)+" "+p[1].toFixed(1)).join(" ");
  const grid=[0,.25,.5,.75,1].map(f=>{const y=Y(max*f);return `<line class="gl" x1="${pl}" x2="${w-pr+6}" y1="${y}" y2="${y}"/><text class="ax" x="${w-pr+10}" y="${y+4}" text-anchor="start">${max*f>=1000?+(max*f/1000).toFixed(1)+"k":Math.round(max*f)}</text>`}).join("");
  const step=w<480?2:1;
  const xl=labels.map((l,i)=>i%step?"":`<text class="ax" x="${X(i)}" y="${h-6}" text-anchor="middle">${l}</text>`).join("");
  el.innerHTML=`<svg viewBox="0 0 ${w} ${h}" role="img" aria-label="${unit}"><defs><linearGradient id="agr" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="var(--br)" stop-opacity=".32"/><stop offset="1" stop-color="var(--br)" stop-opacity="0"/></linearGradient></defs>${grid}${xl}
  <path class="ar" d="${line} L${pts[n-1][0]} ${Y(0)} L${pts[0][0]} ${Y(0)} Z"/><path class="ln" d="${line}"/><line class="xh" y1="${pt}" y2="${Y(0)}"/><circle class="dot" r="5"/><rect x="0" y="0" width="${w}" height="${h}" fill="transparent" class="hit"/></svg><div class="tip"></div>`;
  const svg=el.querySelector("svg"),tip=el.querySelector(".tip"),xh=el.querySelector(".xh"),dot=el.querySelector(".dot");
  const at=cx=>{const r=svg.getBoundingClientRect(),x=(cx-r.left)*w/r.width;let bi=0,bd=1e9;pts.forEach((p,i)=>{const d=Math.abs(p[0]-x);if(d<bd){bd=d;bi=i}});
    const[px,py]=pts[bi];xh.setAttribute("x1",px);xh.setAttribute("x2",px);dot.setAttribute("cx",px);dot.setAttribute("cy",py);
    tip.innerHTML=`<small>${labels[bi]}</small><b>${N(vals[bi])} ${unit}</b>`;tip.style.left=(px*r.width/w-tip.offsetWidth)+"px";tip.style.top=(py*r.height/h-6)+"px";el.classList.add("hov")};
  svg.addEventListener("pointermove",e=>at(e.clientX));svg.addEventListener("pointerdown",e=>at(e.clientX));svg.addEventListener("pointerleave",()=>el.classList.remove("hov"));
}
function barChart(el,labels,vals,unit,showAx=true){
  const w=el.clientWidth||300,h=el.clientHeight||200,pb=showAx?26:6,pt=10,n=vals.length,max=Math.max(...vals,1)*1.1;
  const bw=Math.min(34,(w/n)*.55),gap=w/n,mi=vals.indexOf(Math.max(...vals));
  const bars=vals.map((v,i)=>{const x=gap*(i+.5)-bw/2,bh=Math.max(2,(h-pt-pb)*v/max),y=h-pb-bh,r=Math.min(4,bh/2);
    return `<path class="bx ${i===mi&&v?"hi":""}" data-i="${i}" d="M${x} ${h-pb} V${y+r} q0 -${r} ${r} -${r} h${bw-2*r} q${r} 0 ${r} ${r} V${h-pb} Z"/>${showAx?`<text class="ax" x="${x+bw/2}" y="${h-7}" text-anchor="middle">${labels[i]}</text>`:""}`}).join("");
  el.innerHTML=`<svg viewBox="0 0 ${w} ${h}" role="img" aria-label="${unit}"><line class="gl" x1="0" x2="${w}" y1="${h-pb}" y2="${h-pb}"/>${bars}</svg><div class="tip"></div>`;
  const tip=el.querySelector(".tip"),svg=el.querySelector("svg");
  const show=b=>{const i=+b.dataset.i,r=svg.getBoundingClientRect(),bb=b.getBoundingClientRect();tip.innerHTML=`<small>${labels[i]}</small><b>${N(vals[i])} ${unit}</b>`;tip.classList.add("on");tip.style.left=(bb.left-r.left+bb.width/2-tip.offsetWidth/2)+"px";tip.style.transform="translateY(-110%)";tip.style.top=(bb.top-r.top-4)+"px"};
  svg.addEventListener("pointerover",e=>{const b=e.target.closest(".bx");if(b)show(b)});svg.addEventListener("pointerdown",e=>{const b=e.target.closest(".bx");if(b)show(b)});
  svg.addEventListener("pointerleave",()=>tip.classList.remove("on"));
}
const hbars=(el,rows,fmt=SH)=>{if(!rows.length){el.innerHTML=t("<p class=\"muted\" style=\"font-size:14px\">ما في بيانات لسا.</p>");return}const mx=Math.max(...rows.map(r=>r[1]),1);el.innerHTML=rows.map(r=>`<div class="hb"><span>${esc(r[0])}</span><b>${fmt(r[1])}</b><div class="bar"><i data-w="${(r[1]/mx*100).toFixed(1)}"></i></div></div>`).join("")};

/* ---------- overview ---------- */
let revN=12;
function drawOverview(){
  $("#kpis").innerHTML=[["users",N(STATS.students),t("طالب مسجّل"),STATS.studentsNew?`<span class="en">+${STATS.studentsNew}</span> ${t("هالشهر")}`:""],["pay",SH(STATS.revMonth),(t("إيرادات")+" ")+MONTHS.at(-1),growth(STATS.revGrowth)],["user-plus",N(STATS.enrMonth),t("تسجيل جديد هالشهر"),growth(STATS.enrGrowth)],["layers",String(COURSES.filter(c=>c.st==="published").length),t("دورة منشورة"),`<span class="en">${COURSES.filter(c=>c.st==="draft").length}</span> ${t("مسودة")}`]].map(stat).join("");
  const SS=[[t("نشط"),STATS.active,"var(--ok)"],[t("متخرّج"),STATS.graduated,"var(--st)"],[t("بانتظار الموافقة"),STATS.pending,"#e0a23c"],[t("موقوف"),STATS.suspended,"var(--bad)"]];
  const tot=SS.reduce((a,s)=>a+s[1],0);$("#stuTotal").textContent=N(tot);
  $("#stuStk").innerHTML=tot?SS.filter(s=>s[1]).map(s=>`<i style="width:${s[1]/tot*100}%;background:${s[2]}" title="${s[0]}: ${s[1]}"></i>`).join(""):"";
  $("#stuLeg").innerHTML=SS.map(s=>`<div><i style="background:${s[2]}"></i>${s[0]}<b>${s[1]}</b></div>`).join("");
  $("#todo").innerHTML=NOTES.length?NOTES.map(n=>`<a class="li" href="#${n[3]}"><span class="ico ${n[3]==="payments"?"b":n[3]==="requests"?"w":""}">${I(n[0])}</span><div class="bd"><p>${n[1]}</p><small>${n[2]}</small></div>${I("arrow-l","sm")}</a>`).join(""):t("<div class=\"empty\">ما في شي بانتظارك. كله تمام.</div>");
  const top=[...COURSES].sort((a,b)=>b.stu-a.stu).slice(0,5);
  $("#topC").innerHTML=top.map(c=>`<tr class="click" data-go="course-${c.id}"><td><div class="tc"><img src="${cimg(c)}" alt=""><b>${esc(c.t)}</b></div></td><td><b class="en">${c.stu}</b></td><td>${SH(c.rev)}</td><td><span class="en">${c.rate?"★ "+c.rate:"—"}</span></td></tr>`).join("");
  drawRev();
}
function drawRev(){const L=MONTHS.slice(-revN),V=REV.slice(-revN);$("#revTotal").textContent=N(V.reduce((a,b)=>a+b,0));const g=V.at(-2)?Math.round((V.at(-1)/V.at(-2)-1)*100):null;$("#revGrowth").textContent=g==null?"—":(g>=0?"+":"")+g+"%";$("#revGrowth").className="en "+(g==null||g>=0?"up":"dn");
  areaChart($("#revChart"),L,V,"₪");barChart($("#enrChart"),MONTHS.slice(-6).map(m=>m.slice(0,3)),ENR.slice(-6),t("تسجيل"),true)}
$("#revRange")?.addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;$$("#revRange button").forEach(x=>x.setAttribute("aria-pressed",x===b));revN=+b.dataset.r;drawRev()});

/* ---------- courses ---------- */
let cF="all";
const fillCatSel=()=>{const v=$("#cCat").value;$("#cCat").innerHTML=`<option value="all">${t("كل التصنيفات")}</option>`+CATS.map(c=>`<option value="${c.id}">${esc(c.t)}</option>`).join("");if(v)$("#cCat").value=v;if(!$("#cCat").value)$("#cCat").value="all"};
function drawCourses(){
  fillCatSel();
  $("#cK").innerHTML=[["layers",COURSES.length,t("إجمالي الدورات")],["eye",COURSES.filter(c=>c.st==="published").length,t("منشورة")],["doc",COURSES.filter(c=>c.st==="draft").length,t("مسودات")],["users",N(COURSES.reduce((a,c)=>a+c.stu,0)),t("طالب بالدورات")]].map(stat).join("");
  const q=$("#cQ").value.trim(),cc=$("#cCat").value;
  const L=COURSES.filter(c=>(cF==="all"||c.st===cF)&&(cc==="all"||c.cat===cc)&&(!q||c.t.includes(q)));
  $("#cT").innerHTML=L.length?L.map((c,i)=>`<article class="card tc-c" style="--d:${i*50}ms"><a class="im" href="#course-${c.id}"><img src="${cimg(c)}" alt="">${pill(CST[c.st])}</a>
    <div class="im-acts"><button class="ia" data-dup="${c.id}" aria-label="${t("نسخ الدورة")}" title="${t("نسخ الدورة")}">${I("copy")}</button><button class="ia del" data-del-course="${c.id}" aria-label="${t("حذف")}" title="${t("حذف")}">${I("trash")}</button></div>
    <div class="bd"><h3><a href="#course-${c.id}">${esc(c.t)}</a></h3><small class="muted">${c.cat?esc(cat(c.cat).t)+" · ":""}${esc(t(c.mode||""))}</small>
    <div class="tc-m"><span>${I("user","sm")}${c.tr?esc(trn(c.tr).n):t("بدون مدرّب")}</span><b>${SH(c.price)}</b></div>
    <div class="nums"><span><b class="en">${lessonsOf(c)}</b>${t("درس")}</span><span><b class="en">${tasksOf(c)}</b>${t("مهام")}</span><span><b class="en">${c.stu}</b>${t("طلاب")}</span></div>
    ${tWait(c)?`<a class="tc-w" href="#course-${c.id}:tasks">${I("edit","sm")}${tWait(c)} ${t("تسليمات بانتظار التصحيح")}</a>`:""}
    <div class="acts"><a class="btn b-p b-s" href="#course-${c.id}:curr">${I("book")}${t("المحتوى والدروس")}</a><a class="btn b-o b-s" href="#course-${c.id}:info">${I("info")}${t("المعلومات")}</a><a class="btn b-o b-s" href="#course-${c.id}:stu">${I("users")}${t("الطلاب")}</a></div></div></article>`).join(""):`<div class="card empty">${t("ما في دورات بهالفلتر.")}</div>`;
}
$("#cSt")?.addEventListener("click",e=>{const b=e.target.closest(".chip");if(!b)return;$$("#cSt .chip").forEach(x=>x.setAttribute("aria-pressed",x===b));cF=b.dataset.f;drawCourses()});
$("#cCat")?.addEventListener("change",drawCourses);$("#cQ")?.addEventListener("input",drawCourses);
document.addEventListener("click",async e=>{
  const d=e.target.closest("[data-del-course]");if(d){e.stopPropagation();const c=course(d.dataset.delCourse);confirmDel(c.t,async()=>{if(LIVE){const j=await api("DELETE","/courses/"+c.id);if(j)refresh();return j}COURSES.splice(COURSES.indexOf(c),1);drawCourses()});return}
  const p=e.target.closest("[data-dup]");if(p){e.stopPropagation();const c=course(p.dataset.dup);
    if(LIVE){if(await api("POST",`/courses/${c.id}/duplicate`)){refresh();toast("انعملت نسخة كمسودة.")}return}
    const n={...clone(c),id:c.id+"-copy"+Date.now()%1000,t:c.t+(" "+t("(نسخة)")),st:"draft",stu:0,rev:0};COURSES.splice(COURSES.indexOf(c)+1,0,n);drawCourses();toast("انعملت نسخة كمسودة.");return}
  const r=e.target.closest("tr[data-go]");if(r&&!e.target.closest("a,button"))location.hash=r.dataset.go;
});
const courseFields=(c={})=>fld(t("اسم الدورة"),"t","text",c.t||"",{full:1,req:1})+fld(t("الاسم بالإنجليزي (بيستخدم للرابط)"),"en","text",c.en||"",{full:1,ltr:1})+fld(t("التصنيف"),"cat","select",c.cat,{opts:CATS.map(x=>[x.id,x.t])})+fld(t("المدرّب"),"tr","select",c.tr,{opts:[["",t("بدون مدرّب")],...TRAINERS.map(x=>[x.id,x.n])]})+fld(t("السعر (₪)"),"price","number",c.price??150)+fld(t("عدد الساعات"),"hours","number",c.hours??20)+fld(t("المستوى"),"lvl","select",c.lvl,{opts:[t("مبتدئ"),t("متوسط"),t("متقدم")]})+fld(t("طريقة التدريب"),"mode","select",c.mode,{opts:[t("حضوري"),t("أونلاين"),t("مدمج")]});
function newCourse(){openModal(t("دورة جديدة"),courseFields(),async d=>{
  if(LIVE){const j=await api("POST","/courses",{...d,price:+d.price||0,hours:+d.hours||0});if(!j)return false;toast("انضافت الدورة كمسودة. كمّل دروسها وملفاتها.");location.hash="course-"+j.created;return}
  const id="c"+Date.now()%100000;COURSES.unshift({id,t:d.t,cat:d.cat,tr:d.tr,lvl:d.lvl,mode:d.mode,hours:+d.hours||0,price:+d.price||0,img:"04",st:"draft",stu:0,rev:0,rate:0});toast("انضافت الدورة كمسودة. كمّل دروسها وملفاتها.");location.hash="course-"+id},t("إنشاء الدورة"))}

/* ---------- course editor ---------- */
let cur=null,cTab="info";
const cstate=id=>CS[id]||(CS[id]={curr:clone(S_CURRICULUM[id]||DEF_CURR),tasks:clone(TASKS),files:clone(FILES)});
const fillCeSel=()=>{$("#ceCat").innerHTML=CATS.map(c=>`<option value="${c.id}">${esc(c.t)}</option>`).join("");$("#ceTr").innerHTML=`<option value="">${t("بدون مدرّب")}</option>`+TRAINERS.map(tx=>`<option value="${tx.id}">${esc(tx.n)}</option>`).join("")};
function openCourse(id){
  cur=COURSES.find(c=>c.id===id);if(!cur){location.hash="courses";return}
  if(TR)tCourseInfo();else{
  fillCeSel();
  $("#ceHead").innerHTML=`<img src="${cimg(cur)}" alt=""><div><h2>${esc(cur.t)}</h2><div class="meta" style="margin-top:6px"><span class="pill">${esc(cat(cur.cat).t)}</span>${pill(CST[cur.st])}<span>${I("user")}${esc(trn(cur.tr).n)}</span><span>${I("users")}<span class="en">${cur.stu}</span> ${t("طالب")}</span></div></div>
    <div class="acts">${LIVE&&cur.st!=="draft"?`<a class="btn b-o" href="${ADM.site.replace(/\/$/,"")}/courses/${encodeURIComponent(cur.id)}" target="_blank" rel="noopener">${I("eye")}${t("معاينة")}</a>`:`<button class="btn b-o" data-toast="${cur.st==="draft"?t("الدورة مسودة، انشرها عشان تشوفها بالموقع."):t("فتح صفحة الدورة بالموقع (نموذج للعرض).")}">${I("eye")}${t("معاينة")}</button>`}<button class="btn b-p" id="ceSave">${I(cur.st==="draft"?"send":"check")}${cur.st==="draft"?t("نشر الدورة"):t("حفظ")}</button></div>`;
  const f=$("#ceForm");["t","cat","tr","lvl","mode","hours","price"].forEach(k=>f.elements[k].value=cur[k]??"");
  if(cur.d!=null)f.elements.d.value=cur.d;if(cur.learn!=null)f.elements.learn.value=cur.learn;
  $("#cePub").checked=cur.st!=="draft";$("#ceOpen").checked=cur.st!=="closed";$("#ceHot").checked=!!cur.hot;$("#ceImgIn")._up?.set(cimg(cur),String(cur.img).startsWith("uploads/")?t("صورة مرفوعة"):t("صورة افتراضية"));
  }
  setTab(cTab);drawCurr();drawTasks();drawFiles();
  drawCStu();
}
/* لوحة المدرّب: رأس الدورة وتبويب المعلومات (الوصف فقط، والباقي للعرض) */
function tCourseInfo(){
  const s=cstate(cur.id),nl=s.curr.reduce((a,m)=>a+m.les.filter(l=>l[8]!=="t").length,0);
  $("#ceHead").innerHTML=`<img src="${cimg(cur)}" alt=""><div><h2>${esc(cur.t)}</h2><div class="meta" style="margin-top:6px">${cur.cat?`<span class="pill">${esc(cat(cur.cat).t)}</span>`:""}${pill(CST[cur.st])}<span>${I("book")}<span class="en">${nl}</span> ${t("درس")}</span><span>${I("users")}<span class="en">${cur.stu}</span> ${t("طلاب")}</span></div></div>
    <div class="acts">${cur.st!=="draft"?`<a class="btn b-o" href="${ADM.site.replace(/\/$/,"")}/courses/${encodeURIComponent(cur.id)}" target="_blank" rel="noopener">${I("eye")}${t("صفحتها بالموقع")}</a>`:""}<button class="btn b-p" data-act="add-lesson">${I("plus")}${t("درس جديد")}</button></div>`;
  const f=$("#ceForm");["d","learn","who","req"].forEach(k=>f.elements[k].value=cur[k]??"");
  const facts=[[t("التصنيف"),cur.cat?esc(cat(cur.cat).t):"—"],[t("المستوى"),esc(t(cur.lvl||"—"))],[t("طريقة التدريب"),esc(t(cur.mode||"—"))],[t("عدد الساعات"),`<span class="en">${cur.hours||"—"}</span>`],[t("الحالة"),pill(CST[cur.st])]];
  $("#ceFacts").innerHTML=facts.map(([k,v])=>`<dt>${k}</dt><dd>${v}</dd>`).join("");
}
/* تبويب «الطلاب» بالدورة: نفس طلاب صفحة الطلاب لهالدورة، والضغط على طالب بيفتح تفاصيله */
function drawCStu(){if(!cur)return;const st=STUDENTS.filter(x=>x.c===cur.id);$("#nStu").textContent=st.length;
  if(TR){$("#ceStu").innerHTML=st.length?st.map(tStuRow(false)).join(""):`<tr><td colspan="5" class="empty">${t("ما في طلاب بهالدورة لسا. لما إدارة الأكاديمية توافق على طلبات التسجيل بيظهروا هون.")}</td></tr>`;anim();return}
  $("#ceStu").innerHTML=st.length?st.map(x=>`<tr class="click" data-stu="${x.id}"><td><div class="tc"><span class="av">${ini(x.n)}</span><div><b>${esc(x.n)}</b><small class="en">${x.id}</small></div></div></td><td><div class="mini"><div class="bar"><i data-w="${x.p}"></i></div><b class="en">${x.p}%</b></div></td><td>${pill(PST[x.pay])}</td><td>${pill(SST[x.st])}</td></tr>`).join(""):`<tr><td colspan="4" class="empty">${t("ما في طلاب مسجّلين بهالدورة لسا. لما توافق على طلب تسجيل بيظهر هون.")}</td></tr>`;anim()}
const setTab=tx=>{cTab=tx;$$("#ceTabs button").forEach(b=>b.setAttribute("aria-pressed",b.dataset.t===tx));$$(".cpane").forEach(p=>p.classList.toggle("on",p.id==="p-"+tx));anim()};
$("#ceTabs").addEventListener("click",e=>{const b=e.target.closest("button");if(b)setTab(b.dataset.t)});
const saveCourse=async(patch,msg)=>{if(LIVE){const ok=await api("PUT","/courses/"+cur.id,patch);openCourse(cur.id);if(!ok)return}else{Object.assign(cur,patch);if(patch.hot!==undefined)cur.hot=patch.hot?1:null;openCourse(cur.id)}if(msg)toast(msg)};
$("#ceForm").addEventListener("submit",e=>{e.preventDefault();const f=e.target,p={};if(TR){["d","learn","who","req"].forEach(k=>p[k]=f.elements[k].value);saveCourse(p,t("انحفظ وصف الدورة، وبيظهر بصفحتها بالموقع."));return}["t","cat","tr","lvl","mode","d","learn"].forEach(k=>p[k]=f.elements[k].value);p.hours=+f.elements.hours.value||0;p.price=+f.elements.price.value||0;saveCourse(p,t("انحفظت معلومات الدورة."))});
$("#v-course").addEventListener("click",e=>{if(e.target.closest("#ceSave")){if(cur.st==="draft")saveCourse({st:"published"},t("انتشرت الدورة على الموقع."));else $("#ceForm").requestSubmit()}});
$("#cePub")?.addEventListener("change",e=>saveCourse({st:e.target.checked?"published":"draft"},e.target.checked?t("الدورة صارت ظاهرة بالموقع."):t("الدورة صارت مسودة ومخفية.")));
$("#ceOpen")?.addEventListener("change",e=>{if(cur.st==="draft"){e.target.checked=true;toast("انشر الدورة أول.");return}saveCourse({st:e.target.checked?"published":"closed"},e.target.checked?t("التسجيل مفتوح."):t("التسجيل مغلق."))});
$("#ceHot")?.addEventListener("change",e=>saveCourse({hot:e.target.checked},e.target.checked?t("الدورة بتظهر بالأكثر طلبًا."):t("شلناها من الأكثر طلبًا.")));

function drawCurr(){
  // خطوات الوحدة: دروس ومهام مع بعض (آخر خانة بالدرس: "t" = مهمة). بتترتب بالسحب وبتظهر للطالب بنفس الترتيب
  const s=cstate(cur.id),n=s.curr.reduce((a,m)=>a+m.les.length,0);$("#nLes").textContent=n;
  const isT=l=>l[8]==="t";
  $("#curr").innerHTML=s.curr.map((m,mi)=>`<div class="mod" data-i="${mi}"><header><button class="grip" aria-label="${t("اسحب لترتيب الوحدة")}">${GRIP}</button><b>${t("الوحدة")} ${mi+1}: ${esc(m.t)}</b><small><span class="en">${m.les.length}</span> ${t("خطوات")}</small><button class="ia" data-ed-mod="${mi}" aria-label="${t("تعديل الوحدة")}">${I("edit")}</button><button class="ia del" data-del-mod="${mi}" aria-label="${t("حذف الوحدة")}">${I("trash")}</button></header>
    <div class="lessons" data-m="${mi}">${m.les.map((l,li)=>`<div class="les${isT(l)?" is-task":""}" data-i="${li}"><button class="grip" aria-label="${t("اسحب لترتيب الخطوة")}">${GRIP}</button><span class="ico">${I(isT(l)&&l[9]===t("اختبار")?"quiz":(LTYPE[l[1]]||LTYPE.video)[0])}</span><div class="bd"><p>${esc(l[0])}</p><small>${isT(l)&&l[9]?(l[9]===t("اختبار")?t("اختبار"):(t("مهمة ·")+" ")+esc(l[9])):(LTYPE[l[1]]||LTYPE.video)[1]}${isT(l)&&l[10]?(" "+t("· تابعة للدرس اللي قبلها")):""}${!isT(l)&&l[9]?` · <span>${esc(fmtAt(l[9]))}</span>`:""}${!isT(l)&&l[10]?` · <span>${esc(l[10])}</span>`:""}${l[2]?` · <span>${esc(l[2])}</span>`:""}${l[7]?` · <a class="lnk" href="${esc(l[7])}" target="_blank" rel="noopener">${t("مرفق")}</a>`:""}</small></div>${l[3]?t("<span class=\"pill ok\">معاينة مجانية</span>"):""}${isT(l)?`<button class="ia" data-ed-task-id="${l[4]}" aria-label="${t("تعديل المهمة")}">${I("edit")}</button><button class="ia del" data-del-task-id="${l[4]}" aria-label="${t("حذف المهمة")}">${I("trash")}</button>`:`${LIVE?`<button class="ia" data-add-task-l="${mi}|${l[4]}" aria-label="${t("إضافة مهمة أو اختبار لهالدرس")}" title="${t("مهمة أو اختبار لهالدرس")}">${I("plus")}</button>`:""}<button class="ia" data-ed-les="${mi}-${li}" aria-label="${t("تعديل الدرس")}">${I("edit")}</button><button class="ia del" data-del-les="${mi}-${li}" aria-label="${t("حذف الدرس")}">${I("trash")}</button>`}</div>`).join("")||t("<p class=\"muted\" style=\"padding:10px 4px;font-size:14px\">ما في خطوات بهالوحدة لسا.</p>")}</div>
    <div class="add"><button class="addrow" data-add-les="${mi}">${I("plus")}${t("إضافة درس")}</button>${LIVE?`<button class="addrow" data-add-task-m="${mi}">${I("edit")}${t("إضافة مهمة أو اختبار")}</button>`:""}</div></div>`).join("")||`<div class="empty">${t("ابدأ بإضافة وحدة للدورة.")}</div>`;
  sortable($("#curr"),".mod",async idx=>{const ids=idx.map(i=>s.curr[i].id);reorder(s.curr,idx);drawCurr();if(LIVE&&await api("POST",`/courses/${cur.id}/modules/order`,{ids}))drawCurr()});
  $$("#curr .lessons").forEach(b=>sortable(b,".les",async idx=>{const m=s.curr[+b.dataset.m],ids=idx.map(i=>(isT(m.les[i])?"t":"l")+m.les[i][4]);reorder(m.les,idx);drawCurr();if(LIVE&&await api("POST",`/modules/${m.id}/lessons/order`,{ids}))drawCurr()}));
}
/* حقول الدرس بتتغير حسب نوعه. show: الحقول الظاهرة، lab: تسمياتها، req: المطلوب. الحقول المخفية بتتعطل فما بتنبعت، والسيرفر بيمسح اللي ما بيخص النوع */
const LF={
  video:{show:"du url d file free",hint:t("الطالب بيشوف الفيديو جوّا صفحة الدورة. حط رابط يوتيوب أو فيميو، أو ارفع ملف الفيديو."),lab:{du:t("مدة الفيديو"),url:t("رابط الفيديو (يوتيوب، فيميو أو رابط MP4)"),d:t("وصف الفيديو (اختياري)"),file:t("أو ارفع ملف الفيديو")},ph:{du:t("مثال: 12 دقيقة"),url:"https://youtu.be/…"},accept:"video/*"},
  text:{show:"du d file free",hint:t("درس مكتوب بيقرأه الطالب بصفحة الدورة."),lab:{du:t("وقت القراءة"),d:t("نص الدرس"),file:t("مرفق للدرس (اختياري)")},ph:{du:t("مثال: 5 دقائق"),d:t("اكتب الشرح هون. كل سطر جديد بيظهر سطر جديد عند الطالب.")},req:"d",rows:12},
  live:{show:"at loc du url d file",hint:t("جلسة مع المدرّب بالقاعة أو أونلاين. الطالب بيشوف الموعد والمكان، وزر الانضمام لو في رابط."),lab:{at:t("موعد الجلسة"),loc:t("المكان (القاعة أو العنوان)"),du:t("مدة الجلسة"),url:t("رابط الانضمام (إذا الجلسة أونلاين)"),d:t("ملاحظات للطلاب (اختياري)"),file:t("مرفق للجلسة (اختياري)")},ph:{loc:t("مثال: مختبر المهارات، الطابق الثاني"),du:t("مثال: ساعتين"),url:"https://meet.google.com/…",d:t("شو لازم يحضّروا أو يجيبوا معهم")}},
  quiz:{show:"du url d",hint:t("اختبار على رابط خارجي (Google Forms أو غيره). الطالب بيفتحه بزر «ابدأ الاختبار»."),lab:{du:t("مدة الاختبار"),url:t("رابط الاختبار"),d:t("تعليمات الاختبار (اختياري)")},ph:{du:t("مثال: 20 دقيقة"),url:"https://forms.gle/…",d:t("عدد الأسئلة، علامة النجاح، أي ملاحظة")},req:"url"},
  file:{show:"d file free",hint:t("ملف بيحمّله الطالب (PDF، عرض، صور…)."),lab:{d:t("وصف الملف (اختياري)"),file:t("الملف للتحميل")},req:"file"}};
const LKEYS=["at","loc","du","url","d","file","free"];
const lessonForm=(l=["","video","",0],mi=0)=>fld(t("عنوان الدرس"),"t","text",l[0],{full:1,req:1})+fld(t("الوحدة"),"m","select",mi,{opts:cstate(cur.id).curr.map((m,i)=>[i,`${t("الوحدة")} ${i+1}: ${m.t}`])})+fld(t("نوع الدرس"),"ty","select",l[1],{opts:Object.entries(LTYPE).filter(([k])=>k!=="task"&&(k!=="quiz"||l[1]==="quiz")).map(([k,v])=>[k,k==="quiz"?t("اختبار برابط خارجي (قديم)"):v[1]])})
  +`<p class="full muted lhint" id="lHint"></p>`+fld(t("موعد الجلسة"),"at","datetime-local",l[9]||"",{ltr:1})+fld(t("المكان"),"loc","text",l[10]||"")+fld(t("المدة"),"du","text",l[2])+fld(t("الرابط"),"url","url",l[5]||"",{ltr:1})+fld(t("الوصف"),"d","textarea",l[6]||"",{full:1})+fld(t("مرفق"),"file","file","",{full:1,cur:l[7]||"",cn:l[7]?`${t("الملف المرفوع (")}${String(l[11]||"").split(".").pop().toUpperCase()})`:"",rm:"rmfile"})+fld(t("معاينة مجانية للزوار"),"free","check",l[3],{full:1,hint:t("الدرس بيظهر بصفحة الدورة ويقدر الزائر يفتحه بدون تسجيل")});
/* بيطبّق حقول النوع المختار على نافذة الدرس */
function lessonUI(form,l){
  const had=!!(l&&l[7]),box=k=>form.elements[k]?.closest("label,.tg");
  const apply=()=>{const ty=form.elements.ty.value,c=LF[ty]||LF.video,show=c.show.split(" ");
    form.querySelector("#lHint").textContent=c.hint;
    LKEYS.forEach(k=>{const el=form.elements[k],b=box(k);if(!el||!b)return;
      const on=show.includes(k);
      b.style.display=on?"":"none";el.disabled=!on;
      if(b.tagName==="LABEL"&&b.firstChild.nodeType===3)b.firstChild.nodeValue=c.lab[k]||b.firstChild.nodeValue;
      if(el.tagName!=="SELECT"&&el.type!=="checkbox"&&el.type!=="file")el.placeholder=c.ph?.[k]||"";
      el.required=on&&c.req===k&&!(k==="file"&&had&&!removed())});
    form.elements.d.rows=c.rows||4;form.elements.file.accept=ty==="video"?c.accept:"";
    // الفيديو لحد 1 جيجا (بينرفع على قطع)، باقي المرفقات لحد 200 ميغا
    const f=form.elements.file,mb=upMb(ty);f.dataset.upMax=mb;
    f._up?.hint(ty==="video"?`${t("MP4 أو MOV أو WebM، حتى")} ${mbTxt(mb)}`:`${t("حتى")} ${mbTxt(mb)}`);
    vReq()};
  // الفيديو: الرابط مطلوب إلا لو في ملف فيديو مرفوع أو مختار
  const removed=()=>!!form.querySelector('input[type=hidden][name=rmfile]');
  const vReq=()=>{const f=form.elements.file;if(LF[form.elements.ty.value]?.req==="file")f.required=!(had&&!removed());if(form.elements.ty.value!=="video")return;form.elements.url.required=!(f.files.length||(had&&!removed()))};
  const vExt=()=>{const f=form.elements.file,x=f.files[0];if(!x||form.elements.ty.value!=="video")return;
    if(!upExt().includes(String(x.name).split(".").pop().toLowerCase())){f._up?.reset();vReq();alertError(t("صيغة الفيديو لازم تكون MP4 أو MOV أو WebM."),t("صيغة مش مدعومة"))}};
  form.elements.ty.addEventListener("change",()=>{apply();vExt()});form.elements.file.addEventListener("change",()=>{vExt();vReq()});apply()}
/* رفع مرفق الدرس على قطع مع شريط تقدّم بحقل الرفع نفسه. بيرجع token أو null (ما في ملف) أو false (ما كمل) */
const UPC=()=>ADM?.upload||{};
const upMb=ty=>ty==="video"?(+UPC().video||1024):(+UPC().file||200);
const upExt=()=>UPC().ext||["mp4","m4v","mov","webm","ogv","ogg"];
const mbTxt=mb=>mb>=1024&&mb%1024===0?`${mb/1024} ${t("جيجا")}`:`${mb} ${t("ميغا")}`;
let upCtl=null;
addEventListener("beforeunload",e=>{if(upCtl){e.preventDefault();e.returnValue=""}});
async function sendBig(input){
  const file=input?.files?.[0];if(!file||input.disabled)return null;
  upCtl=new AbortController();const ctl=upCtl,stop=()=>ctl.abort();
  input.addEventListener("up-cancel",stop);input._up?.progress(0,file.size);
  try{
    const tok=await chunkUpload(file,{url:ADM.api+"/uploads",csrf,chunk:UPC().chunk,signal:ctl.signal,onProgress:(a,b)=>input._up?.progress(a,b)});
    input._up?.progress(file.size,file.size,t("انرفع الملف، جاري الحفظ…"));return tok}
  catch(e){input._up?.idle();
    if(e.name==="AbortError"){toast(t("وقّفنا رفع الملف."));return false}
    if(e.code==="session"){toast(t("انتهت الجلسة، سجّل دخولك من جديد."),"error");setTimeout(()=>location.reload(),1600);return false}
    alertError(e.code==="invalid"&&e.message?e.message:t("انقطع الاتصال وما قدرنا نكمّل رفع الملف. تأكد من النت وجرّب مرة ثانية."),t("ما كمل الرفع"));return false}
  finally{input.removeEventListener("up-cancel",stop);if(upCtl===ctl)upCtl=null}
}
const fmtAt=v=>{const d=new Date(v);return isNaN(d)?"":d.toLocaleString(DATE_LOCALE,{weekday:"long",day:"numeric",month:"long",hour:"numeric",minute:"2-digit"})};
function lessonModal(mi,li){const s=cstate(cur.id),ed=li!=null,l=ed?s.curr[mi].les[li]:undefined;
  if(!s.curr.length){toast("أضف وحدة للدورة أول.");return}
  openModal(ed?t("تعديل الدرس"):t("درس جديد"),lessonForm(l,mi),async(d,form)=>{
    if(LIVE){const to=s.curr[+d.m];const tok=await sendBig(form.elements.file);if(tok===false)return false;
      const f=fd(form,{m:to.id});if(tok){f.delete("file");f.append("upload",tok)}
      const j=ed?await api("POST",`/lessons/${l[4]}`,f):await api("POST",`/modules/${to.id}/lessons`,f);if(!j){form.elements.file._up?.idle();return false}drawCurr();toast(ed?t("انحفظ الدرس."):t("انضاف الدرس."));return}
    const nl=[d.t,d.ty,d.du||"",d.free?1:0];if(ed)s.curr[mi].les.splice(li,1);if(ed&&+d.m===mi)s.curr[mi].les.splice(li,0,nl);else s.curr[+d.m].les.push(nl);drawCurr();toast(ed?t("انحفظ الدرس."):t("انضاف الدرس."))},ed?t("حفظ"):t("إضافة الدرس"));
  lessonUI(mdF,l)}
/* أنواع المهام: نفس فكرة الدروس، كل نوع إله حقوله. الاختبار بينبني جوّا المنصة بأسئلة وإجابات وعلامات */
const TKIND={file:["upload",t("رفع ملف")],video:["play",t("تسليم فيديو")],text:["edit",t("إجابة مكتوبة")],link:["globe",t("رابط")],quiz:["quiz",t("اختبار")]};
const TF={
  file:{show:"grade due file late",hint:t("الطالب بيرفع ملف (PDF، Word، صور…) وإنت بتصحّحه وبتحط العلامة."),lab:{d:t("التعليمات"),file:t("ملف من المدرّب للطالب (اختياري)")}},
  video:{show:"grade due file late",hint:t("الطالب بيرفع فيديو (حتى 200 ميغا) أو بيحط رابطه، مثلًا فيديو تطبيق عملي."),lab:{d:t("شو المطلوب يصوّر"),file:t("فيديو أو ملف توضيحي (اختياري)")}},
  text:{show:"grade due file late",hint:t("الطالب بيكتب إجابته بصفحة المهمة."),lab:{d:t("السؤال أو المطلوب"),file:t("ملف مرفق (اختياري)")}},
  link:{show:"grade due file late",hint:t("الطالب بيحط رابط (درايف، يوتيوب، موقع…)."),lab:{d:t("التعليمات"),file:t("ملف مرفق (اختياري)")}},
  quiz:{show:"due tl late sa qb",hint:t("اختبار بينحل جوّا المنصة. الأسئلة الموضوعية بتتصحح لحالها، والإجابات القصيرة بتصحّحها إنت."),lab:{d:t("تعليمات الاختبار (اختياري)"),due:t("متاح لحد (اختياري)"),late:t("السماح بحلّه بعد الموعد")}}};
const TKEYS=["grade","due","tl","file","late","sa","qb"];
const QTYPE={single:t("خيار واحد"),multi:t("أكثر من خيار"),tf:t("صح أو خطأ"),short:t("إجابة قصيرة")};
const newQ=()=>({type:"single",text:"",options:["",""],correct:[0],points:1});
/* مكان المهمة: بعد درس، آخر وحدة، أو قسم «مهام الدورة» */
const posOpts=s=>[["",t("قسم «مهام الدورة» آخر الدورة")],...s.curr.flatMap((m,k)=>[["m"+m.id,`${t("آخر الوحدة")} ${k+1}: ${m.t}`],...m.les.filter(l=>l[8]!=="t").map(l=>["l"+l[4],`   ${t("بعد درس:")} ${l[0]}`])])];
function taskModal(i,mi,lessonId){const s=cstate(cur.id),ed=i!=null,tx=ed?s.tasks[i]:{t:"",d:"",due:"",grade:10,how:"file",pos:lessonId?"l"+lessonId:(mi!=null&&s.curr[mi]?"m"+s.curr[mi].id:""),qs:[newQ()],sa:true};
  const qs=clone(tx.qs&&tx.qs.length?tx.qs:[newQ()]);
  const body=fld(t("عنوان المهمة"),"t","text",tx.t,{full:1,req:1})+fld(t("نوع المهمة"),"how","select",tx.how||"file",{opts:Object.entries(TKIND).map(([k,v])=>[k,v[1]])})
    +(LIVE?fld(t("مكانها بخطوات الدورة"),"pos","select",tx.pos||"",{opts:posOpts(s)}):"")+`<p class="full muted lhint" id="tHint"></p>`
    +fld(t("التعليمات"),"d","textarea",tx.d,{full:1})+fld(t("موعد التسليم"),"due","date",tx.dueRaw||"")+fld(t("العلامة"),"grade","number",tx.grade)+fld(t("وقت الاختبار بالدقائق (فاضي = بدون وقت)"),"tl","number",tx.tl||"")
    +fld(t("ملف"),"file","file","",{full:1,cur:tx.file||"",cn:tx.file?`${t("الملف المرفوع (")}${tx.file.split(".").pop().toUpperCase()})`:"",rm:"rmfile",hint:t("حتى 200 ميغا")})
    +fld(t("السماح بالتسليم المتأخر"),"late","check",tx.late,{full:1})+fld(t("بعد التسليم الطالب بيشوف الإجابات الصحيحة"),"sa","check",tx.sa!==false,{full:1,hint:t("للأسئلة الموضوعية، بعد ما يسلّم")})
    +`<div class="qb full" id="qb"></div><input type="hidden" name="qs">`;
  openModal(ed?t("تعديل المهمة"):t("مهمة جديدة"),body,async(d,form)=>{
    const isQ=form.elements.how.value==="quiz";
    if(isQ){const bad=qs.findIndex(q=>!q.text.trim()||(q.type!=="short"&&(!q.correct.length||(q.type!=="tf"&&q.options.filter(o=>o.trim()).length<2))));
      if(bad>-1){toast(`${t("كمّل السؤال رقم")} ${bad+1}${t(": نصه، خياراته، والإجابة الصحيحة.")}`,"warning");return false}
      form.elements.qs.value=JSON.stringify(qs.map(q=>({...q,options:q.type==="tf"||q.type==="short"?[]:q.options})))}
    if(LIVE){const f=fd(form);if(!isQ)f.delete("qs");const j=ed?await api("POST",`/tasks/${tx.id}`,f):await api("POST",`/courses/${cur.id}/tasks`,f);if(!j)return false;drawTasks();drawCurr();toast(ed?t("انحفظت المهمة."):isQ?t("انضاف الاختبار وبيظهر للطلاب كخطوة."):t("انضافت المهمة وبتظهر للطلاب كخطوة."));return}
    const due=d.due?new Date(d.due).toLocaleDateString(DATE_LOCALE,{day:"numeric",month:"long"}):tx.due||t("بدون موعد");const nt={t:d.t,d:d.d,due,grade:isQ?qs.reduce((a,q)=>a+(+q.points||1),0):+d.grade||0,how:d.how,qs,sub:tx.sub||0,of:cur.stu||tx.of||0};if(ed)s.tasks[i]=nt;else s.tasks.unshift(nt);drawTasks();toast(ed?t("انحفظت المهمة."):t("انضافت المهمة وبتظهر للطلاب."))},ed?t("حفظ"):t("إضافة المهمة"));
  const form=mdF,box=k=>k==="qb"?$("#qb"):form.elements[k]?.closest("label,.tg");
  const drawQ=()=>{$("#qb").innerHTML=`<div class="qb-h"><b>${I("quiz")}${t("أسئلة الاختبار")}</b><span>${t("المجموع")} <b class="en">${qs.reduce((a,q)=>a+(+q.points||1),0)}</b> ${t("علامة")}</span></div>`
    +qs.map((q,qi)=>`<div class="qb-q" data-q="${qi}"><div class="qb-top"><span class="n en">${qi+1}</span><select data-k="type" aria-label="${t("نوع السؤال")}">${Object.entries(QTYPE).map(([k,v])=>`<option value="${k}"${k===q.type?" selected":""}>${v}</option>`).join("")}</select><label class="qb-pt">${t("العلامة")}<input type="number" min="1" max="100" inputmode="numeric" data-k="points" value="${+q.points||1}"></label>${qs.length>1?`<button type="button" class="ia del" data-qdel aria-label="${t("حذف السؤال")}">${I("trash")}</button>`:""}</div>
      <textarea data-k="text" rows="2" placeholder="${t("اكتب السؤال")}">${esc(q.text)}</textarea>
      ${q.type==="short"?`<input data-k="model" value="${esc(q.correct[0]||"")}" placeholder="${t("إجابة نموذجية تساعدك بالتصحيح (اختياري)")}">`
        :`<div class="qb-os">${(q.type==="tf"?[t("صح"),t("خطأ")]:q.options).map((o,oi)=>`<div class="qb-o"><label class="qb-c" title="${t("الإجابة الصحيحة")}"><input type="${q.type==="multi"?"checkbox":"radio"}" name="qc${qi}" data-k="correct" value="${oi}"${q.correct.includes(oi)?" checked":""}><span>${I("check")}</span></label>${q.type==="tf"?`<b>${o}</b>`:`<input data-k="opt" data-o="${oi}" value="${esc(o)}" placeholder="${t("الخيار")} ${oi+1}">${q.options.length>2?`<button type="button" class="ia" data-odel="${oi}" aria-label="${t("حذف الخيار")}">${I("x")}</button>`:""}`}</div>`).join("")}</div>
        <div class="qb-f">${q.type!=="tf"?`<button type="button" class="lnk" data-oadd>${I("plus","sm")}${t("إضافة خيار")}</button>`:"<span></span>"}<small class="muted">${q.type==="multi"?t("علّم كل الإجابات الصحيحة"):t("علّم الإجابة الصحيحة")}</small></div>`}</div>`).join("")
    +`<button type="button" class="addrow" data-qadd>${I("plus")}${t("إضافة سؤال")}</button>`};
  const qbEl=$("#qb");
  qbEl.addEventListener("input",e=>{const w=e.target.closest(".qb-q");if(!w)return;const q=qs[+w.dataset.q],k=e.target.dataset.k;
    if(k==="text")q.text=e.target.value;else if(k==="opt")q.options[+e.target.dataset.o]=e.target.value;else if(k==="model")q.correct=e.target.value.trim()?[e.target.value]:[];
    else if(k==="points"){q.points=Math.max(1,+e.target.value||1);$(".qb-h span b").textContent=qs.reduce((a,q)=>a+(+q.points||1),0)}});
  qbEl.addEventListener("change",e=>{const w=e.target.closest(".qb-q");if(!w)return;const q=qs[+w.dataset.q],k=e.target.dataset.k;
    if(k==="type"){const ty=e.target.value;q.type=ty;q.correct=ty==="short"?[]:[0];if(ty!=="tf"&&ty!=="short"&&q.options.length<2)q.options=["",""];drawQ()}
    else if(k==="correct"){q.correct=$$(`input[data-k=correct]`,w).filter(x=>x.checked).map(x=>+x.value)}});
  qbEl.addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;const w=b.closest(".qb-q"),q=w?qs[+w.dataset.q]:null;
    if(b.dataset.qadd!=null){qs.push(newQ());drawQ();$$(".qb-q textarea",qbEl).pop()?.focus()}
    else if(b.dataset.qdel!=null){qs.splice(+w.dataset.q,1);drawQ()}
    else if(b.dataset.oadd!=null){q.options.push("");drawQ();$$(`.qb-q[data-q="${w.dataset.q}"] input[data-k=opt]`,qbEl).pop()?.focus()}
    else if(b.dataset.odel!=null){const oi=+b.dataset.odel;q.options.splice(oi,1);q.correct=q.correct.filter(c=>c!==oi).map(c=>c>oi?c-1:c);if(!q.correct.length)q.correct=[0];drawQ()}});
  const apply=()=>{const k=form.elements.how.value,c=TF[k]||TF.file,show=c.show.split(" ");$("#tHint").textContent=c.hint;
    TKEYS.forEach(n=>{const b=box(n);if(!b)return;const on=show.includes(n);b.style.display=on?"":"none";if(form.elements[n])form.elements[n].disabled=!on});
    const dl=form.elements.d.closest("label");dl.firstChild.nodeValue=c.lab.d||t("التعليمات");
    const due=form.elements.due.closest("label");due.firstChild.nodeValue=c.lab.due||t("موعد التسليم");
    const fl=form.elements.file.closest("label");fl.firstChild.nodeValue=c.lab.file||t("ملف");
    const lt=box("late");if(lt)$("p",lt).textContent=c.lab.late||t("السماح بالتسليم المتأخر");
    form.elements.qs.disabled=k!=="quiz";if(k==="quiz")drawQ()};
  form.elements.how.addEventListener("change",apply);apply()}
function drawTasks(){const s=cstate(cur.id);$("#nTask").textContent=s.tasks.length;
  $("#tasks").innerHTML=s.tasks.map((tx,i)=>`<div class="task"><div><h4>${esc(tx.t)}</h4><p class="muted" style="font-size:13.5px;margin-top:2px">${esc(tx.d)}</p><div class="meta"><span class="pill">${I((TKIND[tx.how]||TKIND.file)[0])}${(TKIND[tx.how]||TKIND.file)[1]}${tx.how==="quiz"&&tx.qs?` · <span class="en">${tx.qs.length}</span> ${t("سؤال")}`:""}</span><span>${I("calendar")}${tx.how==="quiz"?t("متاح لحد"):t("التسليم")}: ${esc(tx.due)}</span><span>${I("award")}${t("العلامة:")} <span class="en">${tx.grade}</span></span>${tx.lt?`<span>${I("book")}${t("بعد درس:")} ${esc(tx.lt)}</span>`:""}${tx.file?`<a class="lnk" href="${esc(tx.file)}" target="_blank" rel="noopener">${I("doc","sm")}${t("الملف المرفق")}</a>`:""}</div></div>
  <div class="rowacts"><button class="ia" data-ed-task="${i}" aria-label="${t("تعديل")}">${I("edit")}</button><button class="ia del" data-del-task="${i}" aria-label="${t("حذف")}">${I("trash")}</button></div>
  ${LIVE?`<div class="sub">${tx.mt?`<span class="pill nv">${t("ضمن:")} ${esc(tx.mt)}</span>`:t("<span class=\"pill nv\">قسم مهام الدورة</span>")} ${t("سلّم")} <b class="en" style="color:var(--head)">${tx.sub}/${tx.of}</b><div class="bar"><i data-w="${tx.of?Math.min(100,tx.sub/tx.of*100):0}"></i></div>${tx.sub?`<button class="lnk" data-subs="${i}">${t("التسليمات والتصحيح")}${(tx.subs||[]).some(x=>!x.ok)?` <span class="pill wr">${tx.subs.filter(x=>!x.ok).length} ${t("بدون علامة")}</span>`:""}</button>`:`<small class="muted">${tx.howT?esc(tx.howT)+" · ":""}${tx.late?t("التسليم المتأخر مسموح"):t("بدون تسليم متأخر")}</small>`}</div>`:`<div class="sub">${t("سلّم")} <b class="en" style="color:var(--head)">${tx.sub}/${tx.of}</b><div class="bar"><i data-w="${tx.of?tx.sub/tx.of*100:0}"></i></div><button class="lnk" data-toast="${t("فتح تسليمات الطلاب للتصحيح (نموذج للعرض).")}">${t("عرض التسليمات")}</button></div>`}</div>`).join("")||`<div class="empty">${t("ما في مهام لسا.")}</div>`;anim()}
/* تسليمات الطلاب على مهمة: قراءة التسليم وتحميل الملف ووضع العلامة والملاحظة */
function subsModal(tx){if(!tx)return;
  const body=(tx.subs||[]).map(x=>`<div class="sbm full"><div class="sbh"><b>${esc(x.n)}</b><small class="muted">${esc(x.w)}</small>${x.ok?t("<span class=\"pill ok\">مصحّحة</span>"):t("<span class=\"pill wr\">بدون علامة</span>")}</div>${x.b?`<p class="sbt">${esc(x.b)}</p>`:""}${x.ln?`<a class="lnk en" href="${esc(x.ln)}" target="_blank" rel="noopener">${I("globe","sm")}${esc(x.ln.length>60?x.ln.slice(0,60)+"…":x.ln)}</a>`:""}${x.f?`<a class="lnk" href="${esc(x.f)}">${I("download","sm")}${esc(x.fn||t("الملف المرفوع"))}</a>`:""}
    ${x.qa&&x.qa.length?`<div class="qa"><p class="muted" style="font-size:13px">${t("التصحيح التلقائي:")} <b class="en" style="color:var(--head)">${x.auto??0}</b> ${t("من")} <span class="en">${tx.grade}</span>${x.qa.some(q=>q.ok===null)?(" "+t("· في إجابات قصيرة بدها تصحيحك")):""}</p><ol>${x.qa.map(q=>`<li class="${q.ok===true?"ok":q.ok===false?"no":"wait"}"><b>${esc(q.text)}</b> <small class="en">(${q.points})</small><span>${t("إجابته:")} ${esc(q.given||t("بدون إجابة"))}</span>${q.ok!==true&&q.right?`<span class="muted">${q.ok===null?t("الإجابة النموذجية"):t("الصح")}: ${esc(q.right)}</span>`:""}</li>`).join("")}</ol></div>`:""}
    <div class="sbg"><label class="f">${t("العلامة من")} <span class="en">${tx.grade}</span><input name="g_${x.id}" type="number" inputmode="numeric" min="0" max="${tx.grade}" value="${x.g??(x.qa&&x.qa.length?x.auto??"":"")}"></label><label class="f">${t("ملاحظة للطالب")}<input name="fb_${x.id}" value="${esc(x.fb)}"></label></div></div>`).join("")||t("<p class=\"full muted\">ما في تسليمات لسا.</p>");
  openModal(`${t("تسليمات:")} ${tx.t}`,body,async d=>{
    let n=0;for(const x of tx.subs||[]){const g=d["g_"+x.id],fb=d["fb_"+x.id]||"";if(g===""||g==null)continue;if(String(x.g)===String(g)&&x.fb===fb)continue;
      if(!(await api("POST",`/submissions/${x.id}/grade`,{grade:+g,feedback:fb})))return false;n++}
    if(curView==="course"&&cur){drawTasks();drawCStu()}else refresh();if(n)toast(`${t("انحفظت")} ${n} ${n>1?t("علامات"):t("علامة")} ${t("وبتظهر للطلاب.")}`)},t("حفظ العلامات"))}
function drawFiles(){const s=cstate(cur.id);$("#nFile").textContent=s.files.length;
  $("#files").innerHTML=s.files.map((f,i)=>`<div class="fi"><span class="ext ${esc(f[1])}">${esc(String(f[1]).toUpperCase())}</span><div class="bd"><p title="${esc(f[0])}">${esc(f[0])}</p><small class="en">${f[2]}</small></div>${f[4]?`<a class="ia" href="${esc(f[4])}" target="_blank" rel="noopener" aria-label="${t("تحميل")}">${I("download")}</a>`:`<button class="ia" data-toast="${t("تحميل الملف (نموذج للعرض).")}" aria-label="${t("تحميل")}">${I("download")}</button>`}<button class="ia del" data-del-file="${i}" aria-label="${t("حذف")}">${I("trash")}</button></div>`).join("")||t("<p class=\"muted\" style=\"font-size:14px\">ما في ملفات لسا.</p>")}
const addFiles=async list=>{const s=cstate(cur.id);
  if(LIVE){const f=new FormData();[...list].forEach(x=>f.append("files[]",x));if(await api("POST",`/courses/${cur.id}/files`,f)){drawFiles();toast(`${t("انرفع")} ${list.length} ${t("ملف.")}`)}return}
  [...list].forEach(f=>{const ext=(f.name.split(".").pop()||"file").toLowerCase().slice(0,4),kb=f.size/1024;s.files.unshift([f.name.replace(/\.[^.]+$/,""),ext,kb>1024?(kb/1024).toFixed(1)+" MB":Math.max(1,Math.round(kb))+" KB"])});drawFiles();toast(`${t("انرفع")} ${list.length} ${t("ملف (بالمعاينة فقط).")}`)};
$("#fileIn").addEventListener("change",e=>{if(e.target.files.length)addFiles([...e.target.files]);e.target.value=""});
const drop=$("#drop");["dragenter","dragover"].forEach(tx=>drop.addEventListener(tx,e=>{e.preventDefault();drop.classList.add("ov")}));["dragleave","drop"].forEach(tx=>drop.addEventListener(tx,e=>{e.preventDefault();drop.classList.remove("ov")}));drop.addEventListener("drop",e=>{if(e.dataTransfer.files.length)addFiles([...e.dataTransfer.files])});
$("#v-course").addEventListener("click",e=>{
  const tx=e.target.closest("button,[data-act]");if(!tx||!cur)return;const s=cstate(cur.id),D=tx.dataset;
  if(D.act==="add-lesson")lessonModal(0);
  else if(D.act==="add-module")openModal(t("وحدة جديدة"),fld(t("اسم الوحدة"),"t","text","",{full:1,req:1}),async d=>{if(LIVE){if(!(await api("POST",`/courses/${cur.id}/modules`,{t:d.t})))return false;drawCurr()}else{s.curr.push({t:d.t,les:[]});drawCurr()}toast("انضافت الوحدة.")},t("إضافة"));
  else if(D.act==="add-task")taskModal();
  else if(D.addLes)lessonModal(+D.addLes);
  else if(D.edLes){const[a,b]=D.edLes.split("-").map(Number);lessonModal(a,b)}
  else if(D.delLes){const[a,b]=D.delLes.split("-").map(Number),l=s.curr[a].les[b];confirmDel(l[0],async()=>{if(LIVE){const j=await api("DELETE",`/lessons/${l[4]}`);if(j)drawCurr();return j}s.curr[a].les.splice(b,1);drawCurr()})}
  else if(D.edMod){const m=s.curr[+D.edMod];openModal(t("تعديل الوحدة"),fld(t("اسم الوحدة"),"t","text",m.t,{full:1,req:1}),async d=>{if(LIVE){if(!(await api("PUT",`/modules/${m.id}`,{t:d.t})))return false}else m.t=d.t;drawCurr()})}
  else if(D.delMod){const m=s.curr[+D.delMod];confirmDel(m.t+(" "+t("وكل دروسها")),async()=>{if(LIVE){const j=await api("DELETE",`/modules/${m.id}`);if(j)drawCurr();return j}s.curr.splice(+D.delMod,1);drawCurr()})}
  else if(D.edTask)taskModal(+D.edTask);
  else if(D.addTaskM)taskModal(null,+D.addTaskM);
  else if(D.addTaskL){const[a,b]=D.addTaskL.split("|");taskModal(null,+a,+b)}
  else if(D.edTaskId)taskModal(s.tasks.findIndex(x=>x.id==D.edTaskId));
  else if(D.subs)subsModal(s.tasks[+D.subs]);
  else if(D.delTask||D.delTaskId){const tk=D.delTaskId?s.tasks.find(x=>x.id==D.delTaskId):s.tasks[+D.delTask];confirmDel(tk.t+(tk.sub?(" "+t("وتسليمات الطلاب عليها")):""),async()=>{if(LIVE){const j=await api("DELETE",`/tasks/${tk.id}`);if(j){drawTasks();drawCurr()}return j}s.tasks.splice(+D.delTask,1);drawTasks()})}
  else if(D.delFile){const f=s.files[+D.delFile];confirmDel(f[0],async()=>{if(LIVE){const j=await api("DELETE",`/files/${f[3]}`);if(j)drawFiles();return j}s.files.splice(+D.delFile,1);drawFiles()})}
});
document.addEventListener("change",async e=>{const i=e.target.closest("input[data-img]");if(!i||!i.files[0])return;
  if(i.dataset.img==="ceImg"){if(!LIVE){i._up?.set(URL.createObjectURL(i.files[0]),i.files[0].name);toast("تغيّرت الصورة (بالمعاينة فقط).");return}const f=new FormData();f.append("file",i.files[0]);if(await api("POST",`/courses/${cur.id}/image`,f)){openCourse(cur.id);toast("تغيّرت صورة الدورة.")}else i._up?.reset();return}
  if(i.dataset.field){const[a,k]=i.dataset.field.split("|");let v;if(LIVE){const f=new FormData();f.append("file",i.files[0]);const j=await api("POST","/content/image",f);if(!j){i._up?.reset();return}v=j.path}else v=URL.createObjectURL(i.files[0]);SEC[+a].f.find(x=>x[0]===k)[3]=v;markDirty();drawContent();toast("انرفعت الصورة، وبتظهر بالموقع بعد النشر.");return}
  const im=$("#"+i.dataset.img);if(im)im.src=URL.createObjectURL(i.files[0]);toast("تغيّرت الصورة (بالمعاينة فقط).")});
/* حذف صورة بترفع فورًا: صورة الدورة بترجع للافتراضية، وصورة محتوى الموقع بترجع للصورة الأصلية */
document.addEventListener("up-remove",async e=>{const i=e.target;
  if(i.dataset.img==="ceImg"){if(!LIVE){i._up?.set(imgSrc("04"),t("صورة افتراضية"));return}if(await api("DELETE",`/courses/${cur.id}/image`)){openCourse(cur.id);toast("انحذفت الصورة ورجعت الصورة الافتراضية.")}return}
  if(i.dataset.field){const[a,k]=i.dataset.field.split("|");SEC[+a].f.find(x=>x[0]===k)[3]="";
    if(LIVE){clearTimeout(saveT);if(!(await api("PUT","/content",{sections:SEC},true)))return}markDirty();drawContent();toast("انحذفت الصورة ورجعت الصورة الأصلية (بعد النشر).")}});

/* ---------- categories & trainers ---------- */
const COLORS=["#d64545","#038d99","#6a4ce2","#1d8a52","#c77a0a","#0a628e","#e0782e","#013348"],ICONS=[["heart",t("قلب")],["steth",t("سماعة")],["flask",t("مختبر")],["shield",t("درع")],["star",t("نجمة")],["users",t("أشخاص")],["book",t("كتاب")],["grid",t("مربعات")]];
function drawCats(){$("#cats").innerHTML=CATS.map((c,i)=>{const n=COURSES.filter(x=>x.cat===c.id).length;return `<div class="card cat" style="--d:${i*60}ms"><div class="top"><span class="ico" style="background:${esc(c.c)}">${I(c.ic)}</span><div><h4>${esc(c.t)}</h4><small>${esc(c.d)}</small></div></div><div class="ft"><span class="pill"><span class="en">${n}</span> ${t("دورات")}</span><div class="rowacts"><button class="ia" data-ed-cat="${i}" aria-label="${t("تعديل")}">${I("edit")}</button><button class="ia del" data-del-cat="${i}" aria-label="${t("حذف")}">${I("trash")}</button></div></div></div>`}).join("")||t("<div class=\"empty\">ما في تصنيفات لسا.</div>")}
function catModal(i){const c=i!=null?CATS[i]:{t:"",d:"",c:COLORS[0],ic:"heart"};
  openModal(i!=null?t("تعديل التصنيف"):t("تصنيف جديد"),fld(t("اسم التصنيف"),"t","text",c.t,{full:1,req:1})+fld(t("وصف قصير"),"d","text",c.d,{full:1})+fld(t("الأيقونة"),"ic","select",c.ic,{opts:ICONS})+`<div class="f"><span style="font-size:13.5px;font-weight:600;color:var(--head)">${t("اللون")}</span><div class="swatches">${COLORS.map(x=>`<label><input type="radio" name="c" value="${x}"${x===c.c?" checked":""} aria-label="${x}"><span style="background:${x}"></span></label>`).join("")}</div></div>`,
  async d=>{const n={...c,t:d.t,d:d.d,ic:d.ic,c:d.c||c.c};
    if(LIVE){if(!(await api(i!=null?"PUT":"POST",i!=null?`/categories/${c.db}`:"/categories",{t:n.t,d:n.d,ic:n.ic,c:n.c})))return false;drawCats();toast("انحفظ التصنيف.");return}
    if(i!=null)CATS[i]=n;else CATS.push({...n,id:"cat"+Date.now()%10000});drawCats();toast("انحفظ التصنيف.")})}
/* حساب دخول المدرّب: none بدون بريد، pending الدعوة انبعتت وما عيّن كلمة السر، active */
const TRST={active:[t("حسابه مفعّل"),"ok"],pending:[t("بانتظار تعيين كلمة السر"),"wr"],none:[t("بدون حساب دخول"),"nv"]};
function drawTrainers(){$("#trs").innerHTML=TRAINERS.map((tx,i)=>{const cs=COURSES.filter(c=>c.tr===tx.id),st=TRST[tx.st]||TRST.none;return `<div class="card cat" style="--d:${i*60}ms"><div class="top">${tx.img?`<img class="av" src="${esc(tx.img)}" alt="" style="width:52px;height:52px;object-fit:cover">`:`<span class="av" style="width:52px;height:52px">${esc(tx.ini||ini(tx.n))}</span>`}<div><h4>${esc(tx.n)}</h4><small>${esc(tx.r)}</small>${tx.e?`<small class="en trm">${esc(tx.e)}</small>`:""}</div></div><small>${cs.map(c=>esc(c.t)).join((t("،")+" "))||t("ما عنده دورات لسا")}</small><div class="tracc"><span class="pill ${st[1]}">${st[0]}</span>${tx.st==="pending"&&tx.inv?`<small class="muted">${t("الدعوة انبعتت")} ${esc(tx.inv)}</small>`:""}${tx.st==="pending"?`<button class="lnk" data-inv-tr="${i}">${I("send","sm")}${t("إعادة إرسال الدعوة")}</button>`:""}</div><div class="ft"><span class="pill"><span class="en">${cs.length}</span> ${t("دورات ·")} <span class="en">${cs.reduce((a,c)=>a+c.stu,0)}</span> ${t("طالب")}</span><div class="rowacts"><button class="ia" data-ed-tr="${i}" aria-label="${t("تعديل")}">${I("edit")}</button><button class="ia del" data-del-tr="${i}" aria-label="${t("حذف")}">${I("trash")}</button></div></div></div>`}).join("")||t("<div class=\"empty\">ما في مدرّبين لسا. أضف أول مدرّب.</div>")}
/* نتيجة إرسال إيميل الدعوة */
const mailNote=(j,saved)=>{if(j.mail==="sent")success(saved?t("انحفظ المدرّب وانبعتله إيميل يعيّن منه كلمة السر."):t("انبعت رابط تعيين كلمة السر لبريد المدرّب."));
  else if(j.mail==="failed")warn(saved?t("انحفظ المدرّب، بس إيميل الدعوة ما انبعت."):t("إيميل الدعوة ما انبعت."),t("راجع إعدادات البريد بالسيرفر وجرّب «إعادة إرسال الدعوة»."));
  else notify(t("انحفظ المدرّب."),"success")};
function trModal(i){const tx=i!=null?TRAINERS[i]:{n:"",r:"",b:"",e:""},ed=i!=null;
  const hint=!ed?t("بيوصله إيميل فيه رابط يعيّن منه كلمة السر ويدخل من صفحة المدرّبين."):tx.st==="active"?t("لو غيّرت البريد، كلمة السر الحالية بتنلغى وبيوصل رابط جديد للبريد الجديد."):t("لو أضفت أو غيّرت البريد، بيوصله رابط يعيّن منه كلمة السر.");
  openModal(ed?t("تعديل المدرّب"):t("مدرّب جديد"),fld(t("الاسم"),"n","text",tx.n,{full:1,req:1})+fld(t("البريد الإلكتروني"),"e","email",tx.e||"",{full:1,req:!ed,ltr:1})+`<p class="full muted lhint">${hint}</p>`+fld(t("التخصص"),"r","text",tx.r,{full:1})+fld(t("نبذة"),"b","textarea",tx.b||"",{full:1})+fld(t("الصورة"),"img","file","",{full:1,accept:"image/*",cur:tx.img||"",cn:tx.img?t("الصورة الحالية"):"",nodel:1,max:5,hint:t("JPG أو PNG أو WebP، حتى 5 ميغا")}),async(d,form)=>{
  if(LIVE){const j=await api("POST",ed?`/trainers/${tx.db}`:"/trainers",fd(form));if(!j)return false;drawTrainers();mailNote(j,true);return}
  if(ed)Object.assign(TRAINERS[i],{n:d.n,r:d.r,e:d.e,st:d.e?(d.e!==tx.e?"pending":tx.st):"none",ini:ini(d.n)});else TRAINERS.push({id:"t"+Date.now()%10000,n:d.n,r:d.r,e:d.e,st:"pending",ini:ini(d.n)});drawTrainers();toast("انحفظ المدرّب (بالمعاينة فقط).")},ed?t("حفظ"):t("إضافة وإرسال الدعوة"))}
async function inviteTrainer(i){const tx=TRAINERS[i];if(!LIVE){toast("انبعتت الدعوة (بالمعاينة فقط).");return}
  loading(t("جاري إرسال الإيميل…"));const j=await api("POST",`/trainers/${tx.db}/invite`);if(!j)return;closeAlert();drawTrainers();mailNote(j,false)}
document.addEventListener("click",e=>{const tx=e.target.closest("button");if(!tx)return;const D=tx.dataset;
  if(D.edCat)catModal(+D.edCat);else if(D.delCat){const c=CATS[+D.delCat];confirmDel(c.t,async()=>{if(LIVE){const j=await api("DELETE",`/categories/${c.db}`);if(j)drawCats();return j}CATS.splice(+D.delCat,1);drawCats()})}
  else if(D.edTr)trModal(+D.edTr);else if(D.invTr)inviteTrainer(+D.invTr);else if(D.delTr){const tr=TRAINERS[+D.delTr];confirmDel(tr.n,async()=>{if(LIVE){const j=await api("DELETE",`/trainers/${tr.db}`);if(j)drawTrainers();return j}TRAINERS.splice(+D.delTr,1);drawTrainers()})}
  else if(D.act==="new-cat")catModal();else if(D.act==="new-trainer")trModal();else if(D.act==="new-course")newCourse();
  else if(D.act==="new-student")studentModal();else if(D.act==="new-pay")payModal();else if(D.act==="new-cert")certModal();
  else if(D.act==="new-admin")openModal(t("إضافة مشرف"),fld(t("الاسم"),"n","text","",{full:1,req:1})+fld(t("البريد الإلكتروني"),"e","email","",{full:1,req:1,ltr:1})+fld(t("الصلاحية"),"r","select","",{opts:[t("مدير عام"),t("القبول والتسجيل"),t("المالية"),t("محرر المحتوى")]})+(LIVE?fld(t("كلمة السر (8 خانات على الأقل)"),"password","password","",{req:1}):""),async d=>{
    if(LIVE){if(!(await api("POST","/admins",d)))return false;drawAdmins();toast("انعمل حساب المشرف. بيدخل من صفحة دخول الإدارة.");return}
    ADMINS.push({n:d.n,e:d.e,r:d.r,ini:ini(d.n)});drawAdmins();toast("انضاف المشرف (بالمعاينة فقط).")},t("إضافة"));
});

/* ---------- students ---------- */
let sF="all";
if($("#sSt"))$("#sSt").innerHTML=`<button class="chip" aria-pressed="true" data-f="all">${t("الكل")}</button>`+Object.entries(SST).filter(([k])=>k!=="pending").map(([k,v])=>`<button class="chip" aria-pressed="false" data-f="${k}">${v[0]}</button>`).join("");
const fillCourseSel=()=>{const v=$("#sC").value;$("#sC").innerHTML=`<option value="all">${t("كل الدورات")}</option>`+COURSES.map(c=>`<option value="${c.id}">${esc(c.t)}</option>`).join("");$("#sC").value=v||"all";if(!$("#sC").value)$("#sC").value="all"};
function drawStudents(){
  $("#sK").innerHTML=[["users",N(STATS.students),t("طالب مسجّل")],["check-c",N(STATS.active),t("نشط حاليًا")],["pay",STUDENTS.filter(s=>s.pay==="late").length,t("دفعات متأخرة")],["award",N(STATS.graduated),t("متخرّج")]].map(stat).join("");
  const q=$("#sQ").value.trim(),cc=$("#sC").value;
  const L=STUDENTS.filter(s=>(sF==="all"||s.st===sF)&&(cc==="all"||s.c===cc)&&(!q||s.n.includes(q)||s.id.includes(q.toUpperCase())||(s.ph||"").includes(q)));
  $("#sT").innerHTML=L.length?L.map(s=>`<tr class="click" data-stu="${s.id}"><td><div class="tc"><span class="av">${ini(s.n)}</span><div><b>${esc(s.n)}</b><small class="en">${s.id}</small></div></div></td><td>${esc(course(s.c).t)}</td><td><div class="mini"><div class="bar"><i data-w="${s.p}"></i></div><b class="en">${s.p}%</b></div></td><td>${pill(PST[s.pay])}</td><td>${pill(SST[s.st])}</td><td><div class="rowacts"><button class="ia" data-stu="${s.id}" aria-label="${t("التفاصيل")}">${I("eye")}</button></div></td></tr>`).join(""):`<tr><td colspan="6" class="empty">${STUDENTS.length?t("ما في طلاب بهالفلتر."):t("ما في طلاب لسا. لما توافق على طلب تسجيل أو تضيف طالب بيظهر هون.")}</td></tr>`;anim();
}
$("#sSt")?.addEventListener("click",e=>{const b=e.target.closest(".chip");if(!b)return;$$("#sSt .chip").forEach(x=>x.setAttribute("aria-pressed",x===b));sF=b.dataset.f;drawStudents()});
$("#sC")?.addEventListener("change",drawStudents);$("#sQ")?.addEventListener("input",drawStudents);
function stuDrawer(id){const s=STUDENTS.find(x=>x.id===id);if(!s)return closeDw();if(TR)return tStuDrawer(s);
  openDw(`<div class="prof"><span class="av">${ini(s.n)}</span><div><b>${esc(s.n)}</b><div style="display:flex;gap:6px;margin-top:4px">${pill(SST[s.st])}${pill(PST[s.pay])}</div></div></div>
  <dl class="dl"><dt>${t("رقم الطالب")}</dt><dd class="en">${s.id}</dd><dt>${t("الجوال")}</dt><dd class="en">${esc(s.ph)}</dd>${s.em?`<dt>${t("البريد")}</dt><dd class="en">${esc(s.em)}</dd>`:""}<dt>${t("الدورة")}</dt><dd>${esc(course(s.c).t)}</dd><dt>${t("تاريخ التسجيل")}</dt><dd>${s.j}</dd><dt>${t("المدرّب")}</dt><dd>${esc(trn(course(s.c).tr).n)}</dd></dl>
  <div><div class="pg" style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:6px"><span class="muted">${t("نسبة الإنجاز")}</span><b class="en" style="color:var(--head)">${s.p}%</b></div><div class="bar"><i style="width:${s.p}%"></i></div></div>
  <div class="card" style="padding:14px;box-shadow:none"><div class="ch" style="margin-bottom:6px"><h3 style="font-size:15px">${I("pay")}${t("الدفعات")}</h3></div>${PAYMENTS.filter(p=>p.s===s.n&&p.c===s.c).map(p=>`<div class="li"><div class="bd"><p class="en">${p.id}</p><small>${p.d}</small></div><b>${SH(p.a)}</b>${pill(INV[p.st])}</div>`).join("")||t("<p class=\"muted\" style=\"font-size:13.5px\">ما في فواتير مسجّلة.</p>")}</div>
  <div class="acts"><button class="btn b-p b-s" data-pay-for="${s.id}">${I("plus")}${t("تسجيل دفعة")}</button>${s.ph?`<a class="btn b-o b-s" href="https://wa.me/${esc(String(s.ph).replace(/\D/g,"").replace(/^0/,"970"))}" target="_blank" rel="noopener">${I("wa")}${t("واتساب")}</a>`:""}${s.st!=="graduated"?`<button class="btn b-o b-s" data-stu-st="${s.id}|graduated">${I("award")}${t("تخرّج")}</button>`:""}${s.st==="suspended"?`<button class="btn b-o b-s" data-stu-st="${s.id}|active">${I("check-c")}${t("إعادة التفعيل")}</button>`:`<button class="btn b-d b-s" data-stu-st="${s.id}|suspended">${I("lock")}${t("إيقاف")}</button>`}</div>`)}
document.addEventListener("click",async e=>{
  const s=e.target.closest("[data-stu-st]");if(s){const[id,st]=s.dataset.stuSt.split("|"),x=STUDENTS.find(y=>y.id===id);
    if(LIVE){if(!(await api("PUT",`/students/${x.eid}`,{status:st})))return}else x.st=st;
    stuDrawer(id);drawStudents();drawCStu();toast({active:t("انفعّل حساب الطالب."),suspended:t("انوقف الطالب."),graduated:t("انسجّل تخرّجه، وشهادته جاهزة للإصدار.")}[st]);return}
  const r=e.target.closest("[data-stu]");if(r){stuDrawer(r.dataset.stu);return}
  const p=e.target.closest("[data-pay-for]");if(p){const x=STUDENTS.find(y=>y.id===p.dataset.payFor);closeDw();payModal(x)}
});
function studentModal(){if(!COURSES.length){toast("أضف دورة أول.");return}openModal(t("إضافة طالب"),fld(t("الاسم الكامل"),"n","text","",{full:1,req:1})+fld(t("رقم الجوال"),"ph","tel","",{req:1,ltr:1})+fld(t("البريد الإلكتروني"),"e","email","",{ltr:1})+fld(t("الدورة"),"c","select","",{opts:COURSES.filter(c=>c.st!=="draft").map(c=>[c.id,c.t]),full:1})+fld(t("حالة الدفع"),"pay","select","due",{opts:Object.entries(PST).map(([k,v])=>[k,v[0]])}),
  async d=>{if(LIVE){if(!(await api("POST","/students",d)))return false;drawStudents();toast("انضاف الطالب.");return}
    STUDENTS.unshift({id:"HT-"+(24060+STUDENTS.length),n:d.n,ph:d.ph,c:d.c,p:0,pay:d.pay,st:"active",j:t("20 ديسمبر 2026")});drawStudents();toast("انضاف الطالب.")},t("إضافة"))}

/* ---------- requests ---------- */
function drawReqs(){drawCounts();
  $("#reqs").innerHTML=REQUESTS.map((r,i)=>`<div class="li ani" style="--d:${i*50}ms"><span class="av">${ini(r.n)}</span><div class="bd"><p>${esc(r.n)} <small style="font-weight:400">· ${r.when}</small></p><small>${esc(course(r.c).t)} · <span class="en">${esc(r.ph)}</span>${r.note?" · "+esc(r.note):""}</small>${LIVE?(r.rc?`<a class="lnk rcpt" href="${esc(r.rc)}" target="_blank" rel="noopener">${I("doc","sm")}${t("إشعار الدفع")}${r.rcn?` <small class="en">${esc(r.rcn)}</small>`:""}</a>`:t("<span class=\"pill wr\">بدون إشعار دفع</span>")):""}</div><div class="rowacts" style="gap:8px"><button class="btn b-o b-s" data-req="${i}|0">${I("x")}${t("رفض")}</button><button class="btn b-p b-s" data-req="${i}|1">${I("check")}${t("قبول")}</button></div></div>`).join("")||`<div class="empty">${t("ما في طلبات جديدة. كله تمام.")}</div>`}
document.addEventListener("click",async e=>{const b=e.target.closest("[data-req]");if(!b)return;const[i,ok]=b.dataset.req.split("|").map(Number),r=REQUESTS[i];
  if(LIVE){b.disabled=true;if(!(await api("POST",`/requests/${r.eid}/${ok?"approve":"reject"}`))){b.disabled=false;return}drawReqs();toast(ok?(r.rc?`${t("انقبل")} ${r.n} ${t("وانفتحت له الدورة، وانسجلت الرسوم مدفوعة بالتحويل.")}`:`${t("انقبل")} ${r.n} ${t("وانضاف للطلاب، وانسجلت عليه دفعة مستحقة.")}`):`${t("انرفض طلب")} ${r.n}.`);return}
  if(ok)STUDENTS.unshift({id:"HT-"+(24060+STUDENTS.length),n:r.n,ph:r.ph,c:r.c,p:0,pay:"due",st:"active",j:t("20 ديسمبر 2026")});
  REQUESTS.splice(i,1);drawReqs();toast(ok?`${t("انقبل")} ${r.n} ${t("وانضاف للطلاب.")}`:`${t("انرفض طلب")} ${r.n}.`)});

/* ---------- certificates ---------- */
let certN=413;
function drawCerts(){$("#certT").innerHTML=CERTS.map((c,i)=>`<tr><td><b class="en">${esc(c.no)}</b></td><td>${esc(c.s)}</td><td>${esc(course(c.c).t)}</td><td>${c.d}</td><td>${c.v?t("<span class=\"pill ok\">موثّقة</span>"):t("<span class=\"pill wr\">غير صادرة</span>")}</td><td><div class="rowacts">${c.v?`<button class="ia" data-toast="${t("ملف الشهادة PDF هو الخطوة الجاية.")}" aria-label="${t("تحميل")}">${I("download")}</button>`:`<button class="btn b-p b-s" data-issue="${i}">${I("award")}${t("إصدار")}</button>`}</div></td></tr>`).join("")||`<tr><td colspan="6" class="empty">${t("ما في شهادات لسا. لما تسجّل تخرّج طالب بتصير شهادته جاهزة هون.")}</td></tr>`}
document.addEventListener("click",async e=>{const b=e.target.closest("[data-issue]");if(!b)return;const c=CERTS[+b.dataset.issue];
  if(LIVE){if(!(await api("POST",`/certificates/${c.db}/issue`)))return;drawCerts();toast(`${t("انصدرت شهادة")} ${c.s}.`);return}
  c.no="HT-C-2026-0"+(certN++);c.d=t("20 ديسمبر 2026");c.v=1;drawCerts();toast(`${t("انصدرت شهادة")} ${c.s}.`)});
function certModal(){if(!STUDENTS.length){toast("ما في طلاب لسا.");return}openModal(t("إصدار شهادة"),fld(t("الطالب"),"s","select","",{opts:STUDENTS.map(s=>[s.eid??s.n,s.n+" · "+course(s.c).t]),full:1})+fld(t("الدورة"),"c","select","",{opts:COURSES.map(c=>[c.id,c.t]),full:1}),async d=>{
  if(LIVE){if(!(await api("POST","/certificates",{eid:+d.s,c:d.c})))return false;drawCerts();toast("انصدرت الشهادة.");return}
  CERTS.unshift({no:"HT-C-2026-0"+(certN++),s:d.s,c:d.c,d:t("20 ديسمبر 2026"),v:1});drawCerts();toast("انصدرت الشهادة.")},t("إصدار"))}

/* ---------- payments ---------- */
let pF="all";
function drawPays(){
  $("#pK").innerHTML=[["pay",SH(STATS.revMonth),t("المحصّل هالشهر"),growth(STATS.revGrowth)],["clock",SH(STATS.due),t("مستحق")],["info",SH(STATS.late),t("متأخر")],["doc",STATS.invMonth,t("فاتورة هالشهر")]].map(stat).join("");
  const q=$("#pQ").value.trim();
  const L=PAYMENTS.filter(p=>(pF==="all"||p.st===pF)&&(!q||p.s.includes(q)||String(p.id).includes(q.toUpperCase())));
  $("#pT").innerHTML=L.length?L.map(p=>`<tr><td><b class="en">${esc(p.id)}</b></td><td>${esc(p.s)}</td><td>${esc(course(p.c).t)}</td><td><b>${SH(p.a)}</b></td><td>${esc(p.m)}</td><td>${p.d}</td><td>${pill(INV[p.st])}</td><td><div class="rowacts">${p.st==="paid"?`<button class="ia" data-toast="${t("ملف الفاتورة PDF هو الخطوة الجاية.")}" aria-label="${t("الفاتورة")}">${I("download")}</button>`:`<button class="lnk" data-paid="${esc(p.id)}">${I("check")}${t("تأكيد الدفع")}</button>`}</div></td></tr>`).join(""):`<tr><td colspan="8" class="empty">${PAYMENTS.length?t("ما في فواتير بهالفلتر."):t("ما في مدفوعات لسا.")}</td></tr>`;
}
$("#pSt")?.addEventListener("click",e=>{const b=e.target.closest(".chip");if(!b)return;$$("#pSt .chip").forEach(x=>x.setAttribute("aria-pressed",x===b));pF=b.dataset.f;drawPays()});
$("#pQ")?.addEventListener("input",drawPays);
const METH=[t("نقدًا"),t("تحويل بنكي"),t("بطاقة"),t("محفظة إلكترونية")];
document.addEventListener("click",e=>{const b=e.target.closest("[data-paid]");if(!b)return;const p=PAYMENTS.find(x=>String(x.id)===b.dataset.paid);openModal(t("تأكيد الدفع"),`<p class="full muted">${esc(p.s)} · ${esc(course(p.c).t)} · <b style="color:var(--head)">${SH(p.a)}</b></p>`+fld(t("طريقة الدفع"),"m","select",t("نقدًا"),{opts:METH}),async d=>{
  if(LIVE){if(!(await api("POST",`/payments/${p.db}/paid`,{m:d.m})))return false;drawPays();toast(`${t("انسجلت")} ${p.id} ${t("كمدفوعة.")}`);return}
  p.st="paid";p.m=d.m;drawPays();toast(`${t("انسجلت دفعة")} ${p.id} ${t("كمدفوعة.")}`)},t("تأكيد"))});
function payModal(s){if(!STUDENTS.length){toast("ما في طلاب لسا.");return}openModal(t("تسجيل دفعة"),fld(t("الطالب"),"s","select",s?(s.eid??s.n):"",{opts:STUDENTS.map(x=>[x.eid??x.n,x.n+" · "+course(x.c).t]),full:1})+fld(t("المبلغ (₪)"),"a","number",s?course(s.c).price:"",{req:1})+fld(t("طريقة الدفع"),"m","select",t("نقدًا"),{opts:METH})+fld(t("ملاحظة"),"n","text","",{full:1}),
  async d=>{if(LIVE){if(!(await api("POST","/payments",{eid:+d.s,a:+d.a,m:d.m,n:d.n})))return false;drawPays();toast("انسجلت الدفعة.");return}
    const x=STUDENTS.find(y=>y.n===d.s)||{};PAYMENTS.unshift({id:"INV-"+(1095+PAYMENTS.length-10),s:d.s,c:x.c,a:+d.a,m:d.m,d:t("20 ديسمبر 2026"),st:"paid"});drawPays();toast("انسجلت الدفعة.")},t("تسجيل"))}

/* ---------- reports ---------- */
function drawReports(){
  const tot=REV.reduce((a,b)=>a+b,0),rate=STATS.collected+STATS.due+STATS.late?Math.round(STATS.collected/(STATS.collected+STATS.due+STATS.late)*100):0;
  $("#rK").innerHTML=[["pay",SH(tot),t("إيرادات آخر 12 شهر")],["chart",SH(Math.round(tot/12)),t("متوسط شهري")],["clock",SH(STATS.due+STATS.late),t("مبالغ غير محصّلة")],["check-c",rate+"%",t("نسبة التحصيل")]].map(stat).join("");
  areaChart($("#rChart"),MONTHS,REV,"₪");
  barChart($("#wChart"),REV_W.map(d=>d[0].replace(t("ال"),"")),REV_W.map(d=>d[1]),"₪");
  hbars($("#byC"),[...COURSES].filter(c=>c.rev).sort((a,b)=>b.rev-a.rev).slice(0,6).map(c=>[c.t,c.rev]));
  hbars($("#byCat"),CATS.map(c=>[c.t,COURSES.filter(x=>x.cat===c.id).reduce((a,x)=>a+x.rev,0)]).filter(r=>r[1]).sort((a,b)=>b[1]-a[1]));
  hbars($("#byM"),METHODS,v=>`<span class="en">${v}%</span>`);
}

/* ---------- messages ---------- */
function drawMsgs(){drawCounts();
  $("#msgs").innerHTML=MSGS.map((m,i)=>`<div class="msg ${m.nw?"new":""}" data-msg="${i}" role="button" tabindex="0"><span class="av">${ini(m.n)}</span><div class="bd"><p>${esc(m.n)} <small>${m.w}</small></p><em>${esc(m.s)}</em><span>${esc(m.f)} · ${esc(m.b)}</span></div>${m.r?t("<span class=\"pill ok\">انرد عليها</span>"):""}</div>`).join("")||t("<div class=\"empty\">ما في رسائل لسا.</div>")}
document.addEventListener("click",async e=>{const b=e.target.closest("[data-msg]");if(!b)return;const m=MSGS[+b.dataset.msg];
  if(m.nw){m.nw=0;drawMsgs();if(LIVE)api("POST",`/messages/${m.db}/read`).then(j=>j&&curView==="messages"&&drawMsgs())}
  openModal(m.s,`<div class="full"><p class="muted" style="font-size:13px">${esc(m.n)} · ${esc(m.f)} · ${m.w}${m.ct?` · <span class="en">${esc(m.ct)}</span>`:""}</p><p style="margin-top:8px;background:var(--soft);border:1px solid var(--line);border-radius:14px;padding:12px;white-space:pre-line">${esc(m.b)}</p></div>`+fld(m.r?t("ردّك المحفوظ (تقدر تعدّله)"):t("ردّك"),"r","textarea",m.r||"",{full:1,req:1})+(LIVE?t("<p class=\"full muted\" style=\"font-size:12.5px\">الرد بينحفظ هون كسجل. إرساله بالإيميل أو واتساب بيكون منك لحد ما نفعّل الإرسال.</p>"):""),async d=>{
    if(LIVE){if(!(await api("POST",`/messages/${m.db}/reply`,{r:d.r})))return false;drawMsgs();toast("انحفظ الرد.");return}
    toast("هذا نموذج للعرض، الرد ما انبعت.")},t("حفظ الرد"))});

/* ---------- settings ---------- */
const drawAdmins=()=>{$("#admins").innerHTML=ADMINS.map(a=>`<div class="li"><span class="av" style="width:40px;height:40px;font-size:14px">${esc(a.ini)}</span><div class="bd"><p>${esc(a.n)}</p><small class="en">${esc(a.e)}</small></div><span class="pill">${esc(a.r)}</span></div>`).join("")};
const fillSettings=()=>{const f=$("#setForm");if(!f)return;for(const[k,v]of Object.entries(ACADEMY)){if(f.elements[k])f.elements[k].value=v??""}};
document.addEventListener("submit",async e=>{if(!e.target.matches("[data-save]"))return;e.preventDefault();
  if(LIVE){const d=Object.fromEntries(new FormData(e.target));if(await api("PUT","/settings",d)){fillSettings();toast("انحفظت الإعدادات، وبتظهر بالموقع.")}return}
  toast("انحفظت الإعدادات (بالمعاينة فقط).")});

/* ---------- محتوى الموقع (محرر الأقسام) ---------- */
let SEC=clone(SECTIONS),PUB=clone(SECTIONS),selS=0,edMode="one",dirty=false,saveT=null;
const saveDraft=()=>{if(!LIVE)return;clearTimeout(saveT);saveT=setTimeout(()=>api("PUT","/content",{sections:SEC}),700)};
function markDirty(fromServer=false){if(fromServer!==true)saveDraft();if(!dirty){dirty=true;$("#pubSt").className="pill wr";$("#pubSt").textContent=t("في تغييرات ما انتشرت");$("#revert").hidden=false;$("#publish").disabled=false}}
function cleanState(){dirty=false;$("#pubSt").className="pill ok";$("#pubSt").textContent=t("كل التغييرات منشورة");$("#revert").hidden=true;$("#publish").disabled=true}
const cntNote=s=>s.l?`<span class="en">${s.l.filter(x=>x.on).length}</span> ${esc(s.lt)}`:"";
function drawSecList(){$("#secList").innerHTML=SEC.map((s,i)=>`<div class="si ${s.on?"":"off"}" data-i="${i}" aria-current="${edMode==="one"&&i===selS}">${s.fx?'<span class="grip" aria-hidden="true" style="opacity:.25;cursor:default">'+GRIP+'</span>':`<button class="grip" aria-label="${t("اسحب لترتيب")} ${esc(s.t)}">${GRIP}</button>`}<span class="nm">${esc(s.t)} <span class="en" style="font-weight:500;font-size:12px;color:var(--muted)">(${esc(s.en)})</span><small>${cntNote(s)}</small></span>${s.fx?t("<span class=\"pill gy\">دائمًا ظاهر</span>"):`<input class="sw" type="checkbox" data-sec-on="${i}" aria-label="${t("إظهار")} ${esc(s.t)}"${s.on?" checked":""}>`}</div>`).join("");
  sortable($("#secList"),".si",idx=>{const c=SEC[selS];reorder(SEC,idx);selS=SEC.indexOf(c);markDirty();drawContent()})}
function fieldHtml(s,si,[k,l,tx,v]){const id=`f-${s.id}-${k}`,full=tx==="textarea"?" full":"";
  if(tx==="image")return `<label class="f full">${l}<input type="file" accept="image/*" data-up data-up-instant data-up-kind="image" data-up-max="5" data-up-hint="${t("JPG أو PNG أو WebP، حتى 5 ميغا")}" data-up-current="${esc(imgSrc(v,false))}" data-up-name="${String(v).startsWith("uploads/")?t("صورة مرفوعة"):t("الصورة الأصلية")}" data-img="${id}" data-field="${si}|${k}"></label>`;
  if(tx==="select")return `<label class="f">${l}<select data-k="${si}|${k}">${COURSES.map(c=>`<option value="${c.id}"${c.id===v?" selected":""}>${esc(c.t)}</option>`).join("")}</select></label>`;
  if(tx==="textarea")return `<label class="f full">${l}<textarea data-k="${si}|${k}">${esc(v)}</textarea></label>`;
  return `<label class="f">${l}<input data-k="${si}|${k}" value="${esc(v)}"${tx==="link"?' dir="ltr" class="en"':""}${tx==="number"?' type="number" inputmode="numeric"':""}></label>`}
function secEditor(s,si){return `<div class="card" data-sec="${si}"><div class="edh"><div><h3>${esc(s.t)} <span class="en" style="font-size:16px">(${esc(s.en)})</span></h3><p>${esc(s.d)}</p></div>${s.fx?"":`<input class="sw" type="checkbox" data-sec-on="${si}" aria-label="${t("إظهار القسم")}"${s.on?" checked":""}>`}</div>
  <div class="fm">${s.f.map(f=>fieldHtml(s,si,f)).join("")}</div>
  ${s.l?`<div class="ed-sub"><b>${esc(s.lt)}</b><small>${t("اسحب لتغيير الترتيب")}</small></div><div class="ilist" data-sl="${si}">${s.l.map((it,ii)=>`<div class="ili ${it.on?"":"off"}" data-i="${ii}"><button class="grip" aria-label="${t("اسحب لترتيب العنصر")}">${GRIP}</button>${it.img?`<img src="${imgSrc(it.img)}" alt="" style="width:56px;height:38px;object-fit:cover;border-radius:8px">`:""}<span class="nm">${esc(it.t)}${it.s?`<small>${esc(it.s)}</small>`:""}</span>${it.tag?`<span class="tg2">${esc(it.tag)}</span>`:""}<input class="sw" type="checkbox" data-it-on="${si}|${ii}" aria-label="${t("إظهار")} ${esc(it.t)}"${it.on?" checked":""}><button class="ia" data-it-ed="${si}|${ii}" aria-label="${t("تعديل")}">${I("edit")}</button><button class="ia del" data-it-del="${si}|${ii}" aria-label="${t("حذف")}">${I("trash")}</button></div>`).join("")}</div><button class="addrow" data-it-add="${si}">${I("plus")}${esc(s.la)}</button>`:""}</div>`}
function drawEditor(){
  $("#editor").innerHTML=edMode==="one"?secEditor(SEC[selS],selS):`<div class="allsec">${SEC.map(secEditor).join("")}</div>`;
  $$("#editor .ilist").forEach(b=>sortable(b,".ili",idx=>{reorder(SEC[+b.dataset.sl].l,idx);markDirty();drawContent()}));
}
const drawContent=()=>{selS=Math.max(0,Math.min(selS,SEC.length-1));drawSecList();drawEditor()};
$("#secList")?.addEventListener("click",e=>{if(e.target.closest(".sw,.grip"))return;const it=e.target.closest(".si");if(!it)return;selS=+it.dataset.i;if(edMode!=="one"){edMode="one";$$("#edMode button").forEach(b=>b.setAttribute("aria-pressed",b.dataset.m==="one"))}drawContent();if(innerWidth<1180)$("#editor").scrollIntoView({behavior:"smooth",block:"start"})});
$("#edMode")?.addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;edMode=b.dataset.m;$$("#edMode button").forEach(x=>x.setAttribute("aria-pressed",x===b));drawContent()});
$("#v-content")?.addEventListener("change",e=>{const tx=e.target;
  if(tx.dataset.secOn){SEC[+tx.dataset.secOn].on=tx.checked?1:0;markDirty();drawContent();toast(tx.checked?t("القسم صار ظاهر (بعد النشر)."):t("القسم صار مخفي (بعد النشر)."))}
  else if(tx.dataset.itOn){const[a,b]=tx.dataset.itOn.split("|").map(Number);SEC[a].l[b].on=tx.checked?1:0;markDirty();drawContent()}
  else if(tx.dataset.k){const[a,k]=tx.dataset.k.split("|"),f=SEC[+a].f.find(f=>f[0]===k);if(f&&f[3]!==tx.value){f[3]=tx.value;markDirty()}}});
$("#v-content")?.addEventListener("input",e=>{const tx=e.target;if(tx.dataset.k){const[a,k]=tx.dataset.k.split("|");SEC[+a].f.find(f=>f[0]===k)[3]=tx.value;markDirty()}});
$("#v-content")?.addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;const D=b.dataset;
  const has=(s,k)=>s.l.some(x=>k in x)||(k==="s"&&["faq","journey","about"].includes(s.id))||(k==="tag"&&["nav","footer"].includes(s.id));
  const itemForm=(s,it={})=>fld(s.img?t("وصف الصورة"):t("العنوان"),"t","text",it.t||"",{full:1,req:1})+(s.img?fld(t("الصورة"),"file","file","",{full:1,accept:"image/*",cur:it.img?imgSrc(it.img,false):"",cn:it.img?t("الصورة الحالية"):"",nodel:1,max:5,hint:t("JPG أو PNG أو WebP، حتى 5 ميغا")}):"")+(has(s,"s")?fld(t("الوصف"),"s","textarea",it.s||"",{full:1}):"")+(has(s,"tag")?fld(t("الرابط"),"tag","text",it.tag||"",{full:1,ltr:1}):"");
  const upload=async form=>{const file=form.elements.file?.files?.[0];if(!file)return null;if(!LIVE)return URL.createObjectURL(file);const f=new FormData();f.append("file",file);const j=await api("POST","/content/image",f);return j?j.path:false};
  if(D.itAdd){const s=SEC[+D.itAdd];openModal(s.la,itemForm(s),async(d,form)=>{const img=s.img?await upload(form):null;if(img===false)return false;if(s.img&&!img){toast("اختار صورة.");return false}
    s.l.push({t:d.t,...(d.s!=null?{s:d.s}:{}),...(d.tag!=null?{tag:d.tag}:{}),...(img?{img}:{}),...(s.id==="about"?{ic:"check-c"}:{}),on:1});markDirty();drawContent()},t("إضافة"))}
  else if(D.itEd){const[a,i]=D.itEd.split("|").map(Number),s=SEC[a],it=s.l[i];openModal(t("تعديل"),itemForm(s,it),async(d,form)=>{const img=s.img?await upload(form):null;if(img===false)return false;it.t=d.t;if(d.s!=null)it.s=d.s;if(d.tag!=null)it.tag=d.tag;if(img)it.img=img;markDirty();drawContent()})}
  else if(D.itDel){const[a,i]=D.itDel.split("|").map(Number);confirmDel(SEC[a].l[i].t,()=>{SEC[a].l.splice(i,1);markDirty();drawContent()})}
});
$("#publish")?.addEventListener("click",async()=>{
  if(LIVE){clearTimeout(saveT);if(!(await api("PUT","/content",{sections:SEC})))return;const j=await api("POST","/content/publish",null,true);if(!j)return;drawContent();toast("انتشرت التغييرات على الموقع.");return}
  PUB=clone(SEC);const d=new Date();$("#pubWhen").textContent=`${t("آخر نشر: اليوم")} ${d.toLocaleTimeString(DATE_LOCALE,{hour:"numeric",minute:"2-digit"})} ${t("بواسطة")} ${ME.n}`;cleanState();toast("انتشرت التغييرات على الموقع (بالمعاينة فقط).")});
$("#revert")?.addEventListener("click",async()=>{
  if(LIVE){clearTimeout(saveT);const j=await api("POST","/content/revert",null,true);if(!j)return;drawContent();toast("رجعنا لآخر نسخة منشورة.");return}
  SEC=clone(PUB);cleanState();drawContent();toast("رجعنا لآخر نسخة منشورة.")});
$("#previewSite")?.addEventListener("click",e=>{if(!LIVE){e.preventDefault();toast("فتح الموقع بتبويب جديد (نموذج للعرض).")}});

/* ---------- لوحة المدرّب (TR): نظرة عامة، دوراتي، طلابي، التصحيح ---------- */
/* كل تسليم بدون علامة، من كل دورات المدرّب: [الدورة، المهمة، التسليم] */
const toGrade=()=>COURSES.flatMap(c=>((CS[c.id]||{}).tasks||[]).flatMap(tk=>(tk.subs||[]).filter(x=>!x.ok).map(x=>[c,tk,x])));
const lessonsOf=c=>((CS[c.id]||{}).curr||[]).reduce((a,m)=>a+m.les.filter(l=>l[8]!=="t").length,0);
const tasksOf=c=>((CS[c.id]||{}).tasks||[]).length;
const tWait=c=>((CS[c.id]||{}).tasks||[]).reduce((a,tk)=>a+(tk.subs||[]).filter(x=>!x.ok).length,0);
const tStuRow=withCourse=>x=>`<tr class="click" data-stu="${x.id}"><td><div class="tc"><span class="av">${ini(x.n)}</span><div><b>${esc(x.n)}</b><small class="en">${x.id}</small></div></div></td>${withCourse?`<td>${esc(course(x.c).t)}</td>`:""}<td><div class="mini"><div class="bar"><i data-w="${x.p}"></i></div><b class="en">${x.p}%</b></div></td><td><b class="en">${x.sub}/${x.of}</b>${x.wait?` <span class="pill wr">${x.wait} ${t("بانتظار التصحيح")}</span>`:""}</td><td>${esc(x.last)}${x.idle&&x.st==="active"?` <span class="pill bd">${t("غايب")}</span>`:""}</td><td>${pill(SST[x.st])}</td>${withCourse?`<td><div class="rowacts"><button class="ia" data-stu="${x.id}" aria-label="${t("التفاصيل")}">${I("eye")}</button></div></td>`:""}</tr>`;
function drawTOverview(){
  $("#tHello").textContent=`${t("أهلاً")}، ${ME.n}`;
  $("#tK").innerHTML=[["layers",N(STATS.courses||0),t("دورة بتدرّبها")],["users",N(STATS.active||0),t("طالب نشط")],["edit",N(toGrade().length),t("تسليم بانتظار التصحيح")],["chart",`<span class="en">${STATS.avg||0}%</span>`,t("متوسط إنجاز الطلاب")]].map(stat).join("");
  $("#tOvC").innerHTML=COURSES.length?COURSES.map(c=>`<a class="li" href="#course-${c.id}"><img class="th" src="${cimg(c)}" alt=""><div class="bd"><p>${esc(c.t)}</p><small><span class="en">${lessonsOf(c)}</span> ${t("درس")} · <span class="en">${tasksOf(c)}</span> ${t("مهام")} · <span class="en">${c.stu}</span> ${t("طلاب")}</small></div>${tWait(c)?`<span class="pill wr">${tWait(c)} ${t("للتصحيح")}</span>`:pill(CST[c.st])}</a>`).join(""):`<p class="empty">${t("لسا ما في دورات مربوطة فيك. إدارة الأكاديمية بتربطك بدوراتك.")}</p>`;
  $("#todo").innerHTML=NOTES.length?NOTES.map(n=>`<a class="li" href="#${n[3]}"><span class="ico ${n[3]==="grading"?"w":""}">${I(n[0])}</span><div class="bd"><p>${n[1]}</p><small>${n[2]}</small></div></a>`).join(""):`<p class="muted" style="font-size:14px">${t("ما في شي بانتظارك هلأ.")}</p>`;
  const LV=ADM.live||[];
  $("#tLive").innerHTML=LV.length?LV.map(l=>`<a class="li" href="#course-${l.c}:curr"><span class="ico">${I("users")}</span><div class="bd"><p>${esc(l.t)}</p><small>${esc(fmtAt(l.at))}${l.loc?` · ${esc(l.loc)}`:""}</small><small>${esc(course(l.c).t)}</small></div></a>`).join(""):`<p class="muted" style="font-size:14px">${t("ما في جلسات بموعد قريب. بتضيف جلسة من «درس جديد» ← جلسة مع المدرّب.")}</p>`;
}
function drawTCourses(){
  $("#tCs").innerHTML=COURSES.length?COURSES.map((c,i)=>`<article class="card tc-c" style="--d:${i*60}ms"><a class="im" href="#course-${c.id}"><img src="${cimg(c)}" alt="">${pill(CST[c.st])}</a>
    <div class="bd"><h3><a href="#course-${c.id}">${esc(c.t)}</a></h3><small class="muted">${c.cat?esc(cat(c.cat).t)+" · ":""}${esc(t(c.mode||""))}</small>
    <div class="nums"><span><b class="en">${lessonsOf(c)}</b>${t("درس")}</span><span><b class="en">${tasksOf(c)}</b>${t("مهام")}</span><span><b class="en">${c.stu}</b>${t("طلاب")}</span></div>
    ${tWait(c)?`<a class="tc-w" href="#grading">${I("edit","sm")}${tWait(c)} ${t("تسليمات بانتظار التصحيح")}</a>`:""}
    <div class="acts"><a class="btn b-p b-s" href="#course-${c.id}:curr">${I("book")}${t("المحتوى والدروس")}</a><a class="btn b-o b-s" href="#course-${c.id}:tasks">${I("check-c")}${t("المهام")}</a><a class="btn b-o b-s" href="#course-${c.id}:stu">${I("users")}${t("الطلاب")}</a></div></div></article>`).join(""):`<div class="card empty">${t("لسا ما في دورات مربوطة فيك. إدارة الأكاديمية بتربطك بدوراتك من لوحة الإدارة.")}</div>`;
}
let tsF="all";
function drawTStudents(){
  if(!$("#tsSt").children.length)$("#tsSt").innerHTML=`<button class="chip" aria-pressed="true" data-f="all">${t("الكل")}</button><button class="chip" aria-pressed="false" data-f="idle">${t("غايبين")}</button><button class="chip" aria-pressed="false" data-f="wait">${t("عندهم تسليمات للتصحيح")}</button>`+["active","graduated","suspended"].map(k=>`<button class="chip" aria-pressed="false" data-f="${k}">${SST[k][0]}</button>`).join("");
  const sel=$("#tsC"),v=sel.value;sel.innerHTML=`<option value="all">${t("كل دوراتي")}</option>`+COURSES.map(c=>`<option value="${c.id}">${esc(c.t)}</option>`).join("");sel.value=v||"all";if(!sel.value)sel.value="all";
  $("#tsK").innerHTML=[["users",N(STUDENTS.length),t("طالب بدوراتك")],["check-c",N(STATS.active||0),t("نشط حاليًا")],["clock",N(STUDENTS.filter(x=>x.idle&&x.st==="active").length),t("غايب أكثر من 10 أيام")],["award",N(STATS.graduated||0),t("متخرّج")]].map(stat).join("");
  const q=$("#tsQ").value.trim(),cc=sel.value;
  const L=STUDENTS.filter(x=>(tsF==="all"||(tsF==="idle"?x.idle&&x.st==="active":tsF==="wait"?x.wait:x.st===tsF))&&(cc==="all"||x.c===cc)&&(!q||x.n.includes(q)||x.id.includes(q.toUpperCase())));
  $("#tsT").innerHTML=L.length?L.map(tStuRow(true)).join(""):`<tr><td colspan="7" class="empty">${STUDENTS.length?t("ما في طلاب بهالفلتر."):t("ما في طلاب بدوراتك لسا. لما إدارة الأكاديمية توافق على طلبات التسجيل بيظهروا هون.")}</td></tr>`;anim();
}
$("#tsSt")?.addEventListener("click",e=>{const b=e.target.closest(".chip");if(!b)return;$$("#tsSt .chip").forEach(x=>x.setAttribute("aria-pressed",x===b));tsF=b.dataset.f;drawTStudents()});
$("#tsC")?.addEventListener("change",drawTStudents);$("#tsQ")?.addEventListener("input",drawTStudents);
/* تفاصيل الطالب للمدرّب: التواصل، الإنجاز، وحالة كل مهمة (بدون دفعات) */
function tStuDrawer(s){
  const tasks=((CS[s.c]||{}).tasks||[]);
  const row=tk=>{const x=(tk.subs||[]).find(y=>y.eid===s.eid);
    const st=!x?`<span class="pill gy">${t("ما سلّم")}</span>`:x.ok?`<span class="pill ok">${t("العلامة")} <span class="en">${x.g}/${tk.grade}</span></span>`:`<button class="pill wr" data-grade-t="${s.c}|${tk.id}">${t("صحّح التسليم")}</button>`;
    return `<div class="li"><span class="ico">${I((TKIND[tk.how]||TKIND.file)[0])}</span><div class="bd"><p>${esc(tk.t)}</p><small>${x?esc(x.w):esc(tk.due)}</small></div>${st}</div>`};
  const ph=String(s.ph||"").replace(/\D/g,"").replace(/^0/,"970");
  openDw(`<div class="prof"><span class="av">${ini(s.n)}</span><div><b>${esc(s.n)}</b><div style="display:flex;gap:6px;margin-top:4px">${pill(SST[s.st])}${s.idle&&s.st==="active"?`<span class="pill bd">${t("غايب")}</span>`:""}</div></div></div>
  <dl class="dl"><dt>${t("رقم الطالب")}</dt><dd class="en">${s.id}</dd><dt>${t("الدورة")}</dt><dd>${esc(course(s.c).t)}</dd><dt>${t("انضم للدورة")}</dt><dd>${s.j}</dd><dt>${t("آخر نشاط")}</dt><dd>${esc(s.last)}</dd>${s.ph?`<dt>${t("الجوال")}</dt><dd class="en">${esc(s.ph)}</dd>`:""}${s.em?`<dt>${t("البريد")}</dt><dd class="en">${esc(s.em)}</dd>`:""}</dl>
  <div><div class="pg" style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:6px"><span class="muted">${t("نسبة الإنجاز")}</span><b class="en" style="color:var(--head)">${s.p}%</b></div><div class="bar"><i style="width:${s.p}%"></i></div></div>
  <div class="card" style="padding:14px;box-shadow:none"><div class="ch" style="margin-bottom:6px"><h3 style="font-size:15px">${I("check-c")}${t("المهام")} <small class="en muted">${s.sub}/${s.of}</small></h3></div>${tasks.length?tasks.map(row).join(""):`<p class="muted" style="font-size:13.5px">${t("ما في مهام بهالدورة لسا.")}</p>`}</div>
  <div class="acts">${ph?`<a class="btn b-p b-s" href="https://wa.me/${esc(ph)}" target="_blank" rel="noopener">${I("wa")}${t("واتساب")}</a>`:""}${s.em?`<a class="btn b-o b-s" href="mailto:${esc(s.em)}">${I("mail")}${t("إيميل")}</a>`:""}</div>`)}
function drawGrading(){
  const L=toGrade(),by=new Map();L.forEach(([c,tk,x])=>{const k=c.id+"|"+tk.id;if(!by.has(k))by.set(k,[c,tk,[]]);by.get(k)[2].push(x)});
  $("#gL").innerHTML=by.size?[...by.values()].map(([c,tk,xs])=>`<div class="li g-it"><span class="ico w">${I((TKIND[tk.how]||TKIND.file)[0])}</span><div class="bd"><p>${esc(tk.t)}</p><small>${esc(c.t)} · ${(TKIND[tk.how]||TKIND.file)[1]}</small><small>${xs.slice(0,4).map(x=>esc(x.n)).join("، ")}${xs.length>4?` +${xs.length-4}`:""}</small></div><span class="pill wr">${xs.length} ${t("بدون علامة")}</span><button class="btn b-p b-s" data-grade-t="${c.id}|${tk.id}">${I("edit")}${t("صحّح")}</button></div>`).join("")
    :`<div class="empty">${I("check-c")}<p>${t("كل التسليمات مصحّحة. لما طالب يسلّم مهمة بتظهر هون.")}</p></div>`;
}
document.addEventListener("click",e=>{const b=e.target.closest("[data-grade-t]");if(!b)return;const[cid,tid]=b.dataset.gradeT.split("|");const tk=((CS[cid]||{}).tasks||[]).find(x=>String(x.id)===tid);if(tk){closeDw();subsModal(tk)}});

/* ---------- notifications, search, theme, sidebar ---------- */
function drawNotes(){$("#notes").innerHTML=NOTES.length?NOTES.map(n=>`<a href="#${n[3]}"><span class="ico" style="flex:none;width:38px;height:38px;border-radius:12px;display:grid;place-items:center;background:var(--chip);color:var(--acc)">${I(n[0])}</span><span><p>${n[1]}</p><small>${n[2]}</small></span></a>`).join(""):t("<p class=\"muted\" style=\"padding:10px;font-size:14px\">ما في إشعارات جديدة.</p>");const dt=$("#bell .dt");if(dt)dt.hidden=!NOTES.length}
$("#bell").addEventListener("click",e=>{e.stopPropagation();const p=$("#pop");p.classList.toggle("open");$("#bell").setAttribute("aria-expanded",p.classList.contains("open"))});
document.addEventListener("click",e=>{if(!e.target.closest("#pop,#bell"))$("#pop").classList.remove("open")});
$("#readall").addEventListener("click",()=>{$("#bell .dt")?.setAttribute("hidden","");$("#pop").classList.remove("open");toast("تم تعليم الإشعارات كمقروءة.")});
$("#q").addEventListener("keydown",e=>{if(e.key!=="Enter")return;const q=e.target.value.trim();if(!q)return;
  if(TR){if(STUDENTS.some(s=>s.n.includes(q)||s.id.includes(q.toUpperCase()))){$("#tsQ").value=q;if(location.hash==="#students")refresh();else location.hash="students"}else{const c=COURSES.find(c=>c.t.includes(q));if(c)location.hash="course-"+c.id;else toast(t("ما لقينا طالب أو دورة بهالاسم."),"info")}return}
  if(/^inv/i.test(q)||PAYMENTS.some(p=>String(p.id).includes(q.toUpperCase()))){$("#pQ").value=q;location.hash="payments"}
  else if(STUDENTS.some(s=>s.n.includes(q)||s.id.includes(q.toUpperCase()))){$("#sQ").value=q;location.hash="students"}
  else{$("#cQ").value=q;location.hash="courses"}
  refresh();});
$("#theme").addEventListener("click",()=>{const r=document.documentElement,d=r.dataset.theme==="dark"||(!r.dataset.theme&&matchMedia("(prefers-color-scheme: dark)").matches);r.dataset.theme=d?"light":"dark";$("#theme use").setAttribute("href",d?"#i-moon":"#i-sun");try{localStorage.setItem("hta-admin-theme",r.dataset.theme)}catch{}setTimeout(refresh,50)});
try{const tx=localStorage.getItem("hta-admin-theme");if(tx){document.documentElement.dataset.theme=tx;$("#theme use").setAttribute("href",tx==="dark"?"#i-sun":"#i-moon")}}catch{}
const sb=$("#sb"),sc=$("#scrim");
function closeSb(){sb.classList.remove("open");sc.classList.remove("on")}
$("#burger").addEventListener("click",()=>{sb.classList.add("open");sc.classList.add("on")});
$("#sbx").addEventListener("click",closeSb);sc.addEventListener("click",closeSb);
addEventListener("keydown",e=>{if(e.key==="Escape"){closeSb();closeModal();closeDw();$("#pop").classList.remove("open")}});
addEventListener("scroll",()=>$("#tb").classList.toggle("scr",scrollY>8),{passive:true});
const hr=new Date().getHours();$("#greet").textContent=(hr<12?t("صباح الخير"):t("مساء الخير"))+(t("،")+" ")+ME.n.replace(/^(أ\.|د\.|م\.)\s*/,"").split(" ")[0];

/* ---------- animations ---------- */
function anim(){requestAnimationFrame(()=>requestAnimationFrame(()=>{$$(".view.on [data-w]").forEach(i=>i.style.width=i.dataset.w+"%")}))}

/* الجداول على الجوال: كل خانة بتاخد اسم عمودها (data-l) عشان تنعرض كبطاقات */
new MutationObserver(()=>{for(const c of document.querySelectorAll('.stack td:not([data-l])')){let i=0,p=c;while(p=p.previousElementSibling)i+=p.colSpan;c.dataset.l=c.closest('table').rows[0].cells[i]?.textContent||''}}).observe(document,{childList:true,subtree:true});

/* ---------- routing ---------- */
const ids=VIEWS.map(v=>v[0]);
let curView="";
function refresh(){if(curView==="course"&&cur)return openCourse(cur.id);if(TR){({overview:drawTOverview,courses:drawTCourses,students:drawTStudents,grading:drawGrading}[curView]||(()=>{}))();anim();return}({overview:drawOverview,courses:drawCourses,categories:drawCats,content:drawContent,trainers:drawTrainers,students:()=>{fillCourseSel();drawStudents()},requests:drawReqs,certificates:drawCerts,payments:drawPays,reports:drawReports,messages:drawMsgs,settings:()=>{drawAdmins();fillSettings()}}[curView]||(()=>{}))();anim()}
function show(){
  const h=decodeURIComponent(location.hash.slice(1));let v=ids.includes(h)?h:"overview",nav=v;
  if(h.startsWith("course-")){v="course";nav="courses"}
  const changed=v!==curView;curView=v;
  $$(".view").forEach(s=>s.classList.toggle("on",s.id==="v-"+v));
  $$(".sb nav a").forEach(a=>{if(a.dataset.v===nav)a.setAttribute("aria-current","page");else a.removeAttribute("aria-current")});
  if(v==="course"){const[cid,tb]=h.slice(7).split(":");if(tb)cTab=tb;else if(changed)cTab="info";openCourse(cid);$("#vtitle").textContent=t("إدارة الدورة")}
  else{const vv=VIEWS.find(x=>x[0]===v);$("#vtitle").textContent=vv[3]===1?(TR?t("لوحة المدرّب"):t("لوحة الإدارة")):TR?vv[1]:GROUPS[vv[3]];refresh()}
  closeSb();closeDw();window.scrollTo({top:0});anim();
}
addEventListener("hashchange",show);
let rz;addEventListener("resize",()=>{clearTimeout(rz);rz=setTimeout(()=>{if(["overview","reports"].includes(curView))refresh()},200)});
if(LIVE){CS=ADM.curriculum||{};if(!TR){if(ADM.contentDirty)markDirty(true);$("#pubWhen").textContent=ADM.contentMeta||""}}
drawCounts();drawNotes();
show();
