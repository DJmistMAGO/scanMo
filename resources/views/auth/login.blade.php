@extends('layouts.app')
@section('title', 'Log in')
@section('plain')
	<main class="auth-page">
		<form class="auth-card" method="POST" action="{{ route('login') }}">
			@csrf
			<a href="{{ url('/') }}" class="brand"><span class="brand-mark">Q</span><span>Scan<span
						class="brand-accent">Mo</span></span></a>
			<h1>Welcome back</h1>
			<p class="muted" style="margin-top:0">Log in to manage your quizzes.</p>
			@if ($errors->any())
				<div class="error-box">
					@foreach ($errors->all() as $error)
						<div>{{ $error }}</div>
					@endforeach
				</div>
			@endif
			<div class="field"><label for="email">Email</label><input id="email" name="email" type="email"
					value="{{ old('email') }}" required autofocus></div>
			<div class="field"><label for="password">Password</label><input id="password" name="password" type="password"
					required></div>
			<button class="button button-primary" type="submit">Log in</button>
			<p class="muted" style="text-align:center;font-size:13px">New to ScanMo? <a href="{{ route('register') }}"
					style="color:#5eead4">Create an account</a></p>
		</form>
	</main>
@endsection
