@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
	<div class="grid-3">
		<div class="card stat"><span class="muted">Quiz library</span><strong>{{ $quizzes->count() }}</strong></div>
		<div class="card stat"><span
				class="muted">Published</span><strong>{{ $quizzes->where('status', 'published')->count() }}</strong></div>
		<div class="card stat"><span class="muted">Rooms</span><strong>{{ $rooms->count() }}</strong></div>
	</div>

	<div style="display:flex;justify-content:space-between;align-items:center;margin-top:30px">
		<h2 style="margin:0">Recent quizzes</h2>
		<a class="button button-secondary" href="{{ route('quizzes.index') }}">View library</a>
	</div>
	<div class="card table-card" style="margin-top:12px">
		<table>
			<thead>
				<tr>
					<th>Quiz</th>
					<th>Questions</th>
					<th>Status</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				@forelse ($quizzes->take(6) as $quiz)
					<tr>
						<td><strong>{{ $quiz->title }}</strong></td>
						<td>{{ $quiz->questions_count }}</td>
						<td><span class="badge badge-{{ $quiz->status }}">{{ $quiz->status }}</span></td>
						<td><a class="button button-secondary" href="{{ route('quizzes.edit', $quiz) }}">Edit</a></td>
					</tr>
				@empty
					<tr>
						<td colspan="4" class="muted">No quizzes yet. Create your first quiz.</td>
					</tr>
				@endforelse
			</tbody>
		</table>
	</div>
@endsection
