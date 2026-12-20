/*
 * لوحة الإدارة: التنقل بين الأقسام، الجداول والفلاتر، الشارتات، محرر المحتوى، إدارة الدورة (دروس/مهام/ملفات)،
 * النوافذ المنبثقة. كل التغييرات بالذاكرة فقط (نموذج للعرض) لحد ما ينربط بالـ backend.
 */
import { VIEWS, GROUPS, CATS, TRAINERS, COURSES, CST, CURRICULUM, DEF_CURR, LTYPE, TASKS, FILES, STUDENTS, SST, PST, REQUESTS, PAYMENTS, INV, MONTHS, REV, ENR, REV_W, CERTS, MSGS, ADMINS, NOTES, SECTIONS } from './data.js';

const ASSET = ((window.HTA && window.HTA.asset) || 'assets').replace(/\/$/, '');
const $=s=>document.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
const I=(n,c="")=>`<svg class="ic ${c}"><use href="#i-${n}"/></svg>`;
const esc=s=>String(s??"").replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const N=n=>Number(n).toLocaleString("en-US");
const SH=n=>`<span class="en">${N(n)}</span> ₪`;
const clone=o=>JSON.parse(JSON.stringify(o));
const course=id=>COURSES.find(c=>c.id===id)||{t:"—",img:"01"};
const cat=id=>CATS.find(c=>c.id===id)||{t:"—",c:"#2f6f8a",ic:"grid"};
const trn=id=>TRAINERS.find(t=>t.id===id)||{n:"—"};
const pill=(a)=>`<span class="pill ${a[1]}">${a[0]}</span>`;
const ini=n=>n.replace(/^(أ\.|د\.|م\.)\s*/,"").split(" ").slice(0,2).map(w=>w[0]).join("");
const GRIP=`<svg viewBox="0 0 14 20" aria-hidden="true"><circle cx="4" cy="4" r="1.6"/><circle cx="10" cy="4" r="1.6"/><circle cx="4" cy="10" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="4" cy="16" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>`;
const stat=(s,i)=>`<div class="card stat s3" style="--d:${i*60}ms"><div class="top"><span class="ico">${I(s[0])}</span>${s[3]?`<span class="tr">${s[3]}</span>`:""}</div><div class="v">${s[1]}</div><div class="l">${s[2]}</div></div>`;

/* ---------- toast ---------- */
const toast=m=>{const t=$("#toast");t.querySelector("span").textContent=m;t.classList.add("on");clearTimeout(t._t);t._t=setTimeout(()=>t.classList.remove("on"),2600)};
document.addEventListener("click",e=>{const b=e.target.closest("[data-toast]");if(b){e.preventDefault();toast(b.dataset.toast)}});

/* ---------- nav ---------- */
$("#navs").innerHTML=Object.entries(GROUPS).map(([g,t])=>`<h6>${t}</h6><nav>${VIEWS.filter(v=>v[3]==g).map(v=>`<a href="#${v[0]}" data-v="${v[0]}">${I(v[2])}<span>${v[1]}</span>${v[4]?`<span class="cnt en" id="cnt-${v[0]}">${v[4]}</span>`:""}</a>`).join("")}</nav>`).join("");
const setCnt=(v,n)=>{const e=$("#cnt-"+v);if(e){e.textContent=n;e.hidden=!n}};

/* ---------- modal ---------- */
const md=$("#md"),mdF=$("#mdF");
const fld=(l,n,t="text",v="",o={})=>{
  const cls=o.full?"f full":"f",req=o.req?" required":"",dir=o.ltr?' dir="ltr" class="en"':"";
  if(t==="select")return `<label class="${cls}">${l}<select name="${n}">${o.opts.map(x=>{const[val,lab]=Array.isArray(x)?x:[x,x];return `<option value="${esc(val)}"${val==v?" selected":""}>${esc(lab)}</option>`}).join("")}</select></label>`;
  if(t==="textarea")return `<label class="${cls}">${l}<textarea name="${n}"${req}>${esc(v)}</textarea></label>`;
  if(t==="check")return `<div class="tg ${o.full?"full":""}"><div><p>${l}</p>${o.hint?`<small>${o.hint}</small>`:""}</div><input class="sw" type="checkbox" name="${n}" aria-label="${l}"${v?" checked":""}></div>`;
  if(t==="file")return `<label class="${cls}">${l}<input type="file" name="${n}"${o.accept?` accept="${o.accept}"`:""}></label>`;
  return `<label class="${cls}">${l}<input name="${n}" type="${t}" value="${esc(v)}"${req}${dir}${t==="number"?' inputmode="numeric" min="0"':""}></label>`};
let mdDone=null;
function openModal(title,body,onSave,btn="حفظ",danger=false){
  $("#mdT").textContent=title;
  mdF.innerHTML=body+`<footer class="full"><button type="button" class="btn b-o" data-close>إلغاء</button><button class="btn ${danger?"b-d":"b-p"}" type="submit">${I(danger?"trash":"check")}${btn}</button></footer>`;
  mdDone=onSave;md.classList.add("on");setTimeout(()=>mdF.querySelector("input:not([type=checkbox]):not([type=file]),textarea,select")?.focus(),60);
}
const closeModal=()=>{md.classList.remove("on");mdDone=null};
mdF.addEventListener("submit",e=>{e.preventDefault();const d=Object.fromEntries(new FormData(mdF));$$("input[type=checkbox]",mdF).forEach(c=>d[c.name]=c.checked);const r=mdDone&&mdDone(d,mdF);if(r!==false)closeModal()});
md.addEventListener("click",e=>{if(e.target===md||e.target.closest("[data-close]"))closeModal()});
const confirmDel=(what,fn)=>openModal("تأكيد الحذف",`<p class="full muted">متأكد إنك بدك تحذف <b style="color:var(--head)">${esc(what)}</b>؟</p>`,()=>{fn();toast("انحذف بنجاح.")},"حذف",true);

/* ---------- drawer ---------- */
const dw=$("#dw"),dwS=$("#dwS");
const openDw=html=>{$("#dwB").innerHTML=html;dw.classList.add("on");dwS.classList.add("on")};
const closeDw=()=>{dw.classList.remove("on");dwS.classList.remove("on")};
dwS.addEventListener("click",closeDw);dw.addEventListener("click",e=>{if(e.target.closest("[data-close]"))closeDw()});

/* ---------- sortable (سحب لإعادة الترتيب، بيشتغل بالماوس واللمس) ---------- */
function sortable(box,sel,done){
  box._done=done;if(box._sort)return;box._sort=1;
  box.addEventListener("pointerdown",e=>{
    const g=e.target.closest(".grip");if(!g||!box.contains(g))return;
    const it=g.closest(sel);if(!it||it.parentElement!==box)return;
    e.preventDefault();it.classList.add("drag");
    const mv=ev=>{ev.preventDefault();const sib=[...box.children].filter(x=>x!==it&&x.matches(sel));
      const after=sib.find(x=>{const r=x.getBoundingClientRect();return ev.clientY<r.top+r.height/2});
      if(after){if(it.nextElementSibling!==after)box.insertBefore(it,after)}else if(box.lastElementChild!==it)box.appendChild(it);};
    const up=()=>{removeEventListener("pointermove",mv);removeEventListener("pointerup",up);removeEventListener("pointercancel",up);it.classList.remove("drag");
      box._done([...box.children].filter(x=>x.matches(sel)).map(x=>+x.dataset.i))};
    addEventListener("pointermove",mv,{passive:false});addEventListener("pointerup",up);addEventListener("pointercancel",up);
  });
}
const reorder=(arr,idx)=>{const c=idx.map(i=>arr[i]);arr.splice(0,arr.length,...c)};

