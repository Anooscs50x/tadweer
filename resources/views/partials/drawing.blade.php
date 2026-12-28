{{-- رسم لكل تصنيف إلى أن تتوفر صور المواد من جدول material_images --}}
<svg class="draw" viewBox="0 0 200 150" aria-hidden="true">
@switch($id)
    @case(1)
        <rect x="64" y="12" width="72" height="126" fill="#8a5a33"/><rect x="70" y="18" width="60" height="120" fill="#b27a48"/>
        <path d="M78 28h44v40H78zM78 80h44v48H78z" fill="#9c683b"/><circle cx="124" cy="76" r="3.5" fill="#f2b705"/>
        @break
    @case(2)
        <rect x="36" y="24" width="128" height="102" fill="#6f8790"/><rect x="43" y="31" width="54" height="88" fill="#bcdde4"/><rect x="103" y="31" width="54" height="88" fill="#a9d0d9"/>
        <path d="M52 92l34-46M62 104l30-40" stroke="#fff" stroke-width="4" opacity=".7"/><path d="M107 66v18" stroke="#33474f" stroke-width="4"/>
        @break
    @case(3)
        <path d="M22 98h156v18H22z" fill="#a9713f"/><path d="M32 76h146v18H32z" fill="#c48b55"/><path d="M22 54h150v18H22z" fill="#b57c48"/><path d="M40 32h126v18H40z" fill="#d09a64"/>
        <path d="M30 107h80M50 85h100M36 63h70M60 41h84" stroke="#855429" stroke-width="2" opacity=".6"/>
        @break
    @case(4)
        <g stroke-width="9" stroke-linecap="square"><path d="M24 112h152" stroke="#5c6a70"/><path d="M30 94h142" stroke="#7b8a90"/><path d="M24 76h148" stroke="#66757b"/><path d="M36 58h140" stroke="#8a989d"/><path d="M28 40h140" stroke="#717f85"/></g>
        <path d="M58 34v84M138 34v84" stroke="#a8542b" stroke-width="4"/>
        @break
    @case(5)
        <g fill="#a7aca9"><path d="M22 96h72v34H22zM100 96h72v34h-72z"/><path fill="#b8bdba" d="M58 58h78v34H58z"/><path fill="#9ba19e" d="M22 58h32v34H22zM140 58h32v34h-32z"/><path fill="#c3c7c4" d="M22 20h72v34H22z"/></g>
        <path d="M34 104h20v18H34zM62 104h20v18H62zM112 104h20v18h-20zM140 104h20v18h-20zM70 66h20v18H70zM102 66h20v18h-20zM34 28h20v18H34zM62 28h20v18H62z" fill="#6c7370"/>
        @break
    @case(6)
        @foreach ([0, 1, 2] as $r) @foreach ([0, 1, 2, 3] as $c)
            <rect x="{{ 26 + $c * 38 }}" y="{{ 20 + $r * 38 }}" width="35" height="35" fill="{{ ($r + $c) % 2 ? '#d9c9a8' : '#c5b18a' }}"/>
        @endforeach @endforeach
        @break
    @case(7)
        <rect x="24" y="26" width="152" height="98" fill="#93a5ac"/>
        @foreach (range(0, 7) as $c)<rect x="{{ 28 + $c * 19 }}" y="26" width="9" height="98" fill="#b9c7cc"/>@endforeach
        <g fill="#4d5d64"><circle cx="42" cy="38" r="2.5"/><circle cx="99" cy="38" r="2.5"/><circle cx="156" cy="38" r="2.5"/><circle cx="42" cy="112" r="2.5"/><circle cx="99" cy="112" r="2.5"/><circle cx="156" cy="112" r="2.5"/></g>
        @break
    @default
        <path d="M34 62h132l-14 40a16 16 0 0 1-15 11H63a16 16 0 0 1-15-11z" fill="#fff" stroke="#8fa3ab" stroke-width="4"/><path d="M26 54h148v12H26z" fill="#e6eef0" stroke="#8fa3ab" stroke-width="3"/>
        <path d="M100 54V32h26v12" fill="none" stroke="#6f8790" stroke-width="8"/><path d="M90 113h20v25H90z" fill="#8fa3ab"/>
@endswitch
</svg>
