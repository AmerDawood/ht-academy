{{-- صفحة إدارة دورة واحدة: المعلومات، الدروس، المهام، الملفات، الطلاب.
     نفس الصفحة بلوحة المدرّب (role=trainer): تبويب المعلومات فيه وصف الدورة فقط، والباقي (الاسم، السعر، النشر، الصورة) للإدارة --}}
@php $tr = ($role ?? 'admin') === 'trainer'; @endphp
<section class="view" id="v-course">
  <a class="back" href="#courses"><x-icon name="arrow-l" />{{ $tr ? __('كل دوراتي') : __('كل الدورات') }}</a>
  <div class="card chead" id="ceHead"></div>
  <div class="ctabs" id="ceTabs" role="tablist">
    <button aria-pressed="true" data-t="info"><x-icon name="info" />{{ __('المعلومات') }}</button>
    <button aria-pressed="false" data-t="curr"><x-icon name="book" />{{ __('الخطوات') }} <span class="cnt en" id="nLes"></span></button>
    <button aria-pressed="false" data-t="tasks"><x-icon name="check-c" />{{ __('المهام') }} <span class="cnt en" id="nTask"></span></button>
    <button aria-pressed="false" data-t="files"><x-icon name="doc" />{{ __('الملفات') }} <span class="cnt en" id="nFile"></span></button>
    <button aria-pressed="false" data-t="stu"><x-icon name="users" />{{ __('الطلاب') }} <span class="cnt en" id="nStu"></span></button>
  </div>

@if ($tr)
  <div class="cpane on" id="p-info">
    <div class="g">
      <form class="card s8 fm" id="ceForm">
        <p class="full muted lhint">{{ __('هذا الكلام بيظهر للطلاب والزوار بصفحة الدورة بالموقع. اكتب بلغة بسيطة شو الدورة وشو رح يتعلّم الطالب.') }}</p>
        <label class="f full">{{ __('وصف الدورة') }}<textarea name="d" rows="5"></textarea></label>
        <label class="f full">{{ __('ماذا سيتعلّم الطالب (سطر لكل نقطة)') }}<textarea name="learn" rows="5"></textarea></label>
        <label class="f full">{{ __('لمين الدورة (سطر لكل نقطة)') }}<textarea name="who" rows="3"></textarea></label>
        <label class="f full">{{ __('المتطلبات قبل الدورة') }}<textarea name="req" rows="3"></textarea></label>
        <div class="full" style="display:flex;gap:10px;justify-content:flex-end"><button class="btn b-p" type="submit"><x-icon name="check" />{{ __('حفظ التغييرات') }}</button></div>
      </form>
      <div class="s4" style="display:flex;flex-direction:column;gap:18px">
        <div class="card">
          <div class="ch"><h3><x-icon name="info" />{{ __('تفاصيل الدورة') }}</h3></div>
          <dl class="dl" id="ceFacts"></dl>
          <p class="muted lhint" style="margin-top:12px">{{ __('الاسم والسعر والنشر وصورة الدورة بتعدّلها إدارة الأكاديمية. لو بدك تغيير فيها تواصل معهم.') }}</p>
        </div>
        <div class="card tguide">
          <div class="ch"><h3><x-icon name="star" />{{ __('من وين أبدأ؟') }}</h3></div>
          <ol>
            <li><b>{{ __('الخطوات') }}</b> {{ __('أضف وحدة، وجوّاها دروس: فيديو، درس مكتوب، جلسة مع المدرّب، أو ملف.') }}</li>
            <li><b>{{ __('المهام') }}</b> {{ __('أضف واجب أو اختبار، وحط مكانه بعد الدرس المناسب.') }}</li>
            <li><b>{{ __('الطلاب') }}</b> {{ __('تابع إنجاز كل طالب وصحّح تسليماته.') }}</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