/* ---------- charts ---------- */
function areaChart(el,labels,vals,unit){
  const w=el.clientWidth||600,h=el.clientHeight||260,pl=14,pr=48,pt=14,pb=28;
  const max=Math.ceil(Math.max(...vals)*1.15/1000)*1000||10,n=vals.length;
  const X=i=>pl+(i*(w-pl-pr)/(n-1)),Y=v=>pt+(h-pt-pb)*(1-v/max);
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
  const w=el.clientWidth||300,h=el.clientHeight||200,pb=showAx?26:6,pt=10,n=vals.length,max=Math.max(...vals)*1.1||1;
  const bw=Math.min(34,(w/n)*.55),gap=w/n,mi=vals.indexOf(Math.max(...vals));
  const bars=vals.map((v,i)=>{const x=gap*(i+.5)-bw/2,bh=(h-pt-pb)*v/max,y=h-pb-bh;
    return `<path class="bx ${i===mi?"hi":""}" data-i="${i}" d="M${x} ${h-pb} V${y+4} q0 -4 4 -4 h${bw-8} q4 0 4 4 V${h-pb} Z"/>${showAx?`<text class="ax" x="${x+bw/2}" y="${h-7}" text-anchor="middle">${labels[i]}</text>`:""}`}).join("");
  el.innerHTML=`<svg viewBox="0 0 ${w} ${h}" role="img" aria-label="${unit}"><line class="gl" x1="0" x2="${w}" y1="${h-pb}" y2="${h-pb}"/>${bars}</svg><div class="tip"></div>`;
  const tip=el.querySelector(".tip"),svg=el.querySelector("svg");
  const show=b=>{const i=+b.dataset.i,r=svg.getBoundingClientRect(),bb=b.getBoundingClientRect();tip.innerHTML=`<small>${labels[i]}</small><b>${N(vals[i])} ${unit}</b>`;tip.classList.add("on");tip.style.left=(bb.left-r.left+bb.width/2-tip.offsetWidth/2)+"px";tip.style.transform="translateY(-110%)";tip.style.top=(bb.top-r.top-4)+"px"};
  svg.addEventListener("pointerover",e=>{const b=e.target.closest(".bx");if(b)show(b)});svg.addEventListener("pointerdown",e=>{const b=e.target.closest(".bx");if(b)show(b)});
  svg.addEventListener("pointerleave",()=>tip.classList.remove("on"));
}
const hbars=(el,rows,fmt=SH)=>{const mx=Math.max(...rows.map(r=>r[1]));el.innerHTML=rows.map(r=>`<div class="hb"><span>${esc(r[0])}</span><b>${fmt(r[1])}</b><div class="bar"><i data-w="${(r[1]/mx*100).toFixed(1)}"></i></div></div>`).join("")};

/* ---------- overview ---------- */
const STU_ST=[["نشط",286,"var(--ok)"],["متخرّج",74,"var(--st)"],["بانتظار الموافقة",5,"#e0a23c"],["موقوف",17,"var(--bad)"]];
let revN=12;
function drawOverview(){
  $("#kpis").innerHTML=[["users","382","طالب مسجّل",`<span class="en">+42</span> هالشهر`],["pay",SH(11200),"إيرادات ديسمبر",`<span class="en">+14%</span>`],["user-plus","71","تسجيل جديد هالشهر",`<span class="en">+13%</span>`],["layers",String(COURSES.filter(c=>c.st==="published").length),"دورة منشورة",`<span class="en">${COURSES.filter(c=>c.st==="draft").length}</span> مسودة`]].map(stat).join("");
  const tot=STU_ST.reduce((a,s)=>a+s[1],0);$("#stuTotal").textContent=tot;
  $("#stuStk").innerHTML=STU_ST.map(s=>`<i style="width:${s[1]/tot*100}%;background:${s[2]}" title="${s[0]}: ${s[1]}"></i>`).join("");
  $("#stuLeg").innerHTML=STU_ST.map(s=>`<div><i style="background:${s[2]}"></i>${s[0]}<b>${s[1]}</b></div>`).join("");
  $("#todo").innerHTML=NOTES.map(n=>`<a class="li" href="#${n[3]}"><span class="ico ${n[3]==="payments"?"b":n[3]==="requests"?"w":""}">${I(n[0])}</span><div class="bd"><p>${n[1]}</p><small>${n[2]}</small></div>${I("arrow-l","sm")}</a>`).join("");
  $("#topC").innerHTML=[...COURSES].sort((a,b)=>b.stu-a.stu).slice(0,5).map(c=>`<tr class="click" data-go="course-${c.id}"><td><div class="tc"><img src="${ASSET}/img/photos/${c.img}-s.webp" alt=""><b>${c.t}</b></div></td><td><b class="en">${c.stu}</b></td><td>${SH(c.rev)}</td><td><span class="en">★ ${c.rate}</span></td></tr>`).join("");
  drawRev();
}
function drawRev(){const L=MONTHS.slice(-revN),V=REV.slice(-revN);$("#revTotal").textContent=N(V.reduce((a,b)=>a+b,0));$("#revGrowth").textContent="+"+Math.round((V.at(-1)/V.at(-2)-1)*100)+"%";
  areaChart($("#revChart"),L,V,"₪");barChart($("#enrChart"),MONTHS.slice(-6).map(m=>m.slice(0,3)),ENR.slice(-6),"تسجيل",true)}
$("#revRange").addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;$$("#revRange button").forEach(x=>x.setAttribute("aria-pressed",x===b));revN=+b.dataset.r;drawRev()});

/* ---------- courses ---------- */
let cF="all";
$("#cCat").innerHTML=`<option value="all">كل التصنيفات</option>`+CATS.map(c=>`<option value="${c.id}">${c.t}</option>`).join("");
function drawCourses(){
  $("#cK").innerHTML=[["layers",COURSES.length,"إجمالي الدورات"],["eye",COURSES.filter(c=>c.st==="published").length,"منشورة"],["doc",COURSES.filter(c=>c.st==="draft").length,"مسودات"],["users",N(COURSES.reduce((a,c)=>a+c.stu,0)),"طالب بالدورات"]].map(stat).join("");
  const q=$("#cQ").value.trim(),cc=$("#cCat").value;
  const L=COURSES.filter(c=>(cF==="all"||c.st===cF)&&(cc==="all"||c.cat===cc)&&(!q||c.t.includes(q)));
  $("#cT").innerHTML=L.length?L.map(c=>`<tr class="click" data-go="course-${c.id}"><td><div class="tc"><img src="${ASSET}/img/photos/${c.img}-s.webp" alt=""><div><b>${esc(c.t)}</b><small>${c.lvl} · ${c.mode} · <span class="en">${c.hours}</span> ساعة</small></div></div></td><td><span class="pill">${cat(c.cat).t}</span></td><td>${trn(c.tr).n}</td><td><b class="en">${c.stu}</b></td><td>${SH(c.price)}</td><td>${pill(CST[c.st])}</td>
    <td><div class="rowacts"><a class="ia" href="#course-${c.id}" aria-label="إدارة الدورة">${I("edit")}</a><button class="ia" data-dup="${c.id}" aria-label="نسخ الدورة">${I("copy")}</button><button class="ia del" data-del-course="${c.id}" aria-label="حذف">${I("trash")}</button></div></td></tr>`).join(""):`<tr><td colspan="7" class="empty">ما في دورات بهالفلتر.</td></tr>`;
}
$("#cSt").addEventListener("click",e=>{const b=e.target.closest(".chip");if(!b)return;$$("#cSt .chip").forEach(x=>x.setAttribute("aria-pressed",x===b));cF=b.dataset.f;drawCourses()});
$("#cCat").addEventListener("change",drawCourses);$("#cQ").addEventListener("input",drawCourses);
document.addEventListener("click",e=>{
  const d=e.target.closest("[data-del-course]");if(d){e.stopPropagation();const c=course(d.dataset.delCourse);confirmDel(c.t,()=>{COURSES.splice(COURSES.indexOf(c),1);drawCourses()});return}
  const p=e.target.closest("[data-dup]");if(p){e.stopPropagation();const c=course(p.dataset.dup),n={...clone(c),id:c.id+"-copy"+Date.now()%1000,t:c.t+" (نسخة)",st:"draft",stu:0,rev:0};COURSES.splice(COURSES.indexOf(c)+1,0,n);drawCourses();toast("انعملت نسخة كمسودة.");return}
  const r=e.target.closest("tr[data-go]");if(r&&!e.target.closest("a,button"))location.hash=r.dataset.go;
});
const courseFields=(c={})=>fld("اسم الدورة","t","text",c.t||"",{full:1,req:1})+fld("التصنيف","cat","select",c.cat,{opts:CATS.map(x=>[x.id,x.t])})+fld("المدرّب","tr","select",c.tr,{opts:TRAINERS.map(x=>[x.id,x.n])})+fld("السعر (₪)","price","number",c.price??150)+fld("عدد الساعات","hours","number",c.hours??20)+fld("المستوى","lvl","select",c.lvl,{opts:["مبتدئ","متوسط","متقدم"]})+fld("طريقة التدريب","mode","select",c.mode,{opts:["حضوري","أونلاين","مدمج"]});
function newCourse(){openModal("دورة جديدة",courseFields(),d=>{const id="c"+Date.now()%100000;COURSES.unshift({id,t:d.t,cat:d.cat,tr:d.tr,lvl:d.lvl,mode:d.mode,hours:+d.hours||0,price:+d.price||0,img:"04",st:"draft",stu:0,rev:0,rate:0});toast("انضافت الدورة كمسودة. كمّل دروسها وملفاتها.");location.hash="course-"+id},"إنشاء الدورة")}

