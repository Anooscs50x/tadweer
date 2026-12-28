@extends('layouts.app')
@section('title', 'إنشاء حساب')
@section('content')
<div class="wrap page tiny">
    <h1>إنشاء حساب</h1>
    <form class="order" data-demo="إنشاء الحساب الفعلي يبدأ بعد مرحلة Authentication.">
        <fieldset class="roles">
            <legend>شو بدك تعمل على المنصة؟</legend>
            <label><input type="radio" name="role" value="customer" checked><span><b>أدوّر على مواد</b><small>أرسل طلبات وأنشر «مطلوب»</small></span></label>
            <label><input type="radio" name="role" value="owner"><span><b>أعرض مواد</b><small>للبيع أو للتبرع</small></span></label>
        </fieldset>
        <label><span>الاسم الكامل</span><input name="name" autocomplete="name" required></label>
        <label><span>رقم الجوال</span><input type="tel" name="phone" autocomplete="tel" required dir="ltr" pattern="05[0-9]{8}" title="10 أرقام تبدأ بـ 05"></label>
        <label><span>البريد الإلكتروني</span><input type="email" name="email" autocomplete="email" required dir="ltr"></label>
        <label><span>كلمة المرور (8 أحرف على الأقل)</span><input type="password" name="password" autocomplete="new-password" minlength="8" required dir="ltr"></label>
        <button class="btn">أنشئ الحساب</button>
        <p class="hint">عندك حساب؟ <a href="{{ route('login') }}">سجّل الدخول</a></p>
    </form>
</div>
@endsection
