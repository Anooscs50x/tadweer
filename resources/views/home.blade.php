@extends('layouts.app')
@section('content')
<section class="hero">
    <div class="wrap split">
        <div>
            <h1>باب من بيت قديم، لبيت بيرجع يوقف</h1>
            <p class="lead">اعرض ما عندك من مواد بناء صالحة، أو ابحث عن اللي بتحتاجه في مدينتك، بالبيع أو بالتبرع.</p>
            <form class="search" action="{{ route('materials.index') }}" role="search">
                <label><span>عن شو بتدوّر؟</span><input type="search" name="q" placeholder="باب، شباك، زينكو"></label>
                <label><span>المدينة</span><select name="city"><option value="">كل المدن</option>@foreach ($cities as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></label>
                <button class="btn">ابحث</button>
            </form>
        </div>
        @include('partials.house')
    </div>
</section>

<section class="wrap block">
    <div class="head"><h2>أحدث المواد</h2><a href="{{ route('materials.index') }}">كل المواد</a></div>
    <div class="grid">@each('partials.card', $materials, 'm')</div>
</section>

<section class="band">
    <div class="wrap split top-align">
        <div>
            <h2>كيف بتشتغل المنصة؟</h2>
            <ol class="steps">
                <li><b>العارض يضيف المادة</b> بصورها وقياسها وحالتها ومكانها.</li>
                <li><b>المشرف يراجع الإعلان</b> قبل ما يظهر للناس.</li>
                <li><b>المحتاج يرسل طلبًا</b> بالكمية اللي بدّه إياها.</li>
                <li><b>التسليم والدفع وجهًا لوجه</b>، وبعدها التقييم.</li>
            </ol>
        </div>
        <div>
            <div class="head"><h2>ناس بتدوّر على</h2><a href="{{ route('wanted.index') }}">كل الطلبات</a></div>
            @include('partials.wanted-list')
        </div>
    </div>
</section>
@endsection
