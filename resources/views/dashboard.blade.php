@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
	<div class="grid-3">
		<div class="card stat"><span class="muted">Quiz library</span><strong>{{ $quizzes->count() }}</strong></div>
		<div class="card stat"><span
				class="muted">Published</span><strong>{{ $quizzes->where('status', 'published')->count() }}</strong></div>
		<div class="card stat"><span class="muted">Rooms</span><strong>{{ $roomCount }}</strong></div>
	</div>

	<div style="display:flex;justify-content:space-between;align-items:center;gap:16px;margin-top:30px">
		<div>
			<h2 style="margin:0">Recent rooms</h2>
			<p class="muted" style="margin:6px 0 0">Jump back into a live class or review a finished room.</p>
		</div>
		<form method="GET" action="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:8px">
			<label class="muted" for="room-limit" style="font-size:13px;font-weight:800">Show</label>
			<select id="room-limit" name="room_limit" onchange="this.form.submit()"
				style="border:1px solid #dce7f4;border-radius:10px;background:#fff;padding:9px 34px 9px 10px;color:#24314a;font:inherit;font-weight:800">
				@foreach ([3, 6, 9, 12, 'all'] as $limit)
					<option value="{{ $limit }}" @selected($roomLimit === $limit || (string) $roomLimit === (string) $limit)>
						{{ $limit === 'all' ? 'All rooms' : $limit . ' rooms' }}
					</option>
				@endforeach
			</select>
		</form>
	</div>
	<div class="grid-3" style="margin-top:12px">
		@forelse ($rooms as $room)
			<div class="card" style="position:relative;padding:18px;transition:.16s ease"
				onmouseover="this.style.transform='translateY(-3px)';this.style.borderColor='#334155'"
				onmouseout="this.style.transform='';this.style.borderColor='#1e293b'">
				<div style="display:flex;justify-content:space-between;gap:12px">
					<a href="{{ route('rooms.show', $room) }}" style="min-width:0;overflow-wrap:anywhere">
						<strong>{{ $room->quiz->title }}</strong>
					</a>
					<span class="badge badge-{{ $room->status }}">{{ $room->status }}</span>
				</div>
				<a href="{{ route('rooms.show', $room) }}" style="display:flex;justify-content:space-between;margin-top:18px;align-items:end">
					<div>
						<span class="muted" style="font-size:12px">Room code</span>
						<div style="margin-top:4px;font-size:20px;font-weight:850;letter-spacing:.12em">{{ $room->code }}</div>
					</div>
					<div style="text-align:right">
						<span class="muted" style="font-size:12px">Players</span>
						<div style="margin-top:4px;font-size:20px;font-weight:850">{{ $room->participants_count }}</div>
					</div>
				</a>
				<div class="actions" style="margin-top:14px;border-top:1px solid #dce7f4;padding-top:12px">
					<form method="POST" action="{{ route('rooms.hide', $room) }}">
						@csrf
						<button class="button button-secondary" type="submit">Hide</button>
					</form>
					<form method="POST" action="{{ route('rooms.destroy', $room) }}"
						onsubmit="return confirm('Delete this room permanently? Its participants and answers will also be deleted.')">
						@csrf
						@method('DELETE')
						<button class="button button-danger" type="submit">Delete</button>
					</form>
				</div>
			</div>
		@empty
			<div class="card" style="grid-column:1/-1;padding:18px">
				<p class="muted" style="margin:0">No live rooms yet. Publish a quiz, then launch a room.</p>
			</div>
		@endforelse
	</div>

	@if ($hiddenRooms->isNotEmpty())
		<div style="margin-top:30px">
			<h2 style="margin:0">Hidden rooms</h2>
			<p class="muted" style="margin:6px 0 12px">Restore a room whenever you need it on the dashboard again.</p>
			<div class="card table-card">
				<table>
					<thead>
						<tr>
							<th>Quiz</th>
							<th>Room code</th>
							<th>Status</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						@foreach ($hiddenRooms as $room)
							<tr>
								<td><strong>{{ $room->quiz->title }}</strong></td>
								<td style="letter-spacing:.12em;font-weight:850">{{ $room->code }}</td>
								<td><span class="badge badge-{{ $room->status }}">{{ $room->status }}</span></td>
								<td>
									<div class="actions">
										<form method="POST" action="{{ route('rooms.restore', $room) }}">
											@csrf
											<button class="button button-secondary" type="submit">Restore</button>
										</form>
										<form method="POST" action="{{ route('rooms.destroy', $room) }}"
											onsubmit="return confirm('Delete this hidden room permanently? Its participants and answers will also be deleted.')">
											@csrf
											@method('DELETE')
											<button class="button button-danger" type="submit">Delete</button>
										</form>
									</div>
								</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	@endif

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