/* ---------- course editor ---------- */
const CS={};let cur=null,cTab="info";
const cstate=id=>CS[id]||(CS[id]={curr:clone(CURRICULUM[id]||DEF_CURR),tasks:clone(TASKS),files:clone(FILES)});
$("#ceCat").innerHTML=CATS.map(c=>`<option value="${c.id}">${c.t}</option>`).join("");
$("#ceTr").innerHTML=TRAINERS.map(t=>`<option value="${t.id}">${t.n}</option>`).join("");
function openCourse(id){
  cur=course(id);if(!cur.id){location.hash="courses";return}
  const s=cstate(cur.id);
  $("#ceHead").innerHTML=`<img src="${ASSET}/img/photos/${cur.img}-s.webp" alt=""><div><h2>${esc(cur.t)}</h2><div class="meta" style="margin-top:6px"><span class="pill">${cat(cur.cat).t}</span>${pill(CST[cur.st])}<span>${I("user")}${trn(cur.tr).n}</span><span>${I("users")}<span class="en">${cur.stu}</span> طالب</span></div></div>
    <div class="acts"><button class="btn b-o" data-toast="فتح صفحة الدورة بالموقع (نموذج للعرض).">${I("eye")}معاينة</button><button class="btn b-p" id="ceSave">${I(cur.st==="published"?"check":"send")}${cur.st==="published"?"حفظ":"نشر الدورة"}</button></div>`;
  const f=$("#ceForm");["t","cat","tr","lvl","mode","hours","price"].forEach(k=>f.elements[k].value=cur[k]);
  $("#cePub").checked=cur.st==="published";$("#ceOpen").checked=cur.st!=="closed";$("#ceImg").src=`${ASSET}/img/photos/${cur.img}.webp`.replace(".webp","-s.webp");
  setTab(cTab);drawCurr();drawTasks();drawFiles();
  const st=STUDENTS.filter(x=>x.c===cur.id);
  $("#ceStu").innerHTML=st.length?st.map(x=>`<tr><td><div class="tc"><span class="av">${ini(x.n)}</span><div><b>${x.n}</b><small class="en">${x.id}</small></div></div></td><td><div class="mini"><div class="bar"><i data-w="${x.p}"></i></div><b class="en">${x.p}%</b></div></td><td>${pill(PST[x.pay])}</td><td>${pill(SST[x.st])}</td></tr>`).join(""):`<tr><td colspan="4" class="empty">ما في طلاب مسجّلين بهالدورة لسا.</td></tr>`;
}
const setTab=t=>{cTab=t;$$("#ceTabs button").forEach(b=>b.setAttribute("aria-pressed",b.dataset.t===t));$$(".cpane").forEach(p=>p.classList.toggle("on",p.id==="p-"+t));anim()};
$("#ceTabs").addEventListener("click",e=>{const b=e.target.closest("button");if(b)setTab(b.dataset.t)});
$("#ceForm").addEventListener("submit",e=>{e.preventDefault();const f=e.target;["t","cat","tr","lvl","mode"].forEach(k=>cur[k]=f.elements[k].value);cur.hours=+f.elements.hours.value;cur.price=+f.elements.price.value;openCourse(cur.id);toast("انحفظت معلومات الدورة.")});
$("#v-course").addEventListener("click",e=>{if(e.target.closest("#ceSave")){if(cur.st!=="published"){cur.st="published";openCourse(cur.id);toast("انتشرت الدورة على الموقع.")}else toast("انحفظت التغييرات.")}});
$("#cePub").addEventListener("change",e=>{cur.st=e.target.checked?"published":"draft";openCourse(cur.id);toast(e.target.checked?"الدورة صارت ظاهرة بالموقع.":"الدورة صارت مسودة ومخفية.")});
$("#ceOpen").addEventListener("change",e=>{if(cur.st!=="draft"){cur.st=e.target.checked?"published":"closed";openCourse(cur.id)}toast(e.target.checked?"التسجيل مفتوح.":"التسجيل مغلق.")});

function drawCurr(){
  const s=cstate(cur.id),n=s.curr.reduce((a,m)=>a+m.les.length,0);$("#nLes").textContent=n;
  $("#curr").innerHTML=s.curr.map((m,mi)=>`<div class="mod" data-i="${mi}"><header><button class="grip" aria-label="اسحب لترتيب الوحدة">${GRIP}</button><b>الوحدة ${mi+1}: ${esc(m.t)}</b><small><span class="en">${m.les.length}</span> دروس</small><button class="ia" data-ed-mod="${mi}" aria-label="تعديل الوحدة">${I("edit")}</button><button class="ia del" data-del-mod="${mi}" aria-label="حذف الوحدة">${I("trash")}</button></header>
    <div class="lessons" data-m="${mi}">${m.les.map((l,li)=>`<div class="les" data-i="${li}"><button class="grip" aria-label="اسحب لترتيب الدرس">${GRIP}</button><span class="ico">${I(LTYPE[l[1]][0])}</span><div class="bd"><p>${esc(l[0])}</p><small>${LTYPE[l[1]][1]} · <span class="en">${esc(l[2])}</span></small></div>${l[3]?'<span class="pill ok">معاينة مجانية</span>':""}<button class="ia" data-ed-les="${mi}-${li}" aria-label="تعديل الدرس">${I("edit")}</button><button class="ia del" data-del-les="${mi}-${li}" aria-label="حذف الدرس">${I("trash")}</button></div>`).join("")||'<p class="muted" style="padding:10px 4px;font-size:14px">ما في دروس بهالوحدة لسا.</p>'}</div>
    <div class="add"><button class="addrow" data-add-les="${mi}">${I("plus")}إضافة درس لهالوحدة</button></div></div>`).join("")||`<div class="empty">ابدأ بإضافة وحدة للدورة.</div>`;
  sortable($("#curr"),".mod",idx=>{reorder(s.curr,idx);drawCurr()});
  $$("#curr .lessons").forEach(b=>sortable(b,".les",idx=>{reorder(s.curr[+b.dataset.m].les,idx);drawCurr()}));
}
const lessonForm=(l=["","video","",0],mi=0)=>fld("عنوان الدرس","t","text",l[0],{full:1,req:1})+fld("الوحدة","m","select",mi,{opts:cstate(cur.id).curr.map((m,i)=>[i,`الوحدة ${i+1}: ${m.t}`])})+fld("نوع الدرس","ty","select",l[1],{opts:Object.entries(LTYPE).map(([k,v])=>[k,v[1]])})+fld("المدة","du","text",l[2])+fld("رابط الفيديو أو الجلسة","url","url","",{ltr:1})+fld("وصف الدرس","d","textarea","",{full:1})+fld("مرفق للدرس","file","file","",{full:1})+fld("معاينة مجانية للزوار","free","check",l[3],{full:1,hint:"الدرس بيظهر بصفحة الدورة بدون تسجيل"});
function lessonModal(mi,li){const s=cstate(cur.id),ed=li!=null,l=ed?s.curr[mi].les[li]:undefined;
  openModal(ed?"تعديل الدرس":"درس جديد",lessonForm(l,mi),d=>{const nl=[d.t,d.ty,d.du||"—",d.free?1:0];if(ed)s.curr[mi].les.splice(li,1);if(ed&&+d.m===mi)s.curr[mi].les.splice(li,0,nl);else s.curr[+d.m].les.push(nl);drawCurr();toast(ed?"انحفظ الدرس.":"انضاف الدرس.")},ed?"حفظ":"إضافة الدرس")}
