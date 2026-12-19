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
        @elseif ($room->show_results)
            <div style="margin-top:28px">
                <h1>Question results</h1>
                <p class="muted">{{ $question->question }}</p>
                <div class="card" style="padding:14px;margin:14px 0">
                    @foreach ($question->choices as $index => $choice)
                        <div style="padding:8px 0;color:{{ $index === $question->correct_answer_index ? '#6ee7b7' : '#cbd5e1' }}">
                            {{ chr(65 + $index) }}. {{ $choice }}
                            @if ($index === $question->correct_answer_index)
                                <strong> — Correct</strong>
                            @endif
                        </div>
                    @endforeach
                    @if ($question->explanation)
                        <p class="muted" style="margin-bottom:0">{{ $question->explanation }}</p>
                    @endif
                </div>
                <h2>Leaderboard</h2>
                @foreach ($room->participants as $index => $leader)
                    <div style="display:flex;justify-content:space-between;border-bottom:1px solid #1e293b;padding:10px 0">
                        <span>{{ $index + 1 }}. {{ $leader->nickname }}</span>
                        <strong>{{ $leader->score }} pts</strong>
                    </div>
                @endforeach
            </div>
        @else
            <h1 style="margin-top:34px">{{ $question->question }}</h1>
            <p class="muted" id="questionTimer">Time left: {{ $question->timer_seconds }}s</p>
            <div class="grid-2" style="margin-top:24px">
                @foreach ($question->choices as $index => $choice)
                    <form method="POST" action="{{ route('play.answer', $room) }}">
                        @csrf
                        <input type="hidden" name="question_id" value="{{ $question->id }}">
                        <input type="hidden" name="selected_answer_index" value="{{ $index }}">
                        <input type="hidden" name="response_time_ms" class="response-time" value="0">
                        <button class="button button-secondary" style="min-height:64px;width:100%" type="submit">{{ chr(65 + $index) }}. {{ $choice }}</button>
                    </form>
                @endforeach
            </div>
        @endif
    </div>
</main>
@if (! $room->show_results && $room->status === 'live' && $question)
    <script>
        const startedAt = {{ $room->question_started_at?->timestamp ?? 'Math.floor(Date.now() / 1000)' }};
        const timerSeconds = {{ $question->timer_seconds }};
        const timerElement = document.getElementById('questionTimer');
        const startedMilliseconds = startedAt * 1000;

        setInterval(() => {
            const elapsed = Math.max(0, Date.now() - startedMilliseconds);
            const remaining = Math.max(0, timerSeconds - Math.floor(elapsed / 1000));
            if (timerElement) timerElement.textContent = `Time left: ${remaining}s`;
            document.querySelectorAll('.response-time').forEach(input => {
                input.value = Math.min(elapsed, timerSeconds * 1000);
            });
            if (elapsed >= timerSeconds * 1000) {
                document.querySelectorAll('.grid-2 button').forEach(button => button.disabled = true);
                setTimeout(() => window.location.reload(), 750);
            }
        }, 250);
    </script>
@endif
@endsection
