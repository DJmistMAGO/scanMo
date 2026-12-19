<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizRoom;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $quizzes = Quiz::withCount('questions')
            ->where('teacher_id', auth()->id())
            ->latest()
            ->get();

        $rooms = QuizRoom::with('quiz')->withCount('participants')
            ->where('teacher_id', auth()->id())
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', compact('quizzes', 'rooms'));
    }
}
