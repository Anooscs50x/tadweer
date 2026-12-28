@extends('layouts.app')
@section('title', 'مطلوب')
@section('content')
<div class="wrap page">
    <h1>مواد مطلوبة</h1>
    <p class="lead">عندك إشي من هدول؟ اعرضه، في حدا بيدوّر عليه.</p>
    <div class="split top-align">
        <div>@include('partials.wanted-list')</div>
        <form class="order" data-demo="الإعلان مكتمل. النشر الفعلي يبدأ بعد مرحلة الـ Controllers.">
            <h2>انشر إعلان مطلوب</h2>
            <label><span>المادة المطلوبة</span><input name="title" required maxlength="100" placeholder="باب حمام 70 سم"></label>
            <label><span>التصنيف</span><select name="category_id" required><option value="">اختر</option>@foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></label>
            <label><span>المدينة</span><select name="city_id" required><option value="">اختر</option>@foreach ($cities as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></label>
            <label><span>الكمية</span><input type="number" name="quantity" min="1" value="1" required></label>
            <button class="btn">انشر الإعلان</button>
        </form>
    </div>
</div>
@endsection
