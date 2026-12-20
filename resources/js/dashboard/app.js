/*
 * لوحة الطالب: التنقل بين الأقسام (#overview, #courses ...)، القائمة، الإشعارات، والرسوم البيانية.
 * الأقسام نفسها في resources/views/sections/student.
 */
import { VIEWS, C, STATS, ACT, DAYS, EV, TYP, RES, UPX, ANN, MAT, ATT, ATTL, CERT, PAYK, PAY, TRN, TCK, NOTES } from './data.js';

const ASSET = ((window.HTA && window.HTA.asset) || '/assets').replace(/\/$/, '');
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
const I=n=>`<svg class="ic"><use href="#i-${n}"/></svg>`;
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

/* nav */
const nav=g=>VIEWS.filter(v=>v[3]===g).map(v=>`<a href="#${v[0]}" data-v="${v[0]}">${I(v[2])}<span>${v[1]}</span>${v[4]?`<span class="cnt en">${v[4]}</span>`:""}</a>`).join("");
$("#nav1").innerHTML=nav(1);$("#nav2").innerHTML=nav(2);

/* overview */
$("#stats").innerHTML=STATS.map((s,i)=>`<div class="card stat s3" style="--d:${60+i*60}ms"><div class="top"><span class="ico">${I(s[0])}</span><span class="tr">${s[3]}</span></div><div class="v">${s[1]}</div><div class="l">${s[2]}</div></div>`).join("");
$("#ovCourses").innerHTML=C.filter(c=>c.st==="on").map(c=>`<div class="cr"><img src="${ASSET}/img/photos/${c.img}-s.webp" alt=""><div><h4>${c.t}</h4><small>${c.next}</small><div class="pg"><div class="bar"><i data-w="${c.p}"></i></div><b class="en">${c.p}%</b></div></div><a class="btn b-p b-s" href="#courses">${I("play")}متابعة</a></div>`).join("");
const mx=Math.max(...ACT.map(a=>a[1]));
$("#act").innerHTML=ACT.map(a=>`<div class="${a[1]===mx?"hi":""}"><em class="en">${a[1]||""}</em><i data-h="${a[1]/mx*100}"></i><small>${a[0]}</small></div>`).join("");

/* courses */
const drawC=f=>{$("#cGrid").innerHTML=C.filter(c=>f==="all"||c.st===f).map((c,i)=>`<article class="card cc" style="--d:${i*70}ms"><div class="im"><img src="${ASSET}/img/photos/${c.img}-s.webp" alt=""><span class="pill">${c.cat}</span></div><div class="bd"><h4>${c.t}</h4><div class="meta"><span>${I("user")}${c.tr}</span><span>${I("book")}${c.les}</span></div><div class="pg"><span>${c.p===100?"مكتملة":"نسبة الإنجاز"}</span><b>${c.p}%</b></div><div class="bar"><i data-w="${c.p}"></i></div><div class="ft"><small class="muted">${c.next}</small>${c.p===100?`<a class="btn b-o b-s" href="#certificates">${I("award")}الشهادة</a>`:`<button class="btn b-p b-s" data-toast="فتح الدرس التالي (نموذج للعرض).">${I("play")}متابعة</button>`}</div></div></article>`).join("");anim();};
$("#cFilter").addEventListener("click",e=>{const b=e.target.closest(".chip");if(!b)return;$$("#cFilter .chip").forEach(x=>x.setAttribute("aria-pressed",x===b));drawC(b.dataset.f)});
drawC("all");

/* schedule */
$("#week").innerHTML=DAYS.map(d=>`<button class="day" aria-pressed="${d[1]===20}" data-d="${d[1]}"><small>${d[0]}</small><b>${d[1]}</b>${EV[d[1]].length?'<span class="n"></span>':""}</button>`).join("");
const drawD=d=>{const L=EV[d];$("#tl").innerHTML=L.length?L.map(e=>`<div class="ev ${TYP[e[2]][0]} ani"><div class="t">${e[0]}<small>حتى ${e[1]}</small></div><div><h4>${e[3]}</h4><div class="meta"><span>${I("layers")}${e[4]}</span><span>${I("map-pin")}${e[5]}</span></div></div><span class="${TYP[e[2]][1]}">${e[2]}</span></div>`).join(""):`<div class="empty">ما عندك جلسات هاليوم. يوم مراجعة.</div>`};
$("#week").addEventListener("click",e=>{const b=e.target.closest(".day");if(!b)return;$$(".day").forEach(x=>x.setAttribute("aria-pressed",x===b));drawD(+b.dataset.d)});
drawD(20);

