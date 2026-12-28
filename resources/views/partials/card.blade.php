<a class="card" href="{{ route('materials.show', $m->id) }}">
    <span class="pic">@include('partials.drawing', ['id' => $m->category->id])</span>
    <span class="body">
        <strong>{{ $m->title }}</strong>
        <span class="size">{{ $m->dimensions }}</span>
        <span class="meta">{{ $m->address->city->name }}، {{ $m->quantity }} {{ $m->unit }}</span>
        @include('partials.price')
    </span>
</a>
