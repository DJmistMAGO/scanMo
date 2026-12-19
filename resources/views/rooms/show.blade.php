@extends('layouts.app')
@section('title', 'Live Room')
@section('content')
	<div class="grid-3">
		<div class="card stat"><span class="muted">Room code</span><strong
				style="letter-spacing:.12em">{{ $room->code }}</strong></div>
		<div class="card stat"><span class="muted">Participants</span><strong id="participantCount">{{ $room->participants->count() }}</strong></div>
		<div class="card stat"><span class="muted">Status</span><strong style="font-size:22px"><span
					class="badge badge-{{ $room->status }}">{{ $room->status }}</span></strong></div>
	</div>

	<div class="grid-2" style="margin-top:18px;align-items:start">
		<div class="card" style="padding:18px">
			<h2 style="margin-top:0">Session controls</h2>
			@if ($room->status === 'waiting')
				<div id="waitingLobby" class="card" style="margin-bottom:14px;padding:14px;background:linear-gradient(135deg,rgba(45,212,191,.10),rgba(99,102,241,.08))">
					<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
						<strong>Player lobby</strong>
						<span class="badge badge-waiting">Waiting</span>
					</div>
					<div id="lobbyAvatars" style="display:flex;flex-wrap:wrap;gap:8px"></div>
				</div>
			@endif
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
			<div class="card" style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px;font-size:13px">
				<a href="{{ $joinUrl }}" style="overflow-wrap:anywhere">{{ $joinUrl }}</a>
				<button type="button" class="button button-secondary" id="copyJoinLink" data-url="{{ $joinUrl }}">Copy link</button>
			</div>
			<div class="card" style="margin-top:12px;text-align:center;padding:16px">
				<img src="{{ $qrDataUri }}" alt="QR code to join room {{ $room->code }}" style="width:min(260px,100%);height:auto;border-radius:8px;background:#fff">
				<p class="muted" style="margin:10px 0 0">Scan to join with room code <strong>{{ $room->code }}</strong></p>
			</div>
			<div class="card" style="margin-top:12px;padding:12px">
				<form method="POST" action="{{ route('rooms.control', $room) }}" class="actions">
					@csrf
					<input type="hidden" name="action" value="settings">
					<label style="display:flex;align-items:center;gap:8px">
						<input type="checkbox" name="auto_advance" value="1" @checked($room->auto_advance)>
						Auto-next after timer
					</label>
					<button class="button button-secondary" type="submit">Save timing option</button>
				</form>
				@if ($room->status === 'live' && $currentQuestion)
					<div style="margin-top:14px">
						<div style="display:flex;justify-content:space-between;gap:12px;margin-bottom:8px">
							<strong style="overflow-wrap:anywhere">
								Question {{ $room->current_question + 1 }}: {{ $currentQuestion->question }}
							</strong>
							<strong id="teacherQuestionTimer">{{ $currentQuestion->timer_seconds }}s</strong>
						</div>
						<div style="height:10px;border-radius:999px;background:#1e293b;overflow:hidden">
							<div id="teacherQuestionProgress"
								style="width:100%;height:100%;border-radius:999px;background:#2dd4bf;transition:width .25s linear">
							</div>
						</div>
					</div>
					<div class="actions" style="margin-top:10px">
						<form id="revealResultsForm" method="POST" action="{{ route('rooms.control', $room) }}">
							@csrf
							<input type="hidden" name="action" value="reveal">
							<button class="button button-secondary" type="submit">Show score & leaderboard</button>
						</form>
						<form id="nextQuestionForm" method="POST" action="{{ route('rooms.control', $room) }}">
							@csrf
							<input type="hidden" name="action" value="next">
							<button class="button button-primary" type="submit">Next question</button>
						</form>
					</div>
				@endif
			</div>
		</div>

		<div class="card table-card" id="teacherLeaderboard">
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
							<td>
								@php
									$avatarMap = ['owl' => '🦉', 'fox' => '🦊', 'panda' => '🐼', 'frog' => '🐸', 'lion' => '🦁', 'rocket' => '🚀', 'cat' => '🐱', 'koala' => '🐨'];
								@endphp
								<span style="margin-right:8px">{{ $avatarMap[$participant->avatar] ?? '🦉' }}</span>{{ $participant->nickname }}
							</td>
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
	<style>@keyframes popIn { from { opacity:0; transform:scale(.7) } to { opacity:1; transform:scale(1) } }</style>
	<script>
		let lastTeacherState = {
			status: '{{ $room->status }}',
			question: {{ $room->current_question }},
			results: {{ $room->show_results ? 'true' : 'false' }}
		};
		const avatarMap = {
			owl: '🦉', fox: '🦊', panda: '🐼', frog: '🐸',
			lion: '🦁', rocket: '🚀', cat: '🐱', koala: '🐨'
		};
		const escapeHtml = (value) => String(value).replace(/[&<>"']/g, character => ({
			'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
		})[character]);

		const refreshTeacherLobby = async () => {
			try {
				const response = await fetch('{{ route('rooms.state', $room) }}', { headers: { 'Accept': 'application/json' } });
				if (!response.ok) return;
				const data = await response.json();
				if (data.status !== lastTeacherState.status ||
					data.current_question !== lastTeacherState.question ||
					data.show_results !== lastTeacherState.results) {
					window.location.reload();
					return;
				}
				const count = document.getElementById('participantCount');
				if (count) count.textContent = data.participant_count;

				const lobby = document.getElementById('lobbyAvatars');
				if (lobby) {
					lobby.innerHTML = data.participants.length
						? data.participants.map(participant =>
							`<span title="${escapeHtml(participant.nickname)}" style="display:grid;width:52px;height:52px;place-items:center;border:1px solid #334155;border-radius:14px;background:#09111e;font-size:27px;animation:popIn .35s ease">${avatarMap[participant.avatar] || '🦉'}</span>`
						).join('')
						: '<span class="muted">Students will appear here...</span>';
				}

				const leaderboardBody = document.querySelector('#teacherLeaderboard tbody');
				if (leaderboardBody) {
					leaderboardBody.innerHTML = data.participants.length
						? data.participants.map((participant, index) =>
							`<tr><td>${index + 1}</td><td><span style="margin-right:8px">${avatarMap[participant.avatar] || '🦉'}</span>${escapeHtml(participant.nickname)}</td><td>${participant.score}</td></tr>`
						).join('')
						: '<tr><td colspan="3" class="muted">Waiting for students to join.</td></tr>';
				}
			} catch (_) {}
		};
		refreshTeacherLobby();
		setInterval(refreshTeacherLobby, 2500);

		document.getElementById('copyJoinLink')?.addEventListener('click', async function () {
			const button = this;
			try {
				await navigator.clipboard.writeText(button.dataset.url);
				button.textContent = 'Copied!';
				setTimeout(() => button.textContent = 'Copy link', 1500);
			} catch (_) {
				window.prompt('Copy this join link:', button.dataset.url);
			}
		});

		@if ($room->status === 'live' && $currentQuestion && ! $room->show_results)
			(() => {
				const startedAt = {{ $room->question_started_at?->timestamp ?? 'Math.floor(Date.now() / 1000)' }};
				const timerSeconds = {{ $currentQuestion->timer_seconds }};
				const revealForm = document.getElementById('revealResultsForm');
				const timerElement = document.getElementById('teacherQuestionTimer');
				const progressElement = document.getElementById('teacherQuestionProgress');
				const elapsed = () => Date.now() - startedAt * 1000;
				const timer = setInterval(() => {
					const elapsedMilliseconds = Math.max(0, elapsed());
					const remaining = Math.max(0, timerSeconds - Math.floor(elapsedMilliseconds / 1000));
					const progress = Math.max(0, 100 - (elapsedMilliseconds / (timerSeconds * 1000) * 100));
					if (timerElement) timerElement.textContent = `${remaining}s`;
					if (progressElement) progressElement.style.width = `${progress}%`;

					if (elapsedMilliseconds >= timerSeconds * 1000) {
						clearInterval(timer);
						revealForm?.requestSubmit();
					}
				}, 250);
			})();
		@endif
		@if ($room->status === 'live' && $currentQuestion && $room->show_results && $room->auto_advance)
			setTimeout(() => {
				document.getElementById('nextQuestionForm')?.requestSubmit();
			}, 5000);
		@endif
	</script>
@endsection
