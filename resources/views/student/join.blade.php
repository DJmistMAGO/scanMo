@extends('layouts.app')
@section('title', 'Join Quiz')
@section('plain')
	<main class="auth-page">
		<form class="auth-card join-card" method="POST" action="{{ route('join') }}">
			@csrf
			<a href="{{ url('/') }}" class="brand"><span class="brand-mark">Q</span><span>Scan<span
						class="brand-accent">Mo</span></span></a>
			<h1>Join a quiz</h1>
			<p class="muted" style="margin-top:0">Enter the room code from your teacher.</p>
			@if ($errors->any())
				<div class="error-box">
					@foreach ($errors->all() as $error)
						<div>{{ $error }}</div>
					@endforeach
				</div>
			@endif
			<div class="field"><label for="code">Room code</label><input id="code" name="code"
					value="{{ old('code', $code) }}" maxlength="6"
					style="text-transform:uppercase;letter-spacing:.18em;text-align:center;font-weight:800" required autofocus></div>
			<div class="field"><label for="nickname">Nickname</label><input id="nickname" name="nickname"
					value="{{ old('nickname') }}" maxlength="30" required></div>
			<fieldset class="avatar-picker">
				<legend>Choose your avatar</legend>
				@php
					$avatars = [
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
				<div class="avatar-grid">
					@foreach ($avatars as $value => $emoji)
						<label class="avatar-option">
							<input type="radio" name="avatar" value="{{ $value }}" @checked(old('avatar', 'owl') === $value)>
							<span class="avatar-emoji" aria-hidden="true">{{ $emoji }}</span>
						</label>
					@endforeach
				</div>
			</fieldset>
			<button class="button button-primary" type="submit">Join room</button>
		</form>
	</main>
	<style>
		.join-card {
			width: min(520px, calc(100% - 28px));
		}

		.avatar-picker {
			margin: 4px 0 18px;
			border: 0;
			padding: 0;
		}

		.avatar-picker legend {
			margin-bottom: 9px;
			color: #cbd5e1;
			font-size: 13px;
			font-weight: 800;
		}

		.avatar-grid {
			display: grid;
			grid-template-columns: repeat(4, 1fr);
			gap: 8px;
		}

		.avatar-option {
			cursor: pointer;
		}

		.avatar-option input {
			position: absolute;
			opacity: 0;
			pointer-events: none;
		}

		.avatar-emoji {
			display: grid;
			height: 58px;
			place-items: center;
			border: 2px solid #334155;
			border-radius: 14px;
			background: #09111e;
			font-size: 31px;
			transition: .16s ease;
		}

		.avatar-option input:checked+.avatar-emoji {
			border-color: #2dd4bf;
			background: rgba(45, 212, 191, .12);
			transform: translateY(-3px) scale(1.03);
			box-shadow: 0 10px 24px rgba(45, 212, 191, .12);
		}

		.avatar-option input:focus-visible+.avatar-emoji {
			outline: 3px solid rgba(94, 234, 212, .25);
		}

		@media (max-width: 480px) {
			.join-card {
				margin: 14px 0;
			}

			.avatar-grid {
				grid-template-columns: repeat(4, 1fr);
			}

			.avatar-emoji {
				height: 52px;
				font-size: 27px;
			}
		}
	</style>
@endsection
