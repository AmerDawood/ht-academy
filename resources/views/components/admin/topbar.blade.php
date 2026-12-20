{{-- الشريط العلوي: العنوان، البحث، الوضع الليلي، الإشعارات، الحساب --}}
@php $admin = auth('admin')->user(); @endphp
<header class="tb" id="tb">
    <button class="ibtn burger" id="burger" aria-label="فتح القائمة"><x-icon name="menu" /></button>
    <div class="ttl"><small id="greet">مساء الخير، حسن</small><h1 id="vtitle">نظرة عامة</h1></div>
    <label class="srch" for="q"><x-icon name="search" /><input id="q" type="search" placeholder="ابحث عن طالب أو دورة أو فاتورة" autocomplete="off"></label>
    <div class="acts" style="display:flex;gap:10px;align-items:center">
      <button class="ibtn" id="theme" aria-label="الوضع الليلي"><x-icon name="moon" /></button>
      <button class="ibtn" id="bell" aria-label="الإشعارات" aria-expanded="false"><x-icon name="bell" /><span class="dt"></span></button>
      <a class="who" href="#settings"><span class="av">{{ \App\Support\AdminData::initials($admin?->name ?? '') }}</span><div><b>{{ $admin?->name }}</b><small>{{ $admin?->role }}</small></div></a>
    </div>
    <div class="pop" id="pop" role="dialog" aria-label="الإشعارات">
      <h4>الإشعارات <button class="lnk" id="readall">تعليم الكل كمقروء</button></h4>
      <div id="notes"></div>
    </div>
  </header>
