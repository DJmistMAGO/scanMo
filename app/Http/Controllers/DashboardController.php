<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizRoom;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $allowedLimits = [3, 6, 9, 12, 'all'];
        $roomLimit = $request->query('room_limit');

        if (! in_array($roomLimit, $allowedLimits, true)) {
            $roomLimit = $request->session()->get('dashboard.room_limit', 6);
        } else {
            $request->session()->put('dashboard.room_limit', $roomLimit);
        }

        $quizzes = Quiz::withCount('questions')
            ->where('teacher_id', auth()->id())
            ->latest()
            ->get();

        $visibleRoomsQuery = QuizRoom::with('quiz')->withCount('participants')
            ->where('teacher_id', auth()->id())
            ->whereNull('hidden_at')
            ->latest();

        $roomCount = (clone $visibleRoomsQuery)->count();

        $rooms = $roomLimit === 'all'
            ? $visibleRoomsQuery->get()
            : $visibleRoomsQuery->take((int) $roomLimit)->get();

        $hiddenRooms = QuizRoom::with('quiz')->withCount('participants')
            ->where('teacher_id', auth()->id())
            ->whereNotNull('hidden_at')
            ->latest('hidden_at')
            ->get();

        return view('dashboard', compact('quizzes', 'rooms', 'hiddenRooms', 'roomLimit', 'roomCount'));
    }
}
