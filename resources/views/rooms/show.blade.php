@extends('layouts.app')
@section('title', 'Live Room')
@section('content')
	<div class="grid-3">
		<div class="card stat"><span class="muted">Room code</span><strong
				style="letter-spacing:.12em">{{ $room->code }}</strong></div>
		<div class="card stat"><span class="muted">Participants</span><strong>{{ $room->participants->count() }}</strong></div>
		<div class="card stat"><span class="muted">Status</span><strong style="font-size:22px"><span
					class="badge badge-{{ $room->status }}">{{ $room->status }}</span></strong></div>
	</div>

	<div class="grid-2" style="margin-top:18px;align-items:start">
		<div class="card" style="padding:18px">
			<h2 style="margin-top:0">Session controls</h2>
			<div class="actions">
				@if ($room->status === 'waiting')
					<form method="POST" action="{{ route('rooms.control', $room) }}">@csrf<input type="hidden" name="action"
							value="start"><button class="button button-primary">Start</button></form>
				@elseif ($room->status === 'live')
					<form method="POST" action="{{ route('rooms.control', $room) }}">@csrf<input type="hidden" name="action"
							value="pause"><button class="button button-secondary">Pause</button></form>
					<form method="POST" action="{{ route('rooms.control', $room) }}">@csrf<input type="hidden" name="action"
							value="next"><button class="button button-primary">Next question</button></form>
				@elseif ($room->status === 'paused')
					<form method="POST" action="{{ route('rooms.control', $room) }}">@csrf<input type="hidden" name="action"
							value="resume"><button class="button button-primary">Resume</button></form>
				@endif
				@if ($room->status !== 'ended')
					<form method="POST" action="{{ route('rooms.control', $room) }}">@csrf<input type="hidden" name="action"
							value="end"><button class="button button-danger">End</button></form>
				@endif
			</div>
			<p class="muted" style="margin-top:18px">Share this join link:</p>
			<div class="card" style="padding:12px;font-size:13px">{{ url('/join') }} <strong>{{ $room->code }}</strong>
			</div>
		</div>

		<div class="card table-card">
			<table>
				<thead>
					<tr>
						<th>Rank</th>
						<th>Student</th>
						<th>Score</th>
					</tr>
				</thead>
				<tbody>
					@forelse ($room->participants as $index => $participant)
						<tr>
							<td>{{ $index + 1 }}</td>
							<td>{{ $participant->nickname }}</td>
							<td>{{ $participant->score }}</td>
						</tr>
					@empty
						<tr>
							<td colspan="3" class="muted">Waiting for students to join.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