function taskModal(i){const s=cstate(cur.id),t=i!=null?s.tasks[i]:{t:"",d:"",due:"",grade:10};
  openModal(i!=null?"تعديل المهمة":"مهمة جديدة",fld("عنوان المهمة","t","text",t.t,{full:1,req:1})+fld("التعليمات","d","textarea",t.d,{full:1})+fld("موعد التسليم","due","date","")+fld("العلامة","grade","number",t.grade)+fld("طريقة التسليم","how","select","",{opts:["رفع ملف","نص مكتوب","رابط"]})+fld("ملف مرفق (اختياري)","file","file","")+fld("السماح بالتسليم المتأخر","late","check",0,{full:1}),
  d=>{const due=d.due?new Date(d.due).toLocaleDateString("ar-EG-u-nu-latn",{day:"numeric",month:"long"}):t.due||"بدون موعد";const nt={t:d.t,d:d.d,due,grade:+d.grade||0,sub:t.sub||0,of:cur.stu||t.of||0};if(i!=null)s.tasks[i]=nt;else s.tasks.unshift(nt);drawTasks();toast(i!=null?"انحفظت المهمة.":"انضافت المهمة وبتظهر للطلاب.")},i!=null?"حفظ":"إضافة المهمة")}
function drawTasks(){const s=cstate(cur.id);$("#nTask").textContent=s.tasks.length;
  $("#tasks").innerHTML=s.tasks.map((t,i)=>`<div class="task"><div><h4>${esc(t.t)}</h4><p class="muted" style="font-size:13.5px;margin-top:2px">${esc(t.d)}</p><div class="meta"><span>${I("calendar")}التسليم: ${esc(t.due)}</span><span>${I("award")}العلامة: <span class="en">${t.grade}</span></span></div></div>
  <div class="rowacts"><button class="ia" data-ed-task="${i}" aria-label="تعديل">${I("edit")}</button><button class="ia del" data-del-task="${i}" aria-label="حذف">${I("trash")}</button></div>
  <div class="sub">سلّم <b class="en" style="color:var(--head)">${t.sub}/${t.of}</b><div class="bar"><i data-w="${t.of?t.sub/t.of*100:0}"></i></div><button class="lnk" data-toast="فتح تسليمات الطلاب للتصحيح (نموذج للعرض).">عرض التسليمات</button></div></div>`).join("")||`<div class="empty">ما في مهام لسا.</div>`;anim()}
function drawFiles(){const s=cstate(cur.id);$("#nFile").textContent=s.files.length;
  $("#files").innerHTML=s.files.map((f,i)=>`<div class="fi"><span class="ext ${f[1]}">${f[1].toUpperCase()}</span><div class="bd"><p title="${esc(f[0])}">${esc(f[0])}</p><small class="en">${f[2]}</small></div><button class="ia" data-toast="تحميل الملف (نموذج للعرض)." aria-label="تحميل">${I("download")}</button><button class="ia del" data-del-file="${i}" aria-label="حذف">${I("trash")}</button></div>`).join("")}
const addFiles=list=>{const s=cstate(cur.id);[...list].forEach(f=>{const ext=(f.name.split(".").pop()||"file").toLowerCase().slice(0,4),kb=f.size/1024;s.files.unshift([f.name.replace(/\.[^.]+$/,""),ext,kb>1024?(kb/1024).toFixed(1)+" MB":Math.max(1,Math.round(kb))+" KB"])});drawFiles();toast(`انرفع ${list.length} ملف (بالمعاينة فقط).`)};
$("#fileIn").addEventListener("change",e=>{if(e.target.files.length)addFiles(e.target.files);e.target.value=""});
const drop=$("#drop");["dragenter","dragover"].forEach(t=>drop.addEventListener(t,e=>{e.preventDefault();drop.classList.add("ov")}));["dragleave","drop"].forEach(t=>drop.addEventListener(t,e=>{e.preventDefault();drop.classList.remove("ov")}));drop.addEventListener("drop",e=>{if(e.dataTransfer.files.length)addFiles(e.dataTransfer.files)});
$("#v-course").addEventListener("click",e=>{
  const t=e.target.closest("button,[data-act]");if(!t||!cur)return;const s=cstate(cur.id),D=t.dataset;
  if(D.act==="add-lesson")lessonModal(0);
  else if(D.act==="add-module")openModal("وحدة جديدة",fld("اسم الوحدة","t","text","",{full:1,req:1})+fld("وصف قصير","d","textarea","",{full:1}),d=>{s.curr.push({t:d.t,les:[]});drawCurr();toast("انضافت الوحدة.")},"إضافة");
  else if(D.act==="add-task")taskModal();
  else if(D.addLes)lessonModal(+D.addLes);
  else if(D.edLes){const[a,b]=D.edLes.split("-").map(Number);lessonModal(a,b)}
  else if(D.delLes){const[a,b]=D.delLes.split("-").map(Number);confirmDel(s.curr[a].les[b][0],()=>{s.curr[a].les.splice(b,1);drawCurr()})}
  else if(D.edMod){const m=s.curr[+D.edMod];openModal("تعديل الوحدة",fld("اسم الوحدة","t","text",m.t,{full:1,req:1}),d=>{m.t=d.t;drawCurr()})}
  else if(D.delMod){confirmDel(s.curr[+D.delMod].t+" وكل دروسها",()=>{s.curr.splice(+D.delMod,1);drawCurr()})}
  else if(D.edTask)taskModal(+D.edTask);
  else if(D.delTask)confirmDel(s.tasks[+D.delTask].t,()=>{s.tasks.splice(+D.delTask,1);drawTasks()});
  else if(D.delFile)confirmDel(s.files[+D.delFile][0],()=>{s.files.splice(+D.delFile,1);drawFiles()});
});
document.addEventListener("change",e=>{const i=e.target.closest("input[data-img]");if(i&&i.files[0]){$("#"+i.dataset.img).src=URL.createObjectURL(i.files[0]);toast("تغيّرت الصورة (بالمعاينة فقط).")}});

/* ---------- categories & trainers ---------- */
const COLORS=["#d64545","#038d99","#6a4ce2","#1d8a52","#c77a0a","#2f6f8a","#e0782e","#0e3d52"],ICONS=[["heart","قلب"],["steth","سماعة"],["flask","مختبر"],["shield","درع"],["star","نجمة"],["users","أشخاص"],["book","كتاب"]];
function drawCats(){$("#cats").innerHTML=CATS.map((c,i)=>{const n=COURSES.filter(x=>x.cat===c.id).length;return `<div class="card cat" style="--d:${i*60}ms"><div class="top"><span class="ico" style="background:${c.c}">${I(c.ic)}</span><div><h4>${esc(c.t)}</h4><small>${esc(c.d)}</small></div></div><div class="ft"><span class="pill"><span class="en">${n}</span> دورات</span><div class="rowacts"><button class="ia" data-ed-cat="${i}" aria-label="تعديل">${I("edit")}</button><button class="ia del" data-del-cat="${i}" aria-label="حذف">${I("trash")}</button></div></div></div>`}).join("")}
function catModal(i){const c=i!=null?CATS[i]:{t:"",d:"",c:COLORS[0],ic:"heart"};
  openModal(i!=null?"تعديل التصنيف":"تصنيف جديد",fld("اسم التصنيف","t","text",c.t,{full:1,req:1})+fld("وصف قصير","d","text",c.d,{full:1})+fld("الأيقونة","ic","select",c.ic,{opts:ICONS})+`<div class="f"><span style="font-size:13.5px;font-weight:600;color:var(--head)">اللون</span><div class="swatches">${COLORS.map(x=>`<label><input type="radio" name="c" value="${x}"${x===c.c?" checked":""} aria-label="${x}"><span style="background:${x}"></span></label>`).join("")}</div></div>`,
  d=>{const n={...c,t:d.t,d:d.d,ic:d.ic,c:d.c||c.c};if(i!=null)CATS[i]=n;else CATS.push({...n,id:"cat"+Date.now()%10000});drawCats();toast("انحفظ التصنيف.")})}
