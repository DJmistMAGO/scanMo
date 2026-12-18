@extends('layouts.app')
@section('title', 'Join Quiz')
@section('plain')
<main class="auth-page">
    <form class="auth-card" method="POST" action="{{ route('join') }}">
        @csrf
        <a href="{{ url('/') }}" class="brand"><span class="brand-mark">Q</span><span>Scan<span class="brand-accent">Mo</span></span></a>
        <h1>Join a quiz</h1>
        <p class="muted" style="margin-top:0">Enter the room code from your teacher.</p>
        @if ($errors->any())
            <div class="error-box">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif
        <div class="field"><label for="code">Room code</label><input id="code" name="code" value="{{ old('code') }}" maxlength="6" style="text-transform:uppercase;letter-spacing:.18em;text-align:center;font-weight:800" required autofocus></div>
        <div class="field"><label for="nickname">Nickname</label><input id="nickname" name="nickname" value="{{ old('nickname') }}" maxlength="30" required></div>
        <button class="button button-primary" type="submit">Join room</button>
    </form>
</main>
@endsection
