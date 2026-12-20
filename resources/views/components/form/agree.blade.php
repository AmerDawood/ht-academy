{{-- مربع الموافقة على الشروط والخصوصية --}}
@props(['id', 'prefix' => 'أوافق على'])
<label class="agree"><input type="checkbox" id="{{ $id }}"> <span>{{ $prefix }} <a href="{{ route('terms') }}">الشروط والأحكام</a> و<a href="{{ route('privacy') }}">سياسة الخصوصية</a></span></label>
