<header class="top">
    <div class="wrap bar">
        <a class="brand" href="{{ route('home') }}">
            <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M4 28V13L16 4l12 9v15" fill="none" stroke="currentColor" stroke-width="3"/><path d="M12 28V17h8v11" fill="none" stroke="#f2b705" stroke-width="3"/></svg>
            تدوير
        </a>
        <button class="burger" type="button" aria-expanded="false" aria-controls="nav">القائمة</button>
        <nav id="nav">
            @foreach (['materials.index' => 'المواد', 'wanted.index' => 'مطلوب', 'assistant' => 'المساعد الذكي'] as $name => $label)
                <a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <a class="push" href="{{ route('login') }}">تسجيل الدخول</a>
            <a class="btn small" href="{{ route('materials.create') }}">اعرض مادة</a>
        </nav>
    </div>
</header>
