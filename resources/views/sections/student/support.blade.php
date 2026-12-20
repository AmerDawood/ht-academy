{{-- الدعم --}}
<section class="view" id="v-support">
  <div class="g">
    <div class="card s7">
      <div class="ch"><h3><x-icon name="send" />أرسل سؤالك</h3></div>
      <form class="fm" id="supForm">
        <label class="f">الموضوع<select id="supTopic"><option>سؤال عن درس</option><option>الجدول والمواعيد</option><option>الشهادات</option><option>المدفوعات</option><option>مشكلة تقنية</option></select></label>
        <label class="f">الدورة<select id="supCourse"></select></label>
        <label class="f full">رسالتك<textarea id="supMsg" placeholder="اكتب سؤالك هون، وبنرد عليك خلال يوم عمل."></textarea></label>
        <div class="full"><button class="btn b-p" type="submit"><x-icon name="send" />إرسال</button></div>
      </form>
    </div>
    <div class="s5" style="display:flex;flex-direction:column;gap:18px">
      <div class="card" style="--d:80ms"><div class="ch"><h3><x-icon name="users" />مدرّبيك</h3></div><div class="lst" id="trainers"></div></div>
      <div class="card" style="--d:140ms"><div class="ch"><h3><x-icon name="chat" />طلباتك السابقة</h3></div><div class="lst" id="tickets"></div></div>
    </div>
  </div>
</section>
