@extends('layouts.app')
@section('title', 'Edit Quiz')
@section('content')
	<div class="grid-2" style="align-items:start">
		<div>
			<form class="card form-card" method="POST" action="{{ route('quizzes.update', $quiz) }}" style="max-width:none">
				@csrf
				@method('PUT')
				<div class="field">
					<label for="title">Quiz title</label>
					<input id="title" name="title" value="{{ old('title', $quiz->title) }}" required>
				</div>
				<div class="field">
					<label for="description">Description</label>
					<textarea id="description" name="description">{{ old('description', $quiz->description) }}</textarea>
				</div>
				<div class="actions">
					<button class="button button-primary" type="submit">Save details</button>
					@if ($quiz->status !== 'published')
						<button class="button button-secondary" form="publish-form" type="submit">Publish</button>
					@endif
				</div>
			</form>

			<form id="publish-form" method="POST" action="{{ route('quizzes.publish', $quiz) }}">@csrf</form>

			<form class="card form-card" method="POST" action="{{ route('questions.store', $quiz) }}"
				style="max-width:none;margin-top:16px">
				@csrf
				<h2 style="margin-top:0">Add a question</h2>
				<div class="field">
					<label for="question">Question</label>
					<input id="question" name="question" value="{{ old('question') }}" required>
				</div>
				<div class="field">
					<label for="answer_type">Answer type</label>
					<select id="answer_type" name="answer_type" onchange="toggleAnswerFields('answer_type')">
						<option value="single" @selected(old('answer_type', 'single') === 'single')>One answer</option>
						<option value="multiple" @selected(old('answer_type') === 'multiple')>Multiple answers</option>
						<option value="identification" @selected(old('answer_type') === 'identification')>Identification</option>
					</select>
				</div>
				@for ($i = 0; $i < 4; $i++)
					<div class="field">
						<label for="choice-{{ $i }}">Answer choice {{ $i + 1 }}</label>
						<input id="choice-{{ $i }}" name="choices[]" value="{{ old('choices.' . $i) }}" required>
					</div>
				@endfor
				<div class="grid-2">
					<div class="field">
						<label for="correct_answer_index">Correct choice</label>
						<select id="correct_answer_index" name="correct_answer_index" class="single-correct-field">
							<option value="0">Choice 1</option>
							<option value="1">Choice 2</option>
							<option value="2">Choice 3</option>
							<option value="3">Choice 4</option>
						</select>
						<div id="multiple-correct-field" class="multiple-correct-field" style="display:none">
							@for ($i = 0; $i < 4; $i++)
								<label style="display:block;margin:6px 0"><input type="checkbox" name="correct_answer_indices[]" value="{{ $i }}"> Choice {{ $i + 1 }}</label>
							@endfor
						</div>
					</div>
					<div class="field">
						<label for="timer_seconds">Timer (seconds)</label>
						<input id="timer_seconds" name="timer_seconds" type="number" min="5" max="300"
							value="{{ old('timer_seconds', 30) }}" required>
					</div>
				</div>
				<div class="field identification-correct-field" style="display:none">
					<label for="correct_answer_text">Correct identification answer</label>
					<input id="correct_answer_text" name="correct_answer_text" value="{{ old('correct_answer_text') }}">
				</div>
				<div class="grid-2">
					<div class="field">
						<label for="points">Base points</label>
						<input id="points" name="points" type="number" min="0" max="1000" value="{{ old('points', 500) }}"
							required>
					</div>
					<div class="field">
						<label for="explanation">Answer explanation</label>
						<input id="explanation" name="explanation" value="{{ old('explanation') }}">
					</div>
				</div>
				<button class="button button-primary" type="submit">Add question</button>
			</form>
		</div>

		<div class="card" style="padding:18px">
			<h2 style="margin:0 0 14px">Questions ({{ $quiz->questions->count() }})</h2>
			@forelse ($quiz->questions as $index => $question)
				<div style="border-top:1px solid #1e293b;padding:14px 0">
					<div style="display:flex;justify-content:space-between;gap:12px">
						<strong>{{ $index + 1 }}. {{ $question->question }}</strong>
						<div class="actions">
							<button class="button button-secondary" type="button" onclick="toggleQuestionEditor({{ $question->id }})">Edit</button>
							<form method="POST" action="{{ route('questions.duplicate', $question) }}">
								@csrf
								<button class="button button-secondary" type="submit">Duplicate</button>
							</form>
							<form method="POST" action="{{ route('questions.destroy', $question) }}">
								@csrf @method('DELETE')
								<button class="button button-danger" type="submit">Delete</button>
							</form>
						</div>
					</div>
					<div class="grid-2" style="margin-top:10px;font-size:13px">
						@if ($question->answer_type === 'identification')
							<span style="color:#6ee7b7">Correct: {{ $question->correct_answer_text }}</span>
						@else
							@foreach ($question->choices as $choiceIndex => $choice)
								<span
									style="color:{{ in_array($choiceIndex, $question->correct_answer_indices ?? [$question->correct_answer_index], true) ? '#6ee7b7' : '#94a3b8' }}">{{ chr(65 + $choiceIndex) }}.
									{{ $choice }}</span>
							@endforeach
						@endif
					</div>
					<div class="muted" style="margin-top:8px;font-size:12px">{{ $question->timer_seconds }} seconds ·
						{{ $question->points }} base points · {{ ucfirst($question->answer_type ?? 'single') }} answer</div>
					<form id="question-editor-{{ $question->id }}" method="POST"
						action="{{ route('questions.update', $question) }}" style="display:none;margin-top:14px">
						@csrf @method('PUT')
						<div class="field">
							<label for="question-edit-{{ $question->id }}">Question</label>
							<input id="question-edit-{{ $question->id }}" name="question" value="{{ $question->question }}" required>
						</div>
						<div class="field">
							<label for="answer-type-edit-{{ $question->id }}">Answer type</label>
							<select id="answer-type-edit-{{ $question->id }}" name="answer_type" onchange="toggleAnswerFields('answer-type-edit-{{ $question->id }}', {{ $question->id }})">
								<option value="single" @selected(($question->answer_type ?? 'single') === 'single')>One answer</option>
								<option value="multiple" @selected(($question->answer_type ?? 'single') === 'multiple')>Multiple answers</option>
								<option value="identification" @selected(($question->answer_type ?? 'single') === 'identification')>Identification</option>
							</select>
						</div>
						@foreach ($question->choices as $choiceIndex => $choice)
							<div class="field edit-choice-field-{{ $question->id }}">
								<label for="choice-edit-{{ $question->id }}-{{ $choiceIndex }}">Answer choice {{ $choiceIndex + 1 }}</label>
								<input id="choice-edit-{{ $question->id }}-{{ $choiceIndex }}" name="choices[]"
									value="{{ $choice }}" required>
							</div>
						@endforeach
						<div class="grid-2">
							<div class="field">
								<label for="correct-edit-{{ $question->id }}">Correct choice</label>
								<select id="correct-edit-{{ $question->id }}" name="correct_answer_index" class="edit-single-correct-{{ $question->id }}">
									@for ($choiceIndex = 0; $choiceIndex < 4; $choiceIndex++)
										<option value="{{ $choiceIndex }}" @selected($choiceIndex === $question->correct_answer_index)>Choice {{ $choiceIndex + 1 }}</option>
									@endfor
								</select>
								<div class="edit-multiple-correct-{{ $question->id }}" style="display:none">
									@for ($choiceIndex = 0; $choiceIndex < 4; $choiceIndex++)
										<label style="display:block;margin:6px 0"><input type="checkbox" name="correct_answer_indices[]" value="{{ $choiceIndex }}" @checked(in_array($choiceIndex, $question->correct_answer_indices ?? [$question->correct_answer_index], true))> Choice {{ $choiceIndex + 1 }}</label>
									@endfor
								</div>
							</div>
							<div class="field">
								<label for="timer-edit-{{ $question->id }}">Timer (seconds)</label>
								<input id="timer-edit-{{ $question->id }}" name="timer_seconds" type="number" min="5" max="300"
									value="{{ $question->timer_seconds }}" required>
							</div>
						</div>
						<div class="field edit-identification-correct-{{ $question->id }}" style="display:none">
							<label for="correct-text-edit-{{ $question->id }}">Correct identification answer</label>
							<input id="correct-text-edit-{{ $question->id }}" name="correct_answer_text" value="{{ $question->correct_answer_text }}">
						</div>
						<div class="grid-2">
							<div class="field">
								<label for="points-edit-{{ $question->id }}">Base points</label>
								<input id="points-edit-{{ $question->id }}" name="points" type="number" min="0" max="1000"
									value="{{ $question->points }}" required>
							</div>
							<div class="field">
								<label for="explanation-edit-{{ $question->id }}">Answer explanation</label>
								<input id="explanation-edit-{{ $question->id }}" name="explanation"
									value="{{ $question->explanation }}">
							</div>
						</div>
						<button class="button button-primary" type="submit">Save question</button>
					</form>
				</div>
			@empty
				<p class="muted">No questions yet. Add the first question using the form.</p>
			@endforelse

			<div class="actions" style="margin-top:16px;border-top:1px solid #1e293b;padding-top:16px">
				@if ($quiz->status !== 'archived')
					<form method="POST" action="{{ route('quizzes.archive', $quiz) }}">@csrf<button class="button button-secondary"
							type="submit">Archive</button></form>
				@endif
				<form method="POST" action="{{ route('quizzes.destroy', $quiz) }}" onsubmit="return confirm('Delete this quiz?')">
					@csrf @method('DELETE')
					<button class="button button-danger" type="submit">Delete</button>
				</form>
			</div>
		</div>
	</div>
	<script>
		function toggleQuestionEditor(questionId) {
			const editor = document.getElementById(`question-editor-${questionId}`);
			editor.style.display = editor.style.display === 'none' ? 'block' : 'none';
		}

		function toggleAnswerFields(typeId, questionId = null) {
			const typeSelect = document.getElementById(typeId);
			const type = typeSelect.value;
			const form = typeSelect.closest('form');

			if (questionId) {
				form.querySelectorAll(`.edit-choice-field-${questionId}`).forEach(field => field.style.display = type === 'identification' ? 'none' : 'block');
				form.querySelectorAll(`.edit-choice-field-${questionId} input`).forEach(input => input.disabled = type === 'identification');
				form.querySelectorAll(`.edit-single-correct-${questionId}`).forEach(field => field.style.display = type === 'single' ? 'block' : 'none');
				form.querySelectorAll(`.edit-multiple-correct-${questionId}`).forEach(field => field.style.display = type === 'multiple' ? 'block' : 'none');
				form.querySelectorAll(`.edit-identification-correct-${questionId}`).forEach(field => field.style.display = type === 'identification' ? 'block' : 'none');
				form.querySelectorAll(`.edit-identification-correct-${questionId} input`).forEach(input => input.disabled = type !== 'identification');
			} else {
				form.querySelectorAll('input[name="choices[]"]').forEach(input => {
					input.closest('.field').style.display = type === 'identification' ? 'none' : 'block';
					input.disabled = type === 'identification';
				});
				form.querySelectorAll('.single-correct-field').forEach(field => field.style.display = type === 'single' ? 'block' : 'none');
				form.querySelectorAll('.multiple-correct-field').forEach(field => field.style.display = type === 'multiple' ? 'block' : 'none');
				form.querySelectorAll('.identification-correct-field').forEach(field => field.style.display = type === 'identification' ? 'block' : 'none');
				form.querySelectorAll('.identification-correct-field input').forEach(input => input.disabled = type !== 'identification');
			}

			if (type === 'single') {
				form.querySelectorAll('input[name="correct_answer_indices[]"]').forEach(input => input.disabled = true);
				form.querySelectorAll('[name="correct_answer_index"]').forEach(input => input.disabled = false);
			} else if (type === 'multiple') {
				form.querySelectorAll('input[name="correct_answer_indices[]"]').forEach(input => input.disabled = false);
				form.querySelectorAll('[name="correct_answer_index"]').forEach(input => input.disabled = true);
			} else {
				form.querySelectorAll('input[name="correct_answer_indices[]"]').forEach(input => input.disabled = true);
				form.querySelectorAll('[name="correct_answer_index"]').forEach(input => input.disabled = true);
			}
		}

		toggleAnswerFields('answer_type');
		@foreach ($quiz->questions as $question)
			toggleAnswerFields('answer-type-edit-{{ $question->id }}', {{ $question->id }});
		@endforeach
	</script>
@endsection