/* materials */
const MC=[["all","كل الدورات"],...C.filter(c=>c.st==="on").map(c=>[c.id,c.t])];
$("#mFilter").innerHTML=MC.map((m,i)=>`<button class="chip" aria-pressed="${i===0}" data-f="${m[0]}">${m[1]}</button>`).join("");
const drawM=f=>{const L=MAT.filter(m=>f==="all"||m[3]===f);$("#mCount").textContent=L.length+" ملفات";$("#mList").innerHTML=L.map(m=>`<div class="li ani"><span class="ico">${I(m[0]==="video"?"play":"doc")}</span><div class="bd"><p>${m[1]}</p><small>${m[2]} · ${C.find(c=>c.id===m[3]).t}</small></div><button class="btn b-o b-s" data-toast="${m[0]==="video"?"تشغيل الفيديو":"تحميل الملف"} (نموذج للعرض).">${I(m[0]==="video"?"play":"download")}${m[0]==="video"?"مشاهدة":"تحميل"}</button></div>`).join("")};
$("#mFilter").addEventListener("click",e=>{const b=e.target.closest(".chip");if(!b)return;$$("#mFilter .chip").forEach(x=>x.setAttribute("aria-pressed",x===b));drawM(b.dataset.f)});
drawM("all");

/* exams */
$("#exUp").innerHTML=UPX.map((x,i)=>`<div class="card s6" style="--d:${i*80}ms"><div class="ch"><h3>${I("quiz")}${x[0]}</h3><span class="pill wr">قادم</span></div><p class="muted" style="font-size:14px">${x[1]}</p><div class="meta" style="margin:10px 0 14px"><span>${I("calendar")}${x[2]}</span><span>${I("clock")}${x[3]}</span><span>${I("map-pin")}${x[4]}</span></div><button class="btn b-o b-s" data-toast="مراجعة المادة (نموذج للعرض).">${I("book")}راجع المادة</button></div>`).join("");
$("#exT").innerHTML=RES.map(r=>`<tr><td><b>${r[0]}</b></td><td>${r[1]}</td><td>${r[2]}</td><td>${r[3]?`<div class="mini"><div class="bar"><i data-w="${r[3]}"></i></div><b class="en">${r[3]}%</b></div>`:"—"}</td><td><span class="pill ${r[4]==="ناجح"?"ok":"wr"}">${r[4]}</span></td></tr>`).join("");

/* attendance */
$("#attC").innerHTML=ATT.map(a=>`<div class="li"><div class="bd"><p>${a[0]}</p><div style="display:flex;align-items:center;gap:10px;margin-top:6px"><div class="bar" style="flex:1"><i data-w="${a[1]}"></i></div><b class="en" style="font-size:13px;color:var(--head)">${a[1]}%</b></div><small>${a[2]} جلسة</small></div></div>`).join("");
const AS={"حاضر":"ok","متأخر":"wr","غائب بعذر":"nv"};
$("#attT").innerHTML=ATTL.map(a=>`<tr><td><b>${a[0]}</b></td><td>${a[1]}</td><td>${a[2]}</td><td>${a[3]}</td><td><span class="pill ${AS[a[4]]}">${a[4]}</span></td></tr>`).join("");

/* certificates */
$("#certs").innerHTML=CERT.map((c,i)=>`<article class="card cert ${c[3]?"":"lock"}" style="--d:${i*80}ms"><div class="pv"><img src="${ASSET}/img/mark-color.png" alt=""><small>شهادة إتمام دورة</small><h5>${c[0]}</h5><small>تشهد الأكاديمية بأن أحمد خالد أتمّ الدورة بنجاح</small><span class="sg">توقيع المدير</span><span class="q"></span></div><div class="bd"><div style="display:flex;justify-content:space-between;gap:8px;align-items:center"><b style="color:var(--head)">${c[0]}</b>${c[3]?'<span class="pill ok">موثّقة</span>':'<span class="pill nv">قيد الإنجاز</span>'}</div><small class="muted">${c[1]}${c[2]?` · رقم الشهادة <span class="en" style="white-space:nowrap">${c[2]}</span>`:""}</small>${c[3]?`<div class="ft"><button class="btn b-p b-s" data-toast="تحميل الشهادة (نموذج للعرض).">${I("download")}تحميل</button><button class="btn b-o b-s" data-toast="انسخ رابط التحقق وشاركه (نموذج للعرض).">${I("qr")}رابط التحقق</button></div>`:`<div class="bar"><i data-w="82"></i></div>`}</div></article>`).join("");

/* payments */
$("#payK").innerHTML=PAYK.map((s,i)=>`<div class="card stat s3" style="--d:${i*60}ms"><div class="top"><span class="ico">${I(s[0])}</span></div><div class="v">${s[1]}</div><div class="l">${s[2]}</div></div>`).join("");
const PS={"مدفوعة":"ok","مستحقة":"wr","قادمة":"nv"};
$("#payT").innerHTML=PAY.map(p=>`<tr><td><b>${p[0]}</b></td><td>${p[1]}</td><td>${p[2]}</td><td><b>${p[3]}</b></td><td><span class="pill ${PS[p[4]]}">${p[4]}</span></td><td>${p[4]==="مدفوعة"?`<button class="lnk" data-toast="تحميل الفاتورة (نموذج للعرض).">${I("download")}الفاتورة</button>`:""}</td></tr>`).join("");