function drawTrainers(){$("#trs").innerHTML=TRAINERS.map((t,i)=>{const cs=COURSES.filter(c=>c.tr===t.id);return `<div class="card cat" style="--d:${i*60}ms"><div class="top"><span class="av" style="width:52px;height:52px">${t.ini||ini(t.n)}</span><div><h4>${esc(t.n)}</h4><small>${esc(t.r)}</small></div></div><small>${cs.map(c=>c.t).join("، ")||"ما عنده دورات لسا"}</small><div class="ft"><span class="pill"><span class="en">${cs.length}</span> دورات · <span class="en">${cs.reduce((a,c)=>a+c.stu,0)}</span> طالب</span><div class="rowacts"><button class="ia" data-ed-tr="${i}" aria-label="تعديل">${I("edit")}</button><button class="ia del" data-del-tr="${i}" aria-label="حذف">${I("trash")}</button></div></div></div>`}).join("")}
function trModal(i){const t=i!=null?TRAINERS[i]:{n:"",r:""};openModal(i!=null?"تعديل المدرّب":"مدرّب جديد",fld("الاسم","n","text",t.n,{full:1,req:1})+fld("التخصص","r","text",t.r,{full:1})+fld("نبذة","b","textarea","",{full:1})+fld("الصورة","img","file","",{full:1,accept:"image/*"}),d=>{if(i!=null)Object.assign(TRAINERS[i],{n:d.n,r:d.r,ini:ini(d.n)});else TRAINERS.push({id:"t"+Date.now()%10000,n:d.n,r:d.r,ini:ini(d.n)});drawTrainers();toast("انحفظ المدرّب.")})}
document.addEventListener("click",e=>{const t=e.target.closest("button");if(!t)return;const D=t.dataset;
  if(D.edCat)catModal(+D.edCat);else if(D.delCat)confirmDel(CATS[+D.delCat].t,()=>{CATS.splice(+D.delCat,1);drawCats()});
  else if(D.edTr)trModal(+D.edTr);else if(D.delTr)confirmDel(TRAINERS[+D.delTr].n,()=>{TRAINERS.splice(+D.delTr,1);drawTrainers()});
  else if(D.act==="new-cat")catModal();else if(D.act==="new-trainer")trModal();else if(D.act==="new-course")newCourse();
  else if(D.act==="new-student")studentModal();else if(D.act==="new-pay")payModal();else if(D.act==="new-cert")certModal();
  else if(D.act==="new-admin")openModal("إضافة مشرف",fld("الاسم","n","text","",{full:1,req:1})+fld("البريد الإلكتروني","e","email","",{full:1,req:1,ltr:1})+fld("الصلاحية","r","select","",{opts:["مدير عام","القبول والتسجيل","المالية","محرر المحتوى"]}),d=>{ADMINS.push({n:d.n,e:d.e,r:d.r,ini:ini(d.n)});drawAdmins();toast("انضاف المشرف (بالمعاينة فقط، ما انبعتله دعوة).")},"إضافة");
});

/* ---------- students ---------- */
let sF="all";
$("#sSt").innerHTML=`<button class="chip" aria-pressed="true" data-f="all">الكل</button>`+Object.entries(SST).map(([k,v])=>`<button class="chip" aria-pressed="false" data-f="${k}">${v[0]}</button>`).join("");
const fillCourseSel=()=>{$("#sC").innerHTML=`<option value="all">كل الدورات</option>`+COURSES.map(c=>`<option value="${c.id}">${c.t}</option>`).join("")};
function drawStudents(){
  $("#sK").innerHTML=[["users","382","طالب مسجّل"],["check-c","286","نشط حاليًا"],["pay",STUDENTS.filter(s=>s.pay==="late").length,"دفعات متأخرة"],["award","74","متخرّج"]].map(stat).join("");
  const q=$("#sQ").value.trim(),cc=$("#sC").value;
  const L=STUDENTS.filter(s=>(sF==="all"||s.st===sF)&&(cc==="all"||s.c===cc)&&(!q||s.n.includes(q)||s.id.includes(q.toUpperCase())));
  $("#sT").innerHTML=L.length?L.map(s=>`<tr class="click" data-stu="${s.id}"><td><div class="tc"><span class="av">${ini(s.n)}</span><div><b>${s.n}</b><small class="en">${s.id}</small></div></div></td><td>${course(s.c).t}</td><td><div class="mini"><div class="bar"><i data-w="${s.p}"></i></div><b class="en">${s.p}%</b></div></td><td>${pill(PST[s.pay])}</td><td>${pill(SST[s.st])}</td><td><div class="rowacts"><button class="ia" data-stu="${s.id}" aria-label="التفاصيل">${I("eye")}</button></div></td></tr>`).join(""):`<tr><td colspan="6" class="empty">ما في طلاب بهالفلتر.</td></tr>`;anim();
}
$("#sSt").addEventListener("click",e=>{const b=e.target.closest(".chip");if(!b)return;$$("#sSt .chip").forEach(x=>x.setAttribute("aria-pressed",x===b));sF=b.dataset.f;drawStudents()});
$("#sC").addEventListener("change",drawStudents);$("#sQ").addEventListener("input",drawStudents);
function stuDrawer(id){const s=STUDENTS.find(x=>x.id===id);if(!s)return;
  openDw(`<div class="prof"><span class="av">${ini(s.n)}</span><div><b>${s.n}</b><div style="display:flex;gap:6px;margin-top:4px">${pill(SST[s.st])}${pill(PST[s.pay])}</div></div></div>
  <dl class="dl"><dt>رقم الطالب</dt><dd class="en">${s.id}</dd><dt>الجوال</dt><dd class="en">${s.ph}</dd><dt>الدورة</dt><dd>${course(s.c).t}</dd><dt>تاريخ التسجيل</dt><dd>${s.j}</dd><dt>المدرّب</dt><dd>${trn(course(s.c).tr).n}</dd></dl>
  <div><div class="pg" style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:6px"><span class="muted">نسبة الإنجاز</span><b class="en" style="color:var(--head)">${s.p}%</b></div><div class="bar"><i style="width:${s.p}%"></i></div></div>
  <div class="card" style="padding:14px;box-shadow:none"><div class="ch" style="margin-bottom:6px"><h3 style="font-size:15px">${I("pay")}الدفعات</h3></div>${PAYMENTS.filter(p=>p.s===s.n).map(p=>`<div class="li"><div class="bd"><p class="en">${p.id}</p><small>${p.d}</small></div><b>${SH(p.a)}</b>${pill(INV[p.st])}</div>`).join("")||'<p class="muted" style="font-size:13.5px">ما في فواتير مسجّلة.</p>'}</div>
  <div class="acts"><button class="btn b-p b-s" data-pay-for="${s.id}">${I("plus")}تسجيل دفعة</button><button class="btn b-o b-s" data-toast="فتح محادثة مع ${s.n} (نموذج للعرض).">${I("chat")}مراسلة</button>${s.st==="suspended"?`<button class="btn b-o b-s" data-stu-st="${s.id}|active">${I("check-c")}إعادة التفعيل</button>`:`<button class="btn b-d b-s" data-stu-st="${s.id}|suspended">${I("lock")}إيقاف الحساب</button>`}</div>`)}
