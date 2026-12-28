@extends('layouts.app')
@section('title', 'المواد')
@section('content')
<div class="wrap page">
    <h1>المواد المعروضة</h1>
    <div class="listing">
        <form class="filters" action="{{ route('materials.index') }}">
            <label><span>كلمة البحث</span><input type="search" name="q" value="{{ request('q') }}"></label>
            <label><span>المدينة</span><select name="city"><option value="">الكل</option>@foreach ($cities as $c)<option value="{{ $c->id }}" @selected(request('city') == $c->id)>{{ $c->name }}</option>@endforeach</select></label>
            <label><span>التصنيف</span><select name="category"><option value="">الكل</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select></label>
            <label><span>نوع العرض</span><select name="offer"><option value="">الكل</option>@foreach (config('demo.offers') as $k => $v)<option value="{{ $k }}" @selected(request('offer') === $k)>{{ $v }}</option>@endforeach</select></label>
            <label><span>الحالة</span><select name="condition"><option value="">الكل</option>@foreach (config('demo.conditions') as $k => $v)<option value="{{ $k }}" @selected(request('condition') === $k)>{{ $v }}</option>@endforeach</select></label>
            <button class="btn">تطبيق</button>
            <a href="{{ route('materials.index') }}">مسح الفلاتر</a>
        </form>
        <div>
            <p class="count">عدد النتائج: {{ $materials->count() }}</p>
            @if ($materials->isEmpty())
                <div class="empty"><h2>ما في مواد مطابقة</h2><p>جرّب مدينة ثانية، أو انشر إعلان «مطلوب» ليعرف العارضون شو بتحتاج.</p><a class="btn" href="{{ route('wanted.index') }}">انشر إعلان مطلوب</a></div>
            @else
                <div class="grid three">@each('partials.card', $materials, 'm')</div>
            @endif
        </div>
    </div>
</div>
@endsection
