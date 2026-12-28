<ul class="wanted">
    @foreach ($wanted as $w)
        <li>
            @include('partials.drawing', ['id' => $w->category->id])
            <span><b>{{ $w->title }}</b><small>{{ $w->city->name }}، الكمية {{ $w->quantity }}، {{ $w->since }}</small></span>
        </li>
    @endforeach
</ul>
