<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function store(Request $request, Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->teacher_id === auth()->id(), 403);

        $data = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
            'choices' => ['required', 'array', 'size:4'],
            'choices.*' => ['required', 'string', 'max:500'],
            'correct_answer_index' => ['required', 'integer', 'between:0,3'],
            'explanation' => ['nullable', 'string', 'max:2000'],
            'points' => ['required', 'integer', 'between:0,1000'],
            'timer_seconds' => ['required', 'integer', 'between:5,300'],
        ]);

        $data['position'] = $quiz->questions()->max('position') + 1;
        $quiz->questions()->create($data);

        return back()->with('success', 'Question added.');
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        abort_unless($question->quiz->teacher_id === auth()->id(), 403);

        $data = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
            'choices' => ['required', 'array', 'size:4'],
            'choices.*' => ['required', 'string', 'max:500'],
            'correct_answer_index' => ['required', 'integer', 'between:0,3'],
            'explanation' => ['nullable', 'string', 'max:2000'],
            'points' => ['required', 'integer', 'between:0,1000'],
            'timer_seconds' => ['required', 'integer', 'between:5,300'],
        ]);

        $question->update($data);

        return back()->with('success', 'Question updated.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        abort_unless($question->quiz->teacher_id === auth()->id(), 403);
        $question->delete();

        return back()->with('success', 'Question deleted.');
    }
}
