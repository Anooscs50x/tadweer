{{-- بيت مرسوم من مواد المنصة: كل جزء رابط لتصنيفه --}}
<div class="house">
<svg viewBox="0 0 520 430" role="group" aria-label="بيت مبني من تصنيفات المواد، اضغط على أي جزء لعرض مواده">
    <path d="M10 392h500" stroke="#f2b705" stroke-width="5"/>
    @php($link = fn ($id) => route('materials.index', ['category' => $id]))
    <a href="{{ $link(5) }}" aria-label="حجارة وبلوك"><rect x="90" y="150" width="340" height="242" fill="#a7aca9"/>
        <path d="M90 180h340M90 210h340M90 240h340M90 270h340M90 300h340M90 330h340M90 360h340" stroke="#8d9390" stroke-width="3"/>
        <path d="M150 150v30M210 150v30M270 150v30M330 150v30M390 150v30M120 180v30M180 180v30M240 180v30M300 180v30M360 180v30M150 210v30M390 210v30M120 240v30M150 270v30M390 270v30M120 300v30M150 330v30M390 330v30M120 360v30" stroke="#8d9390" stroke-width="3"/></a>
    <a href="{{ $link(4) }}" aria-label="حديد"><path d="M108 104V60M124 104V48M396 104V48M412 104V60" stroke="#c0683a" stroke-width="6"/><path d="M96 104h40v46H96zM384 104h40v46h-40z" fill="#8d9390"/></a>
    <a href="{{ $link(3) }}" aria-label="أخشاب"><path d="M136 132h248v18H136z" fill="#c48b55"/><path d="M150 141h90M260 141h110" stroke="#8f5f34" stroke-width="2"/></a>
    <a href="{{ $link(7) }}" aria-label="زينكو"><path d="M136 132L164 84h192l28 48z" fill="#b9c7cc"/><path d="M182 84l-12 48M208 84l-8 48M234 84l-4 48M260 84v48M286 84l4 48M312 84l8 48M338 84l12 48" stroke="#7f949c" stroke-width="5"/></a>
    <a href="{{ $link(2) }}" aria-label="شبابيك"><rect x="282" y="206" width="112" height="92" fill="#5f7780"/><path d="M289 213h46v78h-46zM341 213h46v78h-46z" fill="#c4e4ea"/><path d="M298 270l24-36M350 270l24-36" stroke="#fff" stroke-width="5"/></a>
    <a href="{{ $link(1) }}" aria-label="أبواب"><rect x="158" y="214" width="92" height="178" fill="#7d4f2b"/><rect x="165" y="221" width="78" height="171" fill="#b27a48"/><path d="M175 233h58v58h-58zM175 304h58v72h-58z" fill="#99663a"/><circle cx="235" cy="298" r="4.5" fill="#f2b705"/></a>
    <a href="{{ $link(6) }}" aria-label="بلاط"><path d="M150 392h110l14 26H136z" fill="#d9c9a8"/><path d="M143 405h124M186 392l-6 26M224 392l6 26" stroke="#a8946a" stroke-width="2.5"/></a>
    <g class="tags">
        <path d="M250 84V38M446 60h-34M430 340h26M394 250h62M158 320H70M136 141H66M136 410H70"/>
        <text x="250" y="28" text-anchor="middle">زينكو</text><text x="474" y="66" text-anchor="middle">حديد</text><text x="486" y="346" text-anchor="middle">بلوك</text><text x="490" y="256" text-anchor="middle">شباك</text><text x="42" y="326" text-anchor="middle">باب</text><text x="38" y="147" text-anchor="middle">خشب</text><text x="42" y="416" text-anchor="middle">بلاط</text>
    </g>
</svg>
</div>