/* support */
$("#supCourse").innerHTML=C.map(c=>`<option>${c.t}</option>`).join("");
$("#trainers").innerHTML=TRN.map(t=>`<div class="li"><span class="av" style="width:40px;height:40px;font-size:14px">${t[0]}</span><div class="bd"><p>${t[1]}</p><small>${t[2]}</small></div><button class="btn b-o b-s" data-toast="فتح المحادثة مع ${t[1]} (نموذج للعرض).">${I("chat")}راسل</button></div>`).join("");
$("#tickets").innerHTML=TCK.map(t=>`<div class="li"><span class="ico">${I("chat")}</span><div class="bd"><p>${t[0]}</p><small>${t[1]}</small></div><span class="pill ${t[2]}">${t[3]}</span></div>`).join("");

/* notifications */
$("#notes").innerHTML=NOTES.map(n=>`<a href="#overview"><span class="ico" style="flex:none;width:38px;height:38px;border-radius:12px;display:grid;place-items:center;background:var(--chip);color:var(--acc)">${I(n[0])}</span><span><p>${n[1]}</p><small>${n[2]}</small></span></a>`).join("");

/* toast */
const toast=m=>{const t=$("#toast");t.querySelector("span").textContent=m;t.classList.add("on");clearTimeout(t._t);t._t=setTimeout(()=>t.classList.remove("on"),2600)};
document.addEventListener("click",e=>{const b=e.target.closest("[data-toast]");if(b)toast(b.dataset.toast)});
$("#supForm").addEventListener("submit",e=>{e.preventDefault();toast("هذا نموذج للعرض، الرسالة ما انبعتت.");});
$("#setForm").addEventListener("submit",e=>{e.preventDefault();toast("هذا نموذج للعرض، التغييرات ما انحفظت.");});

/* animations: bars, rings, chart */
function anim(){requestAnimationFrame(()=>requestAnimationFrame(()=>{
  $$(".view.on [data-w]").forEach(i=>i.style.width=i.dataset.w+"%");
  $$(".view.on [data-h]").forEach(i=>i.style.height=i.dataset.h+"%");
  $$(".view.on .ring").forEach(r=>r.querySelector(".vl").style.strokeDashoffset=377*(1-r.dataset.p/100));
}))}

/* routing */
const ids=VIEWS.map(v=>v[0]);
function show(){
  const h=location.hash.slice(1),v=ids.includes(h)?h:"overview";
  $$(".view").forEach(s=>s.classList.toggle("on",s.id==="v-"+v));
  $$(".sb nav a").forEach(a=>{if(a.dataset.v===v)a.setAttribute("aria-current","page");else a.removeAttribute("aria-current")});
  $("#vtitle").textContent=VIEWS.find(x=>x[0]===v)[1];
  $$(".view:not(.on) [data-w]").forEach(i=>i.style.width=0);
  $$(".view:not(.on) [data-h]").forEach(i=>i.style.height=0);
  $$(".view:not(.on) .ring .vl").forEach(c=>c.style.strokeDashoffset=377);
  closeSb();window.scrollTo({top:0});anim();
}
addEventListener("hashchange",show);

/* greeting */
const hr=new Date().getHours();
$("#greet").textContent=(hr<12?"صباح الخير":"مساء الخير")+($("#greet").dataset.name?"، "+$("#greet").dataset.name:"");

/* sidebar drawer */
const sb=$("#sb"),sc=$("#scrim");
function closeSb(){sb.classList.remove("open");sc.classList.remove("on")}
$("#burger").addEventListener("click",()=>{sb.classList.add("open");sc.classList.add("on")});
$("#sbx").addEventListener("click",closeSb);sc.addEventListener("click",closeSb);
addEventListener("keydown",e=>{if(e.key==="Escape"){closeSb();$("#pop").classList.remove("open")}});

/* notifications popover */
$("#bell").addEventListener("click",e=>{e.stopPropagation();const p=$("#pop");p.classList.toggle("open");$("#bell").setAttribute("aria-expanded",p.classList.contains("open"))});
document.addEventListener("click",e=>{if(!e.target.closest("#pop,#bell"))$("#pop").classList.remove("open")});
$("#readall").addEventListener("click",()=>{$("#bell .dt")?.remove();$("#pop").classList.remove("open");toast("تم تعليم الإشعارات كمقروءة.")});

/* search: jump to courses/materials */
$("#q").addEventListener("keydown",e=>{if(e.key!=="Enter")return;const q=e.target.value.trim();if(!q)return;const hit=MAT.find(m=>m[1].includes(q))?"materials":"courses";location.hash=hit;toast(`نتائج البحث عن «${q}» (نموذج للعرض).`)});

/* topbar border on scroll */
addEventListener("scroll",()=>$("#tb").classList.toggle("scr",scrollY>8),{passive:true});


show();
