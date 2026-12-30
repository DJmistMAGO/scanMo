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
        $answerType = $request->input('answer_type', 'single');
        $data = $this->validateAnswer($request, $answerType);
        $this->prepareAnswerData($data, $answerType);

        $data['position'] = $quiz->questions()->max('position') + 1;
        $quiz->questions()->create($data);

        return back()->with('success', 'Question added.');
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        abort_unless($question->quiz->teacher_id === auth()->id(), 403);
        $answerType = $request->input('answer_type', 'single');
        $data = $this->validateAnswer($request, $answerType);
        $this->prepareAnswerData($data, $answerType);

        $question->update($data);

        return back()->with('success', 'Question updated.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        abort_unless($question->quiz->teacher_id === auth()->id(), 403);
        $question->delete();

        return back()->with('success', 'Question deleted.');
    }

    public function duplicate(Question $question): RedirectResponse
    {
        abort_unless($question->quiz->teacher_id === auth()->id(), 403);

        $question->quiz->questions()
            ->where('position', '>', $question->position)
            ->increment('position');

        $question->quiz->questions()->create([
            ...$question->only([
                'question',
                'choices',
                'answer_type',
                'correct_answer_index',
                'correct_answer_indices',
                'correct_answer_text',
                'explanation',
                'points',
                'timer_seconds',
            ]),
            'position' => $question->position + 1,
        ]);

        return back()->with('success', 'Question duplicated.');
    }

    private function validateAnswer(Request $request, string $answerType): array
    {
        $rules = [
            'question' => ['required', 'string', 'max:1000'],
            'answer_type' => ['required', 'in:single,multiple,identification'],
            'explanation' => ['nullable', 'string', 'max:2000'],
            'points' => ['required', 'integer', 'between:0,1000'],
            'timer_seconds' => ['required', 'integer', 'between:5,300'],
        ];

        if ($answerType === 'identification') {
            $rules['correct_answer_text'] = ['required', 'string', 'max:500'];
        } elseif ($answerType === 'multiple') {
            $rules['choices'] = ['required', 'array', 'size:4'];
            $rules['choices.*'] = ['required', 'string', 'max:500'];
            $rules['correct_answer_indices'] = ['required', 'array', 'min:2', 'max:4'];
            $rules['correct_answer_indices.*'] = ['integer', 'between:0,3', 'distinct'];
        } else {
            $rules['choices'] = ['required', 'array', 'size:4'];
            $rules['choices.*'] = ['required', 'string', 'max:500'];
            $rules['correct_answer_index'] = ['required', 'integer', 'between:0,3'];
        }

        return $request->validate($rules);
    }

    private function prepareAnswerData(array &$data, string $answerType): void
    {
        if ($answerType === 'identification') {
            $data['choices'] = [];
            $data['correct_answer_index'] = 0;
            $data['correct_answer_indices'] = [];
        } elseif ($answerType === 'multiple') {
            $indices = array_map('intval', $data['correct_answer_indices']);
            sort($indices);
            $data['correct_answer_indices'] = $indices;
            $data['correct_answer_index'] = $indices[0];
            $data['correct_answer_text'] = null;
        } else {
            $index = (int) $data['correct_answer_index'];
            $data['correct_answer_indices'] = [$index];
            $data['correct_answer_text'] = null;
        }
    }
}
