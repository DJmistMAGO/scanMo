@extends('layouts.app')
@section('title', 'Quiz Room')
@section('plain')
	<main class="auth-page">
		<div class="auth-card student-play-card" style="width:min(680px,calc(100% - 28px))">
			@php
				$avatarMap = [
				    'owl' => '🦉',
				    'fox' => '🦊',
				    'panda' => '🐼',
				    'frog' => '🐸',
				    'lion' => '🦁',
				    'rocket' => '🚀',
				    'cat' => '🐱',
				    'koala' => '🐨'
				];
			@endphp
			<div style="display:flex;justify-content:space-between;align-items:center">
				<a href="{{ url('/') }}" class="brand" style="padding:0"><span class="brand-mark">Q</span><span>Scan<span
							class="brand-accent">Mo</span></span></a>
				<span class="badge">{{ $participant->score }} pts</span>
			</div>
			@if ($room->status === 'waiting')
				<div style="padding:42px 8px 20px;text-align:center">
					<div
						style="display:grid;width:92px;height:92px;margin:0 auto 18px;place-items:center;border:3px solid #2dd4bf;border-radius:28px;background:rgba(45,212,191,.10);font-size:52px;animation:floatAvatar 2.2s ease-in-out infinite">
						{{ $avatarMap[$participant->avatar] ?? '🦉' }}
					</div>
					<h1>Get ready, {{ $participant->nickname }}!</h1>
					<p class="muted">You are in. Your nickname and avatar are locked for this quiz.</p>
					<div class="card" style="margin-top:24px;padding:16px;text-align:left">
						<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
							<strong>Players in the lobby</strong>
							<span class="badge badge-waiting" id="studentPlayerCount">{{ $room->participants->count() }} ready</span>
						</div>
						<div id="studentLobby" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(82px,1fr));gap:8px"></div>
					</div>
					<p class="muted" style="margin-top:18px"><span class="live-pulse"></span> Waiting for the teacher to start...</p>
				</div>
			@elseif ($room->status === 'ended')
				@php
					$rank = 1;
					foreach ($room->participants as $index => $leader) {
						if ($leader->id === $participant->id) {
							$rank = $index + 1;
							break;
						}
					}
				@endphp
				<div id="studentScoreCard"
					style="margin:40px auto 20px;padding:32px 24px;text-align:center;border:1px solid #334155;border-radius:20px;background:linear-gradient(145deg,#111c2e,#09111e)">
					<div
						style="display:grid;width:82px;height:82px;margin:0 auto 16px;place-items:center;border-radius:24px;background:rgba(45,212,191,.12);font-size:48px">
						{{ $avatarMap[$participant->avatar] ?? '🦉' }}
					</div>
					<p class="muted" style="margin:0;text-transform:uppercase;letter-spacing:.12em;font-size:12px;font-weight:800">
						{{ $room->quiz->title }}</p>
					<h1 style="margin:8px 0">Quiz complete!</h1>
					<p class="muted" style="margin:0 0 22px">{{ $participant->nickname }}</p>
					<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px">
						<div class="card" style="padding:14px 8px">
							<span class="muted" style="font-size:12px">Score</span>
							<strong style="display:block;margin-top:5px;font-size:24px;color:#5eead4">{{ $participant->score }}</strong>
						</div>
						<div class="card" style="padding:14px 8px">
							<span class="muted" style="font-size:12px">Rank</span>
							<strong style="display:block;margin-top:5px;font-size:24px">#{{ $rank }}</strong>
						</div>
						<div class="card" style="padding:14px 8px">
							<span class="muted" style="font-size:12px">Correct</span>
							<strong style="display:block;margin-top:5px;font-size:24px">{{ $participant->correct_answers }}</strong>
						</div>
					</div>
				</div>
				<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px">
					<button id="saveScoreImage" class="button button-primary" type="button">Download result</button>
					<form method="POST" action="{{ route('play.exit', $room) }}">
						@csrf
						<button class="button button-secondary" type="submit" style="width:100%">Exit quiz room</button>
					</form>
				</div>
			@elseif (!$question)
				<div style="padding:70px 20px;text-align:center">
					<h1>Nice work!</h1>
					<p class="muted">There are no more questions.</p>
				</div>
			@elseif ($room->show_results)
				<div style="margin-top:28px">
					<h1>Question results</h1>
					<p class="muted">{{ $question->question }}</p>
					<div class="card" style="padding:14px;margin:14px 0">
						@foreach ($question->choices as $index => $choice)
							<div style="padding:8px 0;color:{{ in_array($index, $question->correct_answer_indices ?? [$question->correct_answer_index], true) ? '#6ee7b7' : '#cbd5e1' }}">
								{{ chr(65 + $index) }}. {{ $choice }}
								@if (in_array($index, $question->correct_answer_indices ?? [$question->correct_answer_index], true))
									<strong> — Correct</strong>
								@endif
							</div>
						@endforeach
						@if ($question->answer_type === 'identification')
							<div style="padding:8px 0;color:#6ee7b7"><strong>Correct answer:</strong> {{ $question->correct_answer_text }}</div>
						@endif
						@if ($question->explanation)
							<p class="muted" style="margin-bottom:0">{{ $question->explanation }}</p>
						@endif
					</div>
					<h2>Leaderboard</h2>
					@foreach ($room->participants as $index => $leader)
						<div style="display:flex;justify-content:space-between;border-bottom:1px solid #1e293b;padding:10px 0">
							<span>{{ $index + 1 }}. <span
									style="margin-right:6px">{{ $avatarMap[$leader->avatar] ?? '🦉' }}</span>{{ $leader->nickname }}</span>
							<strong>{{ $leader->score }} pts</strong>
						</div>
					@endforeach
				</div>
			@else
				<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-top:34px">
					<h1 style="margin:0;flex:1">{{ $question->question }}</h1>
					<div id="questionTimer"
						style="display:grid;width:82px;height:82px;flex:0 0 82px;place-items:center;border:6px solid #2dd4bf;border-radius:50%;background:#09111e;color:#5eead4;font-size:20px;font-weight:900"
						aria-live="polite"> {{ $question->timer_seconds }}s
					</div>
				</div>
				@if ($question->answer_type === 'identification')
					<form id="identification-answer-form" method="POST" action="{{ route('play.answer', $room) }}" style="margin-top:24px">
						@csrf
						<input type="hidden" name="question_id" value="{{ $question->id }}">
						<input type="hidden" name="response_time_ms" class="response-time" value="0">
						<div class="field">
							<label for="selected_answer_text">Your answer</label>
							<input id="selected_answer_text" name="selected_answer_text" maxlength="500" required autocomplete="off">
						</div>
						<button id="identification-lock-button" class="button button-primary" type="button" style="width:100%">Lock in answer</button>
					</form>
				@elseif ($question->answer_type === 'multiple')
					<form id="multiple-answer-form" method="POST" action="{{ route('play.answer', $room) }}" style="margin-top:24px">
						@csrf
						<input type="hidden" name="question_id" value="{{ $question->id }}">
						<input type="hidden" name="response_time_ms" class="response-time" value="0">
						<p class="muted" style="margin-bottom:10px">Select {{ count($question->correct_answer_indices ?? []) }} correct answers.</p>
						<div class="grid-2">
							@foreach ($question->choices as $index => $choice)
								<label class="multiple-choice button button-secondary" style="display:flex;align-items:center;min-height:64px;width:100%;cursor:pointer">
									<input type="checkbox" name="selected_answer_indices[]" value="{{ $index }}" style="margin-right:10px">
									<span>{{ chr(65 + $index) }}. {{ $choice }}</span>
								</label>
							@endforeach
						</div>
					</form>
				@else
					<form id="single-answer-form" method="POST" action="{{ route('play.answer', $room) }}" style="margin-top:24px">
						@csrf
						<input type="hidden" name="question_id" value="{{ $question->id }}">
						<input type="hidden" name="selected_answer_index" id="selected-answer-index" value="">
						<input type="hidden" name="response_time_ms" class="response-time" value="0">
						<div class="grid-2">
						@foreach ($question->choices as $index => $choice)
							<button class="button button-secondary single-answer-button" data-answer-index="{{ $index }}" style="min-height:64px;width:100%" type="button">{{ chr(65 + $index) }}.
								{{ $choice }}</button>
						@endforeach
						</div>
					</form>
				@endif
			@endif
		</div>
	</main>
	<script>
		const studentAvatarMap = {
			owl: '🦉',
			fox: '🦊',
			panda: '🐼',
			frog: '🐸',
			lion: '🦁',
			rocket: '🚀',
			cat: '🐱',
			koala: '🐨'
		};
		const escapeStudentHtml = (value) => String(value).replace(/[&<>"']/g, character => ({
			'&': '&amp;',
			'<': '&lt;',
			'>': '&gt;',
			'"': '&quot;',
			"'": '&#039;'
		})[character]);

		const singleAnswerForm = document.getElementById('single-answer-form');
		if (singleAnswerForm) {
			singleAnswerForm.querySelectorAll('.single-answer-button').forEach(button => {
				button.addEventListener('click', () => {
					const selectedIndex = button.dataset.answerIndex;
					document.getElementById('selected-answer-index').value = selectedIndex;
					singleAnswerForm.querySelectorAll('.single-answer-button').forEach(option => {
						option.disabled = true;
						option.classList.add(option === button ? 'button-primary' : 'button-secondary');
						option.classList.remove(option === button ? 'button-secondary' : 'button-primary');
					});
				});
			});
		}

		const multipleAnswerForm = document.getElementById('multiple-answer-form');
		if (multipleAnswerForm) {
			const checkboxes = Array.from(multipleAnswerForm.querySelectorAll('input[type="checkbox"]'));
			const targetCount = {{ count($question->correct_answer_indices ?? []) }};
			const updateMultipleSelection = () => {
				const selectedCount = checkboxes.filter(checkbox => checkbox.checked).length;
				checkboxes.forEach(checkbox => {
					const label = checkbox.closest('.multiple-choice');
					if (checkbox.checked) {
						label.classList.add('button-primary');
						label.classList.remove('button-secondary');
						checkbox.disabled = false;
					} else {
						label.classList.add('button-secondary');
						label.classList.remove('button-primary');
						checkbox.disabled = selectedCount >= targetCount;
					}
				});
			};
			checkboxes.forEach(checkbox => checkbox.addEventListener('change', updateMultipleSelection));
		}

		const identificationForm = document.getElementById('identification-answer-form');
		if (identificationForm) {
			const lockButton = document.getElementById('identification-lock-button');
			lockButton?.addEventListener('click', () => {
				const input = identificationForm.querySelector('input[name="selected_answer_text"]');
				if (input.value.trim() === '') {
					input.focus();
					return;
				}
				input.readOnly = true;
				lockButton.disabled = true;
				lockButton.textContent = 'Answer locked';
			});
		}
		let lastStudentState = {
			status: '{{ $room->status }}',
			question: {{ $room->current_question }},
			results: {{ $room->show_results ? 'true' : 'false' }}
		};

		const refreshStudentRoom = async () => {
			try {
				const response = await fetch('{{ route('play.state', $room) }}', {
					headers: {
						'Accept': 'application/json'
					}
				});
				if (!response.ok) return;
				const data = await response.json();

				if (data.status !== lastStudentState.status ||
					data.current_question !== lastStudentState.question ||
					data.show_results !== lastStudentState.results) {
					window.location.reload();
					return;
				}

				const lobby = document.getElementById('studentLobby');
				const count = document.getElementById('studentPlayerCount');
				if (count) count.textContent = `${data.participant_count} ready`;
				if (lobby) {
					lobby.innerHTML = data.participants.map(participant =>
						`<div style="text-align:center;padding:8px 4px;border-radius:12px;background:#09111e"><div style="font-size:28px">${studentAvatarMap[participant.avatar] || '🦉'}</div><div style="margin-top:4px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px;font-weight:800">${escapeStudentHtml(participant.nickname)}</div></div>`
					).join('');
				}
			} catch (_) {}
		};
		refreshStudentRoom();
		setInterval(refreshStudentRoom, 2500);
	</script>
	<style>
		@keyframes floatAvatar {

			0%,
			100% {
				transform: translateY(0) rotate(-2deg);
			}

			50% {
				transform: translateY(-8px) rotate(2deg);
			}
		}

		@keyframes popIn {
			from {
				opacity: 0;
				transform: scale(.7)
			}

			to {
				opacity: 1;
				transform: scale(1)
			}
		}

		.live-pulse {
			display: inline-block;
			width: 8px;
			height: 8px;
			margin-right: 7px;
			border-radius: 999px;
			background: #2dd4bf;
			box-shadow: 0 0 0 rgba(45, 212, 191, .5);
			animation: pulse 1.5s infinite
		}

		@keyframes pulse {
			70% {
				box-shadow: 0 0 0 8px rgba(45, 212, 191, 0);
			}

			100% {
				box-shadow: 0 0 0 0 rgba(45, 212, 191, 0);
			}
		}
	</style>
	@if (!$room->show_results && $room->status === 'live' && $question)
		<script>
			const startedAt = {{ $room->question_started_at?->timestamp ?? 'Math.floor(Date.now() / 1000)' }};
			const timerSeconds = {{ $question->timer_seconds }};
			const timerElement = document.getElementById('questionTimer');
			const startedMilliseconds = startedAt * 1000;
			let timerExpired = false;

			const updateQuestionTimer = () => {
				const elapsed = Math.max(0, Date.now() - startedMilliseconds);
				const remaining = Math.max(0, timerSeconds - Math.floor(elapsed / 1000));
				if (timerElement) {
					timerElement.textContent = `${remaining}s`;
					timerElement.setAttribute('aria-label', `${remaining} seconds remaining`);
					const progress = remaining / timerSeconds;
					const color = remaining <= 5 ? '#f87171' : remaining <= 10 ? '#fbbf24' : '#2dd4bf';
					const angle = Math.max(0, progress * 360);
					timerElement.style.border = '6px solid #334155';
					timerElement.style.background = `radial-gradient(circle,#09111e 58%,transparent 60%),conic-gradient(${color} ${angle}deg,#334155 ${angle}deg)`;
					timerElement.style.color = color;
				}
				document.querySelectorAll('.response-time').forEach(input => {
					input.value = Math.min(elapsed, timerSeconds * 1000);
				});
				if (elapsed >= timerSeconds * 1000 && !timerExpired) {
					timerExpired = true;
					document.querySelectorAll('.grid-2 button').forEach(button => button.disabled = true);

					const singleForm = document.getElementById('single-answer-form');
					const multipleForm = document.getElementById('multiple-answer-form');
					const identificationForm = document.getElementById('identification-answer-form');

					if (singleForm) {
						const selectedIndex = document.getElementById('selected-answer-index')?.value;
						if (selectedIndex !== '') {
							singleForm.querySelectorAll('button').forEach(button => button.disabled = true);
							singleForm.requestSubmit();
						}
					} else if (multipleForm) {
						const selectedCount = multipleForm.querySelectorAll('input[type="checkbox"]:checked').length;
						if (selectedCount > 0) {
							multipleForm.querySelectorAll('input[type="checkbox"]').forEach(control => control.disabled = false);
							multipleForm.requestSubmit();
						}
					} else if (identificationForm) {
						const input = identificationForm.querySelector('input[name="selected_answer_text"]');
						if (input?.value.trim()) {
							input.readOnly = true;
							identificationForm.requestSubmit();
						}
					}
					setTimeout(() => window.location.reload(), 750);
				}
			};

			updateQuestionTimer();
			setInterval(updateQuestionTimer, 250);
		</script>
	@endif
	@if ($room->status === 'ended')
		<script>
			const downloadCanvasImage = () => {
				const canvas = document.createElement('canvas');
				canvas.width = 900;
				canvas.height = 600;
				const context = canvas.getContext('2d');

				context.fillStyle = '#08111f';
				context.fillRect(0, 0, canvas.width, canvas.height);
				context.fillStyle = '#0f1928';
				context.roundRect(50, 50, 800, 500, 24);
				context.fill();
				context.strokeStyle = '#334155';
				context.stroke();

				context.fillStyle = '#94a3b8';
				context.font = '700 22px system-ui';
				context.textAlign = 'center';
				context.fillText(@json($room->quiz->title).toUpperCase(), 450, 125);
				context.fillStyle = '#f8fafc';
				context.font = '900 48px system-ui';
				context.fillText('QUIZ COMPLETE!', 450, 205);
				context.fillStyle = '#5eead4';
				context.font = '800 72px system-ui';
				context.fillText('{{ $participant->score }} pts', 450, 305);
				context.fillStyle = '#cbd5e1';
				context.font = '700 30px system-ui';
				context.fillText(@json($participant->nickname), 450, 365);
				context.fillStyle = '#94a3b8';
				context.font = '700 24px system-ui';
				context.fillText('{{ $participant->correct_answers }} correct  •  Rank #{{ $rank }}', 450, 430);
				context.fillStyle = '#94a3b8';
				context.font = '600 20px system-ui';
				context.fillText('ScanMo', 450, 505);

				const link = document.createElement('a');
				link.download = 'scanmo-score.png';
				link.href = canvas.toDataURL('image/png');
				link.click();
			};

			document.getElementById('saveScoreImage')?.addEventListener('click', downloadCanvasImage);
		</script>
	@endif
@endsection
