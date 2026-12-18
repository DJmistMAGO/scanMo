<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizRoom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function create(Quiz $quiz): View
    {
        abort_unless($quiz->teacher_id === auth()->id(), 403);
        abort_unless($quiz->status === 'published', 403);

        return view('rooms.create', compact('quiz'));
    }

    public function store(Request $request, Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->teacher_id === auth()->id(), 403);
        abort_unless($quiz->status === 'published', 403);

        do {
            $code = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6));
        } while (QuizRoom::where('code', $code)->exists());

        $room = QuizRoom::create([
            'quiz_id' => $quiz->id,
            'teacher_id' => auth()->id(),
            'code' => $code,
            'status' => 'waiting',
        ]);

        return redirect()->route('rooms.show', $room);
    }

    public function show(QuizRoom $room): View
    {
        abort_unless($room->teacher_id === auth()->id(), 403);

        return view('rooms.show', [
            'room' => $room->load(['quiz.questions', 'participants']),
        ]);
    }

    public function control(Request $request, QuizRoom $room): RedirectResponse
    {
        abort_unless($room->teacher_id === auth()->id(), 403);

        $action = $request->validate([
            'action' => ['required', 'in:start,pause,resume,end,next'],
        ])['action'];

        match ($action) {
            'start' => tap($room)->update([
                'status' => 'live',
                'started_at' => now(),
            ]),
            'pause' => tap($room)->update(['status' => 'paused']),
            'resume' => tap($room)->update(['status' => 'live']),
            'end' => tap($room)->update([
                'status' => 'ended',
                'ended_at' => now(),
            ]),
            'next' => tap($room)->increment('current_question'),
        };

        return back();
    }
}
