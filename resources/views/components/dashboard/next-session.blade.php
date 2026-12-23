{{-- الموعد القادم في لوحة الطالب --}}
@props(['day' => '23', 'month' => __('ديسمبر'), 'title', 'meta'])
<div class="box nx"><div class="d"><b>{{ $day }}</b>{{ $month }}</div><div><p><b>{{ $title }}</b></p><small>{{ $meta }}</small></div></div>
