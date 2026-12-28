@extends('layouts.app')
@section('title', 'المساعد الذكي')
@section('content')
<div class="wrap page narrow">
    <h1>المساعد الذكي</h1>
    <p class="lead">اكتب اللي بدك إياه بكلامك، وبيعرضلك المواد المناسبة من المنصة.</p>
    <div class="chat">
        <div id="log" aria-live="polite"><p class="msg">أهلًا، شو بتحتاج؟ اذكر المادة والمدينة، وإذا بدك تبرع أو أرخص سعر.</p></div>
        <div class="tries">
            @foreach (['بدي باب رخيص في خانيونس', 'في زينكو تبرع؟', 'شباك في غزة'] as $t)<button type="button">{{ $t }}</button>@endforeach
        </div>
        <form id="ask"><label class="sr" for="question">رسالتك</label><input id="question" autocomplete="off" required maxlength="200" placeholder="بدي خشب لرفوف في دير البلح"><button class="btn">اسأل</button></form>
    </div>
    <p class="hint">نسخة أولية تعتمد على مطابقة الكلمات، وتُربط بنموذج ذكاء اصطناعي في مرحلة «المساعد الذكي».</p>
</div>
@endsection
@push('scripts')
<script>window.TADWEER = { items: @json($items), cities: @json($cities->pluck('name')) };</script>
<script src="{{ asset('js/assistant.js') }}" defer></script>
@endpush
