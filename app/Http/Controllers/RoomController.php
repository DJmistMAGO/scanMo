<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizRoom;
use App\Models\RoomParticipant;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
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

        $joinUrl = route('join', ['code' => $room->code]);
        $qrCode = new QrCode(
            data: $joinUrl,
            size: 260,
            margin: 12,
        );
        $qrDataUri = (new SvgWriter())->write($qrCode)->getDataUri();
        $currentQuestion = $room->quiz->questions()
            ->orderBy('position')
            ->skip($room->current_question)
            ->first();

        return view('rooms.show', [
            'room' => $room->load(['quiz.questions', 'participants']),
            'joinUrl' => $joinUrl,
            'qrDataUri' => $qrDataUri,
            'currentQuestion' => $currentQuestion,
        ]);
    }

    public function state(QuizRoom $room): \Illuminate\Http\JsonResponse
    {
        abort_unless($room->teacher_id === auth()->id(), 403);

        $participants = $room->participants()->get()->map(fn (RoomParticipant $participant) => [
            'id' => $participant->id,
            'nickname' => $participant->nickname,
            'avatar' => $participant->avatar,
            'score' => $participant->score,
        ]);

        return response()->json([
            'status' => $room->status,
            'current_question' => $room->current_question,
            'show_results' => $room->show_results,
            'participant_count' => $participants->count(),
            'participants' => $participants,
        ]);
    }

    public function hide(QuizRoom $room): RedirectResponse
    {
        abort_unless($room->teacher_id === auth()->id(), 403);

        $room->update(['hidden_at' => now()]);

        return back()->with('success', 'Room hidden from the dashboard.');
    }

    public function restore(QuizRoom $room): RedirectResponse
    {
        abort_unless($room->teacher_id === auth()->id(), 403);

        $room->update(['hidden_at' => null]);

        return back()->with('success', 'Room restored to the dashboard.');
    }

    public function destroy(QuizRoom $room): RedirectResponse
    {
        abort_unless($room->teacher_id === auth()->id(), 403);

        $room->delete();

        return redirect()->route('dashboard')->with('success', 'Room deleted permanently.');
    }

    public function control(Request $request, QuizRoom $room): RedirectResponse
    {
        abort_unless($room->teacher_id === auth()->id(), 403);

        $action = $request->validate([
            'action' => ['required', 'in:start,pause,resume,end,reveal,next,settings'],
            'auto_advance' => ['nullable', 'boolean'],
        ])['action'];

        match ($action) {
            'start' => tap($room)->update([
                'status' => 'live',
                'started_at' => now(),
                'question_started_at' => now(),
                'show_results' => false,
            ]),
            'pause' => tap($room)->update(['status' => 'paused']),
            'resume' => tap($room)->update(['status' => 'live']),
            'end' => tap($room)->update([
                'status' => 'ended',
                'ended_at' => now(),
            ]),
            'reveal' => tap($room)->update(['show_results' => true]),
            'next' => tap($room)->update([
                'current_question' => $room->current_question + 1,
                'question_started_at' => now(),
                'show_results' => false,
            ]),
            'settings' => tap($room)->update([
                'auto_advance' => (bool) $request->boolean('auto_advance'),
            ]),
        };

        return back();
    }
}
