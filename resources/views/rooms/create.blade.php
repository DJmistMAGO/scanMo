@extends('layouts.app')
@section('title', 'Host Quiz')
@section('content')
	<div class="card form-card">
		<span class="badge badge-published">Published</span>
		<h1 style="margin:14px 0 8px">{{ $quiz->title }}</h1>
		<p class="muted">{{ $quiz->description ?: 'Create a live room for this quiz.' }}</p>
		<p><strong>{{ $quiz->questions()->count() }}</strong> questions</p>
		<form method="POST" action="{{ route('rooms.store', $quiz) }}">
			@csrf
			<button class="button button-primary" type="submit">Create live room</button>
			<a class="button button-secondary" href="{{ route('quizzes.edit', $quiz) }}">Back to quiz</a>
		</form>
	</div>
@endsection
