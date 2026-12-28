@extends('layouts.app')
@section('title', $material->title)
@section('content')
<div class="wrap page">
    <p class="crumb"><a href="{{ route('materials.index') }}">المواد</a> / <a href="{{ route('materials.index', ['category' => $material->category->id]) }}">{{ $material->category->name }}</a></p>
    <div class="detail">
        <div class="pic big">@include('partials.drawing', ['id' => $material->category->id])</div>
        <div>
            <h1>{{ $material->title }}</h1>
            @include('partials.price', ['m' => $material])
            <p>{{ $material->description }}</p>
            <dl class="facts">
                <div><dt>القياس</dt><dd>{{ $material->dimensions }}</dd></div>
                <div><dt>الحالة</dt><dd>{{ config('demo.conditions')[$material->item_condition] }}</dd></div>
                <div><dt>المتوفر</dt><dd>{{ $material->quantity }} {{ $material->unit }}</dd></div>
                <div><dt>المكان</dt><dd>{{ $material->address->city->name }}، {{ $material->address->district }}</dd></div>
                <div><dt>العارض</dt><dd>{{ $material->user->name }}</dd></div>
            </dl>
            <form class="order" data-demo="تم التحقق من الطلب. الإرسال الفعلي يبدأ بعد مرحلة الـ Controllers.">
                <h2>اطلب هذه المادة</h2>
                <label><span>الكمية (الحد الأقصى {{ $material->quantity }})</span><input type="number" name="quantity" min="1" max="{{ $material->quantity }}" value="1" required></label>
                <label><span>ملاحظات للعارض</span><textarea name="notes" rows="3" maxlength="500"></textarea></label>
                <button class="btn">أرسل الطلب</button>
                <p class="hint">الدفع عند الاستلام وبين الطرفين مباشرة.</p>
            </form>
        </div>
    </div>
    @if ($similar->isNotEmpty())
        <section class="block"><h2>من نفس التصنيف</h2><div class="grid">@each('partials.card', $similar, 'm')</div></section>
    @endif
</div>
@endsection
