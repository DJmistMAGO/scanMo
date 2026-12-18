@extends('layouts.app')
@section('title', 'Quiz Room')
@section('plain')
<main class="auth-page">
    <div class="auth-card" style="width:min(680px,calc(100% - 28px))">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <a href="{{ url('/') }}" class="brand" style="padding:0"><span class="brand-mark">Q</span><span>Scan<span class="brand-accent">Mo</span></span></a>
            <span class="badge">{{ $participant->score }} pts</span>
        </div>
        @if ($room->status === 'waiting')
            <div style="padding:70px 20px;text-align:center">
                <h1>Get ready, {{ $participant->nickname }}!</h1>
                <p class="muted">Waiting for the teacher to start the quiz.</p>
            </div>
        @elseif ($room->status === 'ended')
            <div style="padding:70px 20px;text-align:center">
                <h1>Quiz complete!</h1>
                <p class="muted">You finished with {{ $participant->score }} points.</p>
            </div>
        @elseif (! $question)
            <div style="padding:70px 20px;text-align:center">
                <h1>Nice work!</h1>
                <p class="muted">There are no more questions.</p>
            </div>
        @else
            <h1 style="margin-top:34px">{{ $question->question }}</h1>
            <div class="grid-2" style="margin-top:24px">
                @foreach ($question->choices as $index => $choice)
                    <form method="POST" action="{{ route('play.answer', $room) }}">
                        @csrf
                        <input type="hidden" name="question_id" value="{{ $question->id }}">
                        <input type="hidden" name="selected_answer_index" value="{{ $index }}">
                        <input type="hidden" name="response_time_ms" value="0">
                        <button class="button button-secondary" style="min-height:64px;width:100%" type="submit">{{ chr(65 + $index) }}. {{ $choice }}</button>
                    </form>
                @endforeach
            </div>
        @endif
    </div>
</main>
@endsection