document.addEventListener("click",e=>{
  const r=e.target.closest("[data-stu]");if(r){stuDrawer(r.dataset.stu);return}
  const s=e.target.closest("[data-stu-st]");if(s){const[id,st]=s.dataset.stuSt.split("|");STUDENTS.find(x=>x.id===id).st=st;stuDrawer(id);drawStudents();toast(st==="active"?"انفعّل حساب الطالب.":"انوقف حساب الطالب.");return}
  const p=e.target.closest("[data-pay-for]");if(p){const x=STUDENTS.find(y=>y.id===p.dataset.payFor);closeDw();payModal(x)}
});
function studentModal(){openModal("إضافة طالب",fld("الاسم الكامل","n","text","",{full:1,req:1})+fld("رقم الجوال","ph","tel","",{req:1,ltr:1})+fld("البريد الإلكتروني","e","email","",{ltr:1})+fld("الدورة","c","select","",{opts:COURSES.filter(c=>c.st!=="draft").map(c=>[c.id,c.t]),full:1})+fld("حالة الدفع","pay","select","due",{opts:Object.entries(PST).map(([k,v])=>[k,v[0]])}),
  d=>{STUDENTS.unshift({id:"HT-"+(24060+STUDENTS.length),n:d.n,ph:d.ph,c:d.c,p:0,pay:d.pay,st:"active",j:"20 ديسمبر 2026"});drawStudents();toast("انضاف الطالب.")},"إضافة")}

/* ---------- requests ---------- */
function drawReqs(){setCnt("requests",REQUESTS.length);
  $("#reqs").innerHTML=REQUESTS.map((r,i)=>`<div class="li ani" style="--d:${i*50}ms"><span class="av">${ini(r.n)}</span><div class="bd"><p>${r.n} <small style="font-weight:400">· ${r.when}</small></p><small>${course(r.c).t} · <span class="en">${r.ph}</span> · ${r.note}</small></div><div class="rowacts" style="gap:8px"><button class="btn b-o b-s" data-req="${i}|0">${I("x")}رفض</button><button class="btn b-p b-s" data-req="${i}|1">${I("check")}قبول</button></div></div>`).join("")||`<div class="empty">ما في طلبات جديدة. كله تمام.</div>`}
document.addEventListener("click",e=>{const b=e.target.closest("[data-req]");if(!b)return;const[i,ok]=b.dataset.req.split("|").map(Number),r=REQUESTS[i];
  if(ok)STUDENTS.unshift({id:"HT-"+(24060+STUDENTS.length),n:r.n,ph:r.ph,c:r.c,p:0,pay:"due",st:"active",j:"20 ديسمبر 2026"});
  REQUESTS.splice(i,1);drawReqs();toast(ok?`انقبل ${r.n} وانضاف للطلاب.`:`انرفض طلب ${r.n}.`)});

/* ---------- certificates ---------- */
let certN=413;
function drawCerts(){$("#certT").innerHTML=CERTS.map((c,i)=>`<tr><td><b class="en">${c.no}</b></td><td>${c.s}</td><td>${course(c.c).t}</td><td>${c.d}</td><td>${c.v?'<span class="pill ok">موثّقة</span>':'<span class="pill wr">غير صادرة</span>'}</td><td><div class="rowacts">${c.v?`<button class="ia" data-toast="تحميل الشهادة PDF (نموذج للعرض)." aria-label="تحميل">${I("download")}</button><button class="ia" data-toast="نسخ رابط التحقق (نموذج للعرض)." aria-label="رابط التحقق">${I("qr")}</button>`:`<button class="btn b-p b-s" data-issue="${i}">${I("award")}إصدار</button>`}</div></td></tr>`).join("")}
document.addEventListener("click",e=>{const b=e.target.closest("[data-issue]");if(!b)return;const c=CERTS[+b.dataset.issue];c.no="HT-C-2026-0"+(certN++);c.d="20 ديسمبر 2026";c.v=1;drawCerts();toast(`انصدرت شهادة ${c.s}.`)});
function certModal(){openModal("إصدار شهادة",fld("الطالب","s","select","",{opts:STUDENTS.map(s=>s.n),full:1})+fld("الدورة","c","select","",{opts:COURSES.map(c=>[c.id,c.t]),full:1})+fld("تاريخ الإصدار","d","date",""),d=>{CERTS.unshift({no:"HT-C-2026-0"+(certN++),s:d.s,c:d.c,d:"20 ديسمبر 2026",v:1});drawCerts();toast("انصدرت الشهادة.")},"إصدار")}

/* ---------- payments ---------- */
let pF="all";
function drawPays(){
  const sum=st=>PAYMENTS.filter(p=>p.st===st).reduce((a,p)=>a+p.a,0);
  $("#pK").innerHTML=[["pay",SH(11200),"المحصّل هالشهر",`<span class="en">+14%</span>`],["clock",SH(sum("due")),"مستحق"],["info",SH(sum("late")),"متأخر"],["doc",PAYMENTS.length,"فاتورة هالشهر"]].map(stat).join("");
  const q=$("#pQ").value.trim();
  const L=PAYMENTS.filter(p=>(pF==="all"||p.st===pF)&&(!q||p.s.includes(q)||p.id.includes(q.toUpperCase())));
  $("#pT").innerHTML=L.length?L.map(p=>`<tr><td><b class="en">${p.id}</b></td><td>${p.s}</td><td>${course(p.c).t}</td><td><b>${SH(p.a)}</b></td><td>${p.m}</td><td>${p.d}</td><td>${pill(INV[p.st])}</td><td><div class="rowacts">${p.st==="paid"?`<button class="ia" data-toast="تحميل الفاتورة (نموذج للعرض)." aria-label="الفاتورة">${I("download")}</button>`:`<button class="lnk" data-paid="${p.id}">${I("check")}تأكيد الدفع</button>`}</div></td></tr>`).join(""):`<tr><td colspan="8" class="empty">ما في فواتير بهالفلتر.</td></tr>`;
}
$("#pSt").addEventListener("click",e=>{const b=e.target.closest(".chip");if(!b)return;$$("#pSt .chip").forEach(x=>x.setAttribute("aria-pressed",x===b));pF=b.dataset.f;drawPays()});
$("#pQ").addEventListener("input",drawPays);
document.addEventListener("click",e=>{const b=e.target.closest("[data-paid]");if(!b)return;const p=PAYMENTS.find(x=>x.id===b.dataset.paid);openModal("تأكيد الدفع",`<p class="full muted">${p.s} · ${course(p.c).t} · <b style="color:var(--head)">${SH(p.a)}</b></p>`+fld("طريقة الدفع","m","select","نقدًا",{opts:["نقدًا","تحويل بنكي","بطاقة","محفظة إلكترونية"]}),d=>{p.st="paid";p.m=d.m;drawPays();toast(`انسجلت دفعة ${p.id} كمدفوعة.`)},"تأكيد")});
function payModal(s){openModal("تسجيل دفعة",fld("الطالب","s","select",s?.n,{opts:STUDENTS.map(x=>x.n),full:1})+fld("الدورة","c","select",s?.c,{opts:COURSES.map(c=>[c.id,c.t]),full:1})+fld("المبلغ (₪)","a","number",s?course(s.c).price:"",{req:1})+fld("طريقة الدفع","m","select","نقدًا",{opts:["نقدًا","تحويل بنكي","بطاقة","محفظة إلكترونية"]})+fld("ملاحظة","n","text","",{full:1}),
  d=>{PAYMENTS.unshift({id:"INV-"+(1095+PAYMENTS.length-10),s:d.s,c:d.c,a:+d.a,m:d.m,d:"20 ديسمبر 2026",st:"paid"});drawPays();toast("انسجلت الدفعة.")},"تسجيل")}