@else
  <div class="cpane on" id="p-info">
    <div class="g">
      <form class="card s8 fm" id="ceForm">
        <label class="f full">{{ __('اسم الدورة') }}<input name="t" required></label>
        <label class="f">{{ __('التصنيف') }}<select name="cat" id="ceCat"></select></label>
        <label class="f">{{ __('المدرّب') }}<select name="tr" id="ceTr"></select></label>
        <label class="f">{{ __('المستوى') }}<select name="lvl"><option value="مبتدئ">{{ __('مبتدئ') }}</option><option value="متوسط">{{ __('متوسط') }}</option><option value="متقدم">{{ __('متقدم') }}</option></select></label>
        <label class="f">{{ __('طريقة التدريب') }}<select name="mode"><option value="حضوري">{{ __('حضوري') }}</option><option value="أونلاين">{{ __('أونلاين') }}</option><option value="مدمج">{{ __('مدمج') }}</option></select></label>
        <label class="f">{{ __('عدد الساعات') }}<input name="hours" type="number" min="1" inputmode="numeric"></label>
        <label class="f">{{ __('السعر (₪)') }}<input name="price" type="number" min="0" inputmode="numeric"></label>
        <label class="f full">{{ __('وصف الدورة') }}<textarea name="d">{{ __('دورة عملية بإشراف مدربين مختصين، تجمع بين الشرح النظري والتطبيق في مختبر المهارات.') }}</textarea></label>
        <label class="f full">{{ __('ماذا سيتعلّم الطالب (سطر لكل نقطة)') }}<textarea name="learn">{{ __('مهارات عملية قابلة للتطبيق
التعامل الآمن مع الحالات
العمل ضمن فريق صحي') }}</textarea></label>
        <div class="full" style="display:flex;gap:10px;justify-content:flex-end"><button class="btn b-p" type="submit"><x-icon name="check" />{{ __('حفظ التغييرات') }}</button></div>
      </form>
      <div class="s4" style="display:flex;flex-direction:column;gap:18px">
        <div class="card">
          <div class="ch"><h3><x-icon name="eye" />{{ __('النشر') }}</h3></div>
          <div class="tg"><div><p>{{ __('منشورة على الموقع') }}</p><small>{{ __('تظهر بصفحة الدورات') }}</small></div><input class="sw" type="checkbox" id="cePub" aria-label="{{ __('منشورة') }}"></div>
          <div class="tg"><div><p>{{ __('التسجيل مفتوح') }}</p><small>{{ __('يقدر الطلاب يسجلوا') }}</small></div><input class="sw" type="checkbox" id="ceOpen" aria-label="{{ __('التسجيل مفتوح') }}" checked></div>
          <div class="tg"><div><p>{{ __('دورة مميّزة') }}</p><small>{{ __('تظهر بقسم «الأكثر طلبًا»') }}</small></div><input class="sw" type="checkbox" id="ceHot" aria-label="{{ __('مميّزة') }}"></div>
        </div>
        <div class="card">
          <div class="ch"><h3><x-icon name="image" />{{ __('صورة الدورة') }}</h3></div>
          <input type="file" accept="image/*" id="ceImgIn" data-img="ceImg" data-up data-up-big data-up-instant data-up-kind="image" data-up-max="5" data-up-hint="{{ __('JPG أو PNG أو WebP، حتى 5 ميغا') }}">
        </div>
      </div>
    </div>
  </div>

@endif
  <div class="cpane" id="p-curr">
    <div class="ph" style="margin-bottom:12px"><div><p style="padding:0">{{ __('رتّب الوحدات وخطواتها (دروس ومهام) بالسحب، والطالب بيشوفها بنفس الترتيب. الدرس المجاني بيظهر كمعاينة للزوار.') }}</p></div>
      <div class="acts"><button class="btn b-o" data-act="add-module"><x-icon name="plus" />{{ __('وحدة جديدة') }}</button><button class="btn b-p" data-act="add-lesson"><x-icon name="plus" />{{ __('درس جديد') }}</button></div></div>
    <div id="curr"></div>
  </div>

  <div class="cpane" id="p-tasks">
    <div class="ph" style="margin-bottom:12px"><div><p style="padding:0">{{ __('المهام والواجبات اللي بيسلّمها الطلاب، مع موعد التسليم والعلامة.') }}</p></div>
      <div class="acts"><button class="btn b-p" data-act="add-task"><x-icon name="plus" />{{ __('إضافة مهمة') }}</button></div></div>
    <div id="tasks"></div>
  </div>

  <div class="cpane" id="p-files">
    <label class="drop" id="drop"><x-icon name="upload" /><b>{{ __('اسحب الملفات هنا أو اضغط للرفع') }}</b><small>{{ __('PDF، عروض، فيديو، صور، حتى 200 MB للملف') }}</small><input type="file" multiple id="fileIn"></label>
    <div class="files" id="files"></div>
  </div>

  <div class="cpane" id="p-stu">
    @if ($tr)
    <div class="card"><div class="tw"><table class="stack"><thead><tr><th>{{ __('الطالب') }}</th><th>{{ __('الإنجاز') }}</th><th>{{ __('المهام المسلّمة') }}</th><th>{{ __('آخر نشاط') }}</th><th>{{ __('الحالة') }}</th></tr></thead><tbody id="ceStu"></tbody></table></div></div>
    @else
    <div class="card"><div class="tw"><table class="stack"><thead><tr><th>{{ __('الطالب') }}</th><th>{{ __('الإنجاز') }}</th><th>{{ __('الدفع') }}</th><th>{{ __('الحالة') }}</th></tr></thead><tbody id="ceStu"></tbody></table></div></div>
    @endif
  </div>
</section>
