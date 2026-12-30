<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuestionDuplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_duplicate_a_selected_question(): void
    {
        $teacher = User::factory()->create();
        $quiz = Quiz::create([
            'teacher_id' => $teacher->id,
            'title' => 'Question Duplication Quiz',
            'slug' => 'question-duplication-' . uniqid(),
            'status' => 'draft',
        ]);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question' => 'Which color is the sky?',
            'choices' => ['Red', 'Blue', 'Green', 'Yellow'],
            'answer_type' => 'single',
            'correct_answer_index' => 1,
            'correct_answer_indices' => [1],
            'correct_answer_text' => null,
            'explanation' => 'The sky is blue.',
            'points' => 500,
            'timer_seconds' => 30,
            'position' => 0,
        ]);

        $this->actingAs($teacher)
            ->post(route('questions.duplicate', $question))
            ->assertRedirect();

        $copy = $quiz->questions()->where('position', 1)->first();

        $this->assertNotNull($copy);
        $this->assertNotSame($question->id, $copy->id);
        $this->assertSame($question->question, $copy->question);
        $this->assertSame($question->choices, $copy->choices);
        $this->assertSame($question->correct_answer_indices, $copy->correct_answer_indices);
    }

    public function test_duplicate_quiz_button_is_not_rendered_on_edit_quiz(): void
    {
        $teacher = User::factory()->create();
        $quiz = Quiz::create([
            'teacher_id' => $teacher->id,
            'title' => 'Library Quiz',
            'slug' => 'library-' . uniqid(),
            'status' => 'draft',
        ]);

        $this->actingAs($teacher)
            ->get(route('quizzes.edit', $quiz))
            ->assertOk()
            ->assertDontSee(route('quizzes.duplicate', $quiz), false);
    }

    public function test_duplicate_quiz_button_is_rendered_in_quiz_library(): void
    {
        $teacher = User::factory()->create();
        $quiz = Quiz::create([
            'teacher_id' => $teacher->id,
            'title' => 'Library Quiz',
            'slug' => 'library-' . uniqid(),
            'status' => 'draft',
        ]);

        $this->actingAs($teacher)
            ->get(route('quizzes.index'))
            ->assertOk()
            ->assertSee('Duplicate');
    }
}
