{{-- نافذة التقديم على دورة من اللوحة (بتنعبى من زر «قدّم الآن») --}}
<div class="mdl" id="applyMdl" role="dialog" aria-modal="true" aria-labelledby="apT" hidden>
  <div class="mdl-bx">
    <button class="ibtn mdl-x" type="button" data-close aria-label="إغلاق"><x-icon name="x" /></button>
    <img id="apImg" src="" alt="">
    <div class="mdl-bd">
      <span class="pill">طلب تسجيل</span>
      <h3 id="apT"></h3>
      <p class="muted" id="apMeta"></p>
      <div class="ap-row"><span>الرسوم</span><b id="apPrice"></b></div>
      <p class="ap-who">الطلب بيتسجّل باسم <b>{{ auth()->user()->name }}</b> ورقم <b class="en">{{ auth()->user()->phone }}</b>. تقدر تعدّلهم من الإعدادات.</p>
      <form id="applyForm">
        <input type="hidden" name="course">
        <label class="f">ملاحظة للإدارة (اختياري)<textarea name="note" rows="3" placeholder="مثلًا: مؤهلك، أو الوقت اللي بيناسبك"></textarea></label>
        <div class="ap-acts"><button class="btn b-p" type="submit" id="apBtn"><x-icon name="send" />قدّم طلبي</button><a class="lnk" id="apUrl" href="#" target="_blank">تفاصيل الدورة</a></div>
      </form>
      <p class="muted" style="font-size:12.5px;margin-top:10px">بعد ما تقدّم، الإدارة بتراجع طلبك وبتتواصل معك بخصوص الرسوم والموعد.</p>
    </div>
  </div>
</div>
