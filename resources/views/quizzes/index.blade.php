@extends('layouts.app')
@section('title', 'Quiz Library')
@section('content')
	<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
		<p class="muted" style="margin:0">Create, edit, publish, or archive quizzes.</p>
		<a href="{{ route('quizzes.create') }}" class="button button-primary">New quiz</a>
	</div>
	<div class="card table-card">
		<table>
			<thead>
				<tr>
					<th>Title</th>
					<th>Questions</th>
					<th>Status</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				@forelse ($quizzes as $quiz)
					<tr>
						<td>
							<strong>{{ $quiz->title }}</strong>
							@if ($quiz->description)
								<div class="muted" style="margin-top:4px;font-size:12px">{{ Str::limit($quiz->description, 80) }}</div>
							@endif
						</td>
						<td>{{ $quiz->questions_count }}</td>
						<td><span class="badge badge-{{ $quiz->status }}">{{ $quiz->status }}</span></td>
						<td>
							<div class="actions">
								<a class="button button-secondary" href="{{ route('quizzes.edit', $quiz) }}">Edit</a>
								<form method="POST" action="{{ route('quizzes.duplicate', $quiz) }}" style="display:inline">
									@csrf
									<button class="button button-secondary" type="submit">Duplicate</button>
								</form>
								@if ($quiz->status === 'published')
									<a class="button button-primary" href="{{ route('rooms.create', $quiz) }}">Host</a>
								@endif
							</div>
						</td>
					</tr>
				@empty
					<tr>
						<td colspan="4" class="muted">Your quiz library is empty.</td>
					</tr>
				@endforelse
			</tbody>
		</table>
	</div>
	<div style="margin-top:18px">{{ $quizzes->links() }}</div>
@endsection
