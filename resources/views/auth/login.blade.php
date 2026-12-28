@extends('layouts.app')
@section('title', 'تسجيل الدخول')
@section('content')
<div class="wrap page tiny">
    <h1>تسجيل الدخول</h1>
    <form class="order" data-demo="الدخول الفعلي يبدأ بعد مرحلة Authentication.">
        <label><span>البريد الإلكتروني</span><input type="email" name="email" autocomplete="email" required dir="ltr"></label>
        <label><span>كلمة المرور</span><input type="password" name="password" autocomplete="current-password" required dir="ltr"></label>
        <button class="btn">دخول</button>
        <p class="hint">ما عندك حساب؟ <a href="{{ route('register') }}">أنشئ حسابًا</a></p>
    </form>
</div>
@endsection
