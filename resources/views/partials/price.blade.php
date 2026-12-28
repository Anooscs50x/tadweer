@if ($m->offer_type === 'donation')
    <span class="price free">تبرع</span>
@else
    <span class="price">{{ $m->price }} شيكل <small>/ {{ $m->unit }}</small></span>
@endif
