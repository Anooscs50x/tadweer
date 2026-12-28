@extends('layouts.app')
@section('title', 'اعرض مادة')
@section('content')
<div class="wrap page narrow">
    <h1>اعرض مادة</h1>
    <p class="lead">كل ما كان الوصف والقياس أدق، وصلتك طلبات أنسب.</p>
    <form class="form" data-demo="البيانات مكتملة. الحفظ الفعلي يبدأ بعد مرحلة الـ Controllers.">
        <label class="full"><span>اسم المادة</span><input name="title" required maxlength="100" placeholder="باب خشب زان"></label>
        <label><span>التصنيف</span><select name="category_id" required><option value="">اختر</option>@foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></label>
        <label><span>القياس</span><input name="dimensions" maxlength="60" placeholder="90×210 سم"></label>
        <label><span>الكمية</span><input type="number" name="quantity" min="1" required></label>
        <label><span>الوحدة</span><input name="unit" required placeholder="قطعة، لوح، متر"></label>
        <label><span>الحالة</span><select name="item_condition" required>@foreach (config('demo.conditions') as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></label>
        <label><span>نوع العرض</span><select name="offer_type" id="offer" required>@foreach (config('demo.offers') as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></label>
        <label id="price-field"><span>السعر بالشيكل للوحدة</span><input type="number" name="price" min="1" required></label>
        <label><span>المدينة</span><select name="city_id" required><option value="">اختر</option>@foreach ($cities as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></label>
        <label><span>الحي</span><input name="district" required></label>
        <label><span>الشارع</span><input name="street"></label>
        <label class="full"><span>الوصف</span><textarea name="description" rows="4" required placeholder="اذكر أي كسر أو صدأ أو قطعة ناقصة"></textarea></label>
        <label class="full"><span>صور المادة</span><input type="file" name="images[]" accept="image/png,image/jpeg,image/webp" multiple></label>
        <label class="full check"><input type="checkbox" required><span>المادة ملكي أو مسموح لي بعرضها، وليست خطرة أو مجهولة المصدر.</span></label>
        <div class="full"><button class="btn">أرسل للمراجعة</button><p class="hint">يظهر الإعلان بعد موافقة المشرف.</p></div>
    </form>
</div>
@endsection
