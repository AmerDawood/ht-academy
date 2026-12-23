{{-- مربع الموافقة على الشروط والخصوصية --}}
@props(['id', 'prefix' => __('أوافق على')])
<label class="agree"><input type="checkbox" id="{{ $id }}"> <span>{{ $prefix }} <a href="{{ route('terms') }}">{{ __('الشروط والأحكام') }}</a> {{ __('و') }}{{ \App\Support\Lang::isEn() ? ' ' : '' }}<a href="{{ route('privacy') }}">{{ __('سياسة الخصوصية') }}</a></span></label>
