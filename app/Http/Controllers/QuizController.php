<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        $quizzes = Quiz::withCount('questions')
            ->where('teacher_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view('quizzes.index', compact('quizzes'));
    }

    public function create(): View
    {
        return view('quizzes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $slug = Str::slug($data['title']);
        $original = $slug;
        $counter = 2;

        while (Quiz::where('slug', $slug)->exists()) {
            $slug = $original.'-'.$counter++;
        }

        $quiz = Quiz::create([
            ...$data,
            'teacher_id' => auth()->id(),
            'slug' => $slug,
            'status' => 'draft',
        ]);

        return redirect()->route('quizzes.edit', $quiz);
    }

    public function edit(Quiz $quiz): View
    {
        abort_unless($quiz->teacher_id === auth()->id(), 403);

        return view('quizzes.edit', [
            'quiz' => $quiz->load('questions'),
        ]);
    }

    public function update(Request $request, Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->teacher_id === auth()->id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $quiz->update($data);

        return back()->with('success', 'Quiz details saved.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->teacher_id === auth()->id(), 403);
        $quiz->delete();

        return redirect()->route('quizzes.index')->with('success', 'Quiz deleted.');
    }

    public function publish(Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->teacher_id === auth()->id(), 403);

        if ($quiz->questions()->count() < 1) {
            return back()->withErrors(['quiz' => 'Add at least one question before publishing.']);
        }

        $quiz->update(['status' => 'published']);

        return back()->with('success', 'Quiz published.');
    }

    public function archive(Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->teacher_id === auth()->id(), 403);
        $quiz->update(['status' => 'archived']);

        return back()->with('success', 'Quiz archived.');
    }

    public function duplicate(Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->teacher_id === auth()->id(), 403);

        $copy = $quiz->replicate(['slug']);
        $copy->title = $quiz->title.' (Copy)';
        $copy->slug = Str::slug($copy->title).'-'.substr(bin2hex(random_bytes(3)), 0, 6);
        $copy->status = 'draft';
        $copy->save();

        foreach ($quiz->questions as $question) {
            $copy->questions()->create($question->only([
                'question',
                'choices',
                'answer_type',
                'correct_answer_index',
                'correct_answer_indices',
                'correct_answer_text',
                'explanation',
                'points',
                'timer_seconds',
                'position',
            ]));
        }

        return redirect()->route('quizzes.edit', $copy)->with('success', 'Quiz duplicated.');
    }
}
