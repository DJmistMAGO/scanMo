@extends('layouts.app')
@section('title', 'Create account')
@section('plain')
	<main class="auth-page">
		<form class="auth-card" method="POST" action="{{ route('register') }}">
			@csrf
			<a href="{{ url('/') }}" class="brand"><span class="brand-mark">Q</span><span>Scan<span
						class="brand-accent">Mo</span></span></a>
			<h1>Create your account</h1>
			<p class="muted" style="margin-top:0">Start creating engaging classroom quizzes.</p>
			@if ($errors->any())
				<div class="error-box">
					@foreach ($errors->all() as $error)
						<div>{{ $error }}</div>
					@endforeach
				</div>
			@endif
			<div class="field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name') }}"
					required autofocus></div>
			<div class="field"><label for="email">Email</label><input id="email" name="email" type="email"
					value="{{ old('email') }}" required></div>
			<div class="field"><label for="password">Password</label><input id="password" name="password" type="password"
					required></div>
			<div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation"
					name="password_confirmation" type="password" required></div>
			<button class="button button-primary" type="submit">Create account</button>
			<p class="muted" style="text-align:center;font-size:13px">Already have an account? <a href="{{ route('login') }}"
					style="color:#5eead4">Log in</a></p>
		</form>
	</main>
@endsection
