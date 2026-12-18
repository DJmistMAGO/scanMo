@extends('layouts.app')
@section('title', 'Create Quiz')
@section('content')
	<form class="card form-card" method="POST" action="{{ route('quizzes.store') }}">
		@csrf
		<div class="field">
			<label for="title">Quiz title</label>
			<input id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Solar System Review" required
				autofocus>
		</div>
		<div class="field">
			<label for="description">Description</label>
			<textarea id="description" name="description" placeholder="What is this quiz about?">{{ old('description') }}</textarea>
		</div>
		<button class="button button-primary" type="submit">Create and add questions</button>
		<a class="button button-secondary" href="{{ route('quizzes.index') }}">Cancel</a>
	</form>
@endsection