/* ---------- reports ---------- */
function drawReports(){
  const tot=REV.reduce((a,b)=>a+b,0),out=PAYMENTS.filter(p=>p.st!=="paid").reduce((a,p)=>a+p.a,0);
  $("#rK").innerHTML=[["pay",SH(tot),"إيرادات 2026"],["chart",SH(Math.round(tot/12)),"متوسط شهري"],["clock",SH(out),"مبالغ غير محصّلة"],["check-c","91%","نسبة التحصيل"]].map(stat).join("");
  areaChart($("#rChart"),MONTHS,REV,"₪");
  barChart($("#wChart"),REV_W.map(d=>d[0].replace("ال","")),REV_W.map(d=>d[1]),"₪");
  hbars($("#byC"),[...COURSES].filter(c=>c.rev).sort((a,b)=>b.rev-a.rev).slice(0,6).map(c=>[c.t,c.rev]));
  hbars($("#byCat"),CATS.map(c=>[c.t,COURSES.filter(x=>x.cat===c.id).reduce((a,x)=>a+x.rev,0)]).filter(r=>r[1]).sort((a,b)=>b[1]-a[1]));
  hbars($("#byM"),[["بطاقة",38],["تحويل بنكي",27],["نقدًا",22],["محفظة إلكترونية",13]],v=>`<span class="en">${v}%</span>`);
}

/* ---------- messages ---------- */
function drawMsgs(){setCnt("messages",MSGS.filter(m=>m.nw).length);
  $("#msgs").innerHTML=MSGS.map((m,i)=>`<div class="msg ${m.nw?"new":""}" data-msg="${i}" role="button" tabindex="0"><span class="av">${ini(m.n)}</span><div class="bd"><p>${m.n} <small>${m.w}</small></p><em>${m.s}</em><span>${m.f} · ${m.b}</span></div></div>`).join("")}
document.addEventListener("click",e=>{const b=e.target.closest("[data-msg]");if(!b)return;const m=MSGS[+b.dataset.msg];m.nw=0;drawMsgs();
  openModal(m.s,`<div class="full"><p class="muted" style="font-size:13px">${m.n} · ${m.f} · ${m.w}</p><p style="margin-top:8px;background:var(--soft);border:1px solid var(--line);border-radius:14px;padding:12px">${esc(m.b)}</p></div>`+fld("ردّك","r","textarea","",{full:1,req:1}),()=>toast("هذا نموذج للعرض، الرد ما انبعت."),"إرسال الرد")});

/* ---------- settings ---------- */
const drawAdmins=()=>{$("#admins").innerHTML=ADMINS.map(a=>`<div class="li"><span class="av" style="width:40px;height:40px;font-size:14px">${a.ini}</span><div class="bd"><p>${a.n}</p><small class="en">${a.e}</small></div><span class="pill">${a.r}</span></div>`).join("")};
document.addEventListener("submit",e=>{if(e.target.matches("[data-save]")){e.preventDefault();toast("انحفظت الإعدادات (بالمعاينة فقط).")}});

/* ---------- محتوى الموقع (محرر الأقسام) ---------- */
let SEC=clone(SECTIONS),PUB=clone(SECTIONS),selS=0,edMode="one",dirty=false;
const markDirty=()=>{if(!dirty){dirty=true;$("#pubSt").className="pill wr";$("#pubSt").textContent="في تغييرات ما انتشرت";$("#revert").hidden=false;$("#publish").disabled=false}};
const cleanState=()=>{dirty=false;$("#pubSt").className="pill ok";$("#pubSt").textContent="كل التغييرات منشورة";$("#revert").hidden=true;$("#publish").disabled=true};
const cntNote=s=>s.l?`<span class="en">${s.l.filter(x=>x.on).length}</span> ${s.lt.replace(/^.*?(روابط|صور|الدورات|التصنيفات|الأرقام|الخطوات|الأسئلة|حسابات).*$/,"$1").replace("الدورات","دورات").replace("التصنيفات","تصنيفات").replace("الأرقام","أرقام").replace("الخطوات","خطوات").replace("الأسئلة","أسئلة")}`:"";
function drawSecList(){$("#secList").innerHTML=SEC.map((s,i)=>`<div class="si ${s.on?"":"off"}" data-i="${i}" aria-current="${edMode==="one"&&i===selS}"><button class="grip" aria-label="اسحب لترتيب ${s.t}">${GRIP}</button><span class="nm">${s.t} <span class="en" style="font-weight:500;font-size:12px;color:var(--muted)">(${s.en})</span><small>${cntNote(s)}</small></span><input class="sw" type="checkbox" data-sec-on="${i}" aria-label="إظهار ${s.t}"${s.on?" checked":""}></div>`).join("");
  sortable($("#secList"),".si",idx=>{const cur=SEC[selS];reorder(SEC,idx);selS=SEC.indexOf(cur);markDirty();drawContent()})}
const imgSrc=v=>/\.png$/.test(v)?`${ASSET}/img/${v}`:`${ASSET}/img/photos/${v}-s.webp`;
function fieldHtml(s,si,[k,l,t,v,o]){const id=`f-${s.id}-${k}`,full=t==="textarea"?" full":"";
  if(t==="image")return `<div class="f${full}"><span>${l}</span><div class="fld-img"><img id="${id}" src="${imgSrc(v)}" alt="" class="${/png$/.test(v)?"":"ph"}"><span class="muted" style="font-size:12.5px">${/png$/.test(v)?"PNG":"صورة"}</span><label class="btn b-o b-s" style="cursor:pointer">${I("upload")}تغيير<input type="file" accept="image/*" hidden data-img="${id}" data-dirty></label></div></div>`;
  if(t==="select")return `<label class="f">${l}<select data-k="${si}|${k}">${COURSES.map(c=>`<option value="${c.id}"${c.id===v?" selected":""}>${c.t}</option>`).join("")}</select></label>`;
  if(t==="textarea")return `<label class="f full">${l}<textarea data-k="${si}|${k}">${esc(v)}</textarea></label>`;
  return `<label class="f">${l}<input data-k="${si}|${k}" value="${esc(v)}"${t==="link"?' dir="ltr" class="en"':""}${t==="number"?' type="number" inputmode="numeric"':""}></label>`}
function secEditor(s,si){return `<div class="card" data-sec="${si}"><div class="edh"><div><h3>${s.t} <span class="en" style="font-size:16px">(${s.en})</span></h3><p>${s.d}</p></div><input class="sw" type="checkbox" data-sec-on="${si}" aria-label="إظهار القسم"${s.on?" checked":""}></div>
  <div class="fm">${s.f.map(f=>fieldHtml(s,si,f)).join("")}</div>
  ${s.l?`<div class="ed-sub"><b>${s.lt}</b><small>اسحب لتغيير الترتيب</small></div><div class="ilist" data-sl="${si}">${s.l.map((it,ii)=>`<div class="ili ${it.on?"":"off"}" data-i="${ii}"><button class="grip" aria-label="اسحب لترتيب العنصر">${GRIP}</button>${it.img?`<img src="${ASSET}/img/photos/${it.img}-s.webp" alt="" style="width:56px;height:38px;object-fit:cover;border-radius:8px">`:""}<span class="nm">${esc(it.t)}${it.s?`<small>${esc(it.s)}</small>`:""}</span>${it.tag?`<span class="tg2">${esc(it.tag)}</span>`:""}<input class="sw" type="checkbox" data-it-on="${si}|${ii}" aria-label="إظهار ${esc(it.t)}"${it.on?" checked":""}><button class="ia" data-it-ed="${si}|${ii}" aria-label="تعديل">${I("edit")}</button><button class="ia del" data-it-del="${si}|${ii}" aria-label="حذف">${I("trash")}</button></div>`).join("")}</div><button class="addrow" data-it-add="${si}">${I("plus")}${s.la}</button>`:""}</div>`}
