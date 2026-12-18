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
				@for ($i = 0; $i < 4; $i++)
					<div class="field">
						<label for="choice-{{ $i }}">Answer choice {{ $i + 1 }}</label>
						<input id="choice-{{ $i }}" name="choices[]" value="{{ old('choices.' . $i) }}" required>
					</div>
				@endfor
				<div class="grid-2">
					<div class="field">
						<label for="correct_answer_index">Correct choice</label>
						<select id="correct_answer_index" name="correct_answer_index">
							<option value="0">Choice 1</option>
							<option value="1">Choice 2</option>
							<option value="2">Choice 3</option>
							<option value="3">Choice 4</option>
						</select>
					</div>
					<div class="field">
						<label for="timer_seconds">Timer (seconds)</label>
						<input id="timer_seconds" name="timer_seconds" type="number" min="5" max="300"
							value="{{ old('timer_seconds', 30) }}" required>
					</div>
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
						<form method="POST" action="{{ route('questions.destroy', $question) }}">
							@csrf @method('DELETE')
							<button class="button button-danger" type="submit">Delete</button>
						</form>
					</div>
					<div class="grid-2" style="margin-top:10px;font-size:13px">
						@foreach ($question->choices as $choiceIndex => $choice)
							<span
								style="color:{{ $choiceIndex === $question->correct_answer_index ? '#6ee7b7' : '#94a3b8' }}">{{ chr(65 + $choiceIndex) }}.
								{{ $choice }}</span>
						@endforeach
					</div>
					<div class="muted" style="margin-top:8px;font-size:12px">{{ $question->timer_seconds }} seconds ·
						{{ $question->points }} base points</div>
				</div>
			@empty
				<p class="muted">No questions yet. Add the first question using the form.</p>
			@endforelse

			<div class="actions" style="margin-top:16px;border-top:1px solid #1e293b;padding-top:16px">
				<form method="POST" action="{{ route('quizzes.duplicate', $quiz) }}">@csrf<button class="button button-secondary"
						type="submit">Duplicate</button></form>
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
@endsection
