{{-- نافذة التقديم على دورة من اللوحة (بتنعبى من زر «قدّم الآن») --}}
<div class="mdl" id="applyMdl" role="dialog" aria-modal="true" aria-labelledby="apT" hidden>
  <div class="mdl-bx">
    <button class="ibtn mdl-x" type="button" data-close aria-label="{{ __('إغلاق') }}"><x-icon name="x" /></button>
    <img id="apImg" src="" alt="">
    <div class="mdl-bd">
      <span class="pill">{{ __('طلب تسجيل') }}</span>
      <h3 id="apT"></h3>
      <p class="muted" id="apMeta"></p>
      <div class="ap-row"><span>{{ __('الرسوم') }}</span><b id="apPrice"></b></div>
      <p class="ap-who">{{ __('الطلب بيتسجّل باسم') }} <b>{{ auth()->user()->name }}</b> {{ __('ورقم') }} <b class="en">{{ auth()->user()->phone }}</b>{{ __('. تقدر تعدّلهم من الإعدادات.') }}</p>
      <form id="applyForm">
        <input type="hidden" name="course">
        <div class="ap-pay"><b><x-icon name="pay" />{{ __('ادفع الرسوم وارفع الإشعار') }}</b><p>{{ \App\Support\SiteContent::academy()['payment'] }}</p></div>
        <input type="file" id="apRcpt" name="receipt" accept="image/*,application/pdf" data-up data-up-max="10" data-up-hint="{{ __('صورة إشعار الدفع أو PDF، حتى 10 ميغا. الطلب ما بينقبل بدونه.') }}">
        <span class="er" data-e="receipt"></span>
        <label class="f">{{ __('ملاحظة للإدارة (اختياري)') }}<textarea name="note" rows="2" placeholder="{{ __('مثلًا: مؤهلك، أو الوقت اللي بيناسبك') }}"></textarea></label>
        <div class="ap-acts"><button class="btn b-p" type="submit" id="apBtn"><x-icon name="send" />{{ __('قدّم طلبي') }}</button><a class="lnk" id="apUrl" href="#" target="_blank">{{ __('تفاصيل الدورة') }}</a></div>
      </form>
      <p class="muted" style="font-size:12.5px;margin-top:10px">{{ __('بعد ما تقدّم، الإدارة بتراجع الإشعار، وأول ما ينقبل طلبك بتفتحلك الدورة هون.') }}</p>
    </div>
  </div>
</div>
