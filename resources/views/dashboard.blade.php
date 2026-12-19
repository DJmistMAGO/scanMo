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
		<div>
			<h2 style="margin:0">Recent rooms</h2>
			<p class="muted" style="margin:6px 0 0">Jump back into a live class or review a finished room.</p>
		</div>
	</div>
	<div class="grid-3" style="margin-top:12px">
		@forelse ($rooms as $room)
			<a class="card" href="{{ route('rooms.show', $room) }}" style="padding:18px;transition:.16s ease"
				onmouseover="this.style.transform='translateY(-3px)';this.style.borderColor='#334155'"
				onmouseout="this.style.transform='';this.style.borderColor='#1e293b'">
				<div style="display:flex;justify-content:space-between;gap:12px">
					<strong style="overflow-wrap:anywhere">{{ $room->quiz->title }}</strong>
					<span class="badge badge-{{ $room->status }}">{{ $room->status }}</span>
				</div>
				<div style="display:flex;justify-content:space-between;margin-top:18px;align-items:end">
					<div>
						<span class="muted" style="font-size:12px">Room code</span>
						<div style="margin-top:4px;font-size:20px;font-weight:850;letter-spacing:.12em">{{ $room->code }}</div>
					</div>
					<div style="text-align:right">
						<span class="muted" style="font-size:12px">Players</span>
						<div style="margin-top:4px;font-size:20px;font-weight:850">{{ $room->participants_count }}</div>
					</div>
				</div>
			</a>
		@empty
			<div class="card" style="grid-column:1/-1;padding:18px">
				<p class="muted" style="margin:0">No live rooms yet. Publish a quiz, then launch a room.</p>
			</div>
		@endforelse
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