function drawEditor(){
  $("#editor").innerHTML=edMode==="one"?secEditor(SEC[selS],selS):`<div class="allsec">${SEC.map(secEditor).join("")}</div>`;
  $$("#editor .ilist").forEach(b=>sortable(b,".ili",idx=>{reorder(SEC[+b.dataset.sl].l,idx);markDirty();drawContent()}));
}
const drawContent=()=>{drawSecList();drawEditor()};
$("#secList").addEventListener("click",e=>{if(e.target.closest(".sw,.grip"))return;const it=e.target.closest(".si");if(!it)return;selS=+it.dataset.i;if(edMode!=="one"){edMode="one";$$("#edMode button").forEach(b=>b.setAttribute("aria-pressed",b.dataset.m==="one"))}drawContent();if(innerWidth<1180)$("#editor").scrollIntoView({behavior:"smooth",block:"start"})});
$("#edMode").addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;edMode=b.dataset.m;$$("#edMode button").forEach(x=>x.setAttribute("aria-pressed",x===b));drawContent()});
$("#v-content").addEventListener("change",e=>{const t=e.target;
  if(t.dataset.secOn){SEC[+t.dataset.secOn].on=t.checked?1:0;markDirty();drawContent();toast(t.checked?"القسم صار ظاهر (بعد النشر).":"القسم صار مخفي (بعد النشر).")}
  else if(t.dataset.itOn){const[a,b]=t.dataset.itOn.split("|").map(Number);SEC[a].l[b].on=t.checked?1:0;markDirty();drawContent()}
  else if(t.dataset.k){const[a,k]=t.dataset.k.split("|");SEC[+a].f.find(f=>f[0]===k)[3]=t.value;markDirty()}
  else if("dirty" in t.dataset)markDirty()});
$("#v-content").addEventListener("input",e=>{if(e.target.dataset.k)markDirty()});
$("#v-content").addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;const D=b.dataset;
  const itemForm=(s,it={})=>fld(s.img?"وصف الصورة":"العنوان","t","text",it.t||"",{full:1,req:1})+(s.img?fld("الصورة","file","file","",{full:1,accept:"image/*"}):"")+(s.l.some(x=>"s" in x)?fld("الوصف","s","textarea",it.s||"",{full:1}):"")+(s.l.some(x=>"tag" in x)?fld("الرابط","tag","text",it.tag||"",{full:1,ltr:1}):"");
  if(D.itAdd){const s=SEC[+D.itAdd];openModal(s.la,itemForm(s),d=>{s.l.push({t:d.t,...(d.s!=null?{s:d.s}:{}),...(d.tag!=null?{tag:d.tag}:{}),...(s.img?{img:"0"+(1+s.l.length%9)}:{}),on:1});markDirty();drawContent()},"إضافة")}
  else if(D.itEd){const[a,i]=D.itEd.split("|").map(Number),s=SEC[a],it=s.l[i];openModal("تعديل",itemForm(s,it),d=>{it.t=d.t;if(d.s!=null)it.s=d.s;if(d.tag!=null)it.tag=d.tag;markDirty();drawContent()})}
  else if(D.itDel){const[a,i]=D.itDel.split("|").map(Number);confirmDel(SEC[a].l[i].t,()=>{SEC[a].l.splice(i,1);markDirty();drawContent()})}
});
$("#publish").addEventListener("click",()=>{PUB=clone(SEC);const d=new Date();$("#pubWhen").textContent=`آخر نشر: اليوم ${d.toLocaleTimeString("ar-EG-u-nu-latn",{hour:"numeric",minute:"2-digit"})} بواسطة حسن الطهراوي`;cleanState();toast("انتشرت التغييرات على الموقع (بالمعاينة فقط).")});
$("#revert").addEventListener("click",()=>{SEC=clone(PUB);selS=Math.min(selS,SEC.length-1);cleanState();drawContent();toast("رجعنا لآخر نسخة منشورة.")});

/* ---------- notifications, search, theme, sidebar ---------- */
$("#notes").innerHTML=NOTES.map(n=>`<a href="#${n[3]}"><span class="ico" style="flex:none;width:38px;height:38px;border-radius:12px;display:grid;place-items:center;background:var(--chip);color:var(--acc)">${I(n[0])}</span><span><p>${n[1]}</p><small>${n[2]}</small></span></a>`).join("");
$("#bell").addEventListener("click",e=>{e.stopPropagation();const p=$("#pop");p.classList.toggle("open");$("#bell").setAttribute("aria-expanded",p.classList.contains("open"))});
document.addEventListener("click",e=>{if(!e.target.closest("#pop,#bell"))$("#pop").classList.remove("open")});
$("#readall").addEventListener("click",()=>{$("#bell .dt")?.remove();$("#pop").classList.remove("open");toast("تم تعليم الإشعارات كمقروءة.")});
$("#q").addEventListener("keydown",e=>{if(e.key!=="Enter")return;const q=e.target.value.trim();if(!q)return;
  if(/^inv/i.test(q)||PAYMENTS.some(p=>p.id.includes(q.toUpperCase()))){$("#pQ").value=q;location.hash="payments"}
  else if(STUDENTS.some(s=>s.n.includes(q)||s.id.includes(q.toUpperCase()))){$("#sQ").value=q;location.hash="students"}
  else{$("#cQ").value=q;location.hash="courses"}
  refresh();});
$("#theme").addEventListener("click",()=>{const r=document.documentElement,d=r.dataset.theme==="dark"||(!r.dataset.theme&&matchMedia("(prefers-color-scheme: dark)").matches);r.dataset.theme=d?"light":"dark";$("#theme use").setAttribute("href",d?"#i-moon":"#i-sun");setTimeout(refresh,50)});
const sb=$("#sb"),sc=$("#scrim");
function closeSb(){sb.classList.remove("open");sc.classList.remove("on")}
$("#burger").addEventListener("click",()=>{sb.classList.add("open");sc.classList.add("on")});
$("#sbx").addEventListener("click",closeSb);sc.addEventListener("click",closeSb);
addEventListener("keydown",e=>{if(e.key==="Escape"){closeSb();closeModal();closeDw();$("#pop").classList.remove("open")}});
addEventListener("scroll",()=>$("#tb").classList.toggle("scr",scrollY>8),{passive:true});
const hr=new Date().getHours();$("#greet").textContent=(hr<12?"صباح الخير":"مساء الخير")+"، حسن";

/* ---------- animations ---------- */
function anim(){requestAnimationFrame(()=>requestAnimationFrame(()=>{$$(".view.on [data-w]").forEach(i=>i.style.width=i.dataset.w+"%")}))}

/* الجداول على الجوال: كل خانة بتاخد اسم عمودها (data-l) عشان تنعرض كبطاقات */
new MutationObserver(()=>{for(const c of document.querySelectorAll('.stack td:not([data-l])')){let i=0,p=c;while(p=p.previousElementSibling)i+=p.colSpan;c.dataset.l=c.closest('table').rows[0].cells[i]?.textContent||''}}).observe(document,{childList:true,subtree:true});

/* ---------- routing ---------- */
const ids=VIEWS.map(v=>v[0]);
let curView="";
function refresh(){({overview:drawOverview,courses:drawCourses,categories:drawCats,content:drawContent,trainers:drawTrainers,students:()=>{fillCourseSel();drawStudents()},requests:drawReqs,certificates:drawCerts,payments:drawPays,reports:drawReports,messages:drawMsgs,settings:drawAdmins}[curView]||(()=>{}))();anim()}
function show(){
  const h=decodeURIComponent(location.hash.slice(1));let v=ids.includes(h)?h:"overview",nav=v;
  if(h.startsWith("course-")){v="course";nav="courses"}
  const changed=v!==curView;curView=v;
  $$(".view").forEach(s=>s.classList.toggle("on",s.id==="v-"+v));
  $$(".sb nav a").forEach(a=>{if(a.dataset.v===nav)a.setAttribute("aria-current","page");else a.removeAttribute("aria-current")});
  if(v==="course"){if(changed)cTab="info";openCourse(h.slice(7));$("#vtitle").textContent="إدارة الدورة"}
  else{const vv=VIEWS.find(x=>x[0]===v);$("#vtitle").textContent=vv[3]===1?"لوحة الإدارة":GROUPS[vv[3]];refresh()}
  closeSb();closeDw();window.scrollTo({top:0});anim();
}
addEventListener("hashchange",show);
let rz;addEventListener("resize",()=>{clearTimeout(rz);rz=setTimeout(()=>{if(["overview","reports"].includes(curView))refresh()},200)});
setCnt("requests",REQUESTS.length);setCnt("messages",MSGS.filter(m=>m.nw).length);
show();
