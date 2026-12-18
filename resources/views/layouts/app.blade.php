<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#08111f">
	<title>@yield('title', 'ScanMo')</title>
	@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
		@vite(['resources/css/app.css', 'resources/js/app.js'])
	@endif
	<style>
		:root {
			color-scheme: dark;
			font-family: Inter, ui-sans-serif, system-ui, sans-serif;
		}

		* {
			box-sizing: border-box;
		}

		body {
			margin: 0;
			min-height: 100vh;
			background: #08111f;
			color: #f8fafc;
		}

		a {
			color: inherit;
			text-decoration: none;
		}

		.app-shell {
			display: grid;
			min-height: 100vh;
			grid-template-columns: 230px 1fr;
		}

		.sidebar {
			position: sticky;
			top: 0;
			height: 100vh;
			border-right: 1px solid #1e293b;
			background: #0b1422;
			padding: 22px 16px;
		}

		.brand {
			display: flex;
			align-items: center;
			gap: 10px;
			padding: 2px 8px 22px;
			font-size: 20px;
			font-weight: 800;
		}

		.brand-mark {
			display: grid;
			width: 38px;
			height: 38px;
			place-items: center;
			border-radius: 11px;
			background: rgba(45, 212, 191, .12);
			color: #5eead4;
		}

		.brand-accent {
			color: #5eead4;
		}

		.nav a {
			display: flex;
			align-items: center;
			gap: 10px;
			margin: 3px 0;
			border-radius: 10px;
			padding: 11px 12px;
			color: #94a3b8;
			font-size: 14px;
			font-weight: 700;
		}

		.nav a:hover,
		.nav a.active {
			background: #142136;
			color: #5eead4;
		}

		.sidebar-user {
			position: absolute;
			right: 16px;
			bottom: 18px;
			left: 16px;
			border-top: 1px solid #1e293b;
			padding-top: 14px;
		}

		.main {
			min-width: 0;
		}

		.topbar {
			display: flex;
			height: 74px;
			align-items: center;
			justify-content: space-between;
			border-bottom: 1px solid #1e293b;
			padding: 0 34px;
		}

		.topbar h1 {
			margin: 0;
			font-size: 21px;
		}

		.content {
			width: min(1120px, calc(100% - 68px));
			margin: 0 auto;
			padding: 34px 0 60px;
		}

		.button {
			display: inline-flex;
			min-height: 42px;
			align-items: center;
			justify-content: center;
			gap: 8px;
			border: 1px solid transparent;
			border-radius: 10px;
			padding: 9px 15px;
			background: transparent;
			color: #e2e8f0;
			font: inherit;
			font-size: 14px;
			font-weight: 800;
			cursor: pointer;
		}

		.button-primary {
			background: #2dd4bf;
			color: #07111f;
		}

		.button-primary:hover {
			background: #5eead4;
		}

		.button-secondary {
			border-color: #334155;
			background: #111c2e;
		}

		.button-danger {
			border-color: rgba(248, 113, 113, .25);
			color: #fca5a5;
		}

		.card {
			border: 1px solid #1e293b;
			border-radius: 16px;
			background: #0f1928;
		}

		.grid-3 {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: 16px;
		}

		.grid-2 {
			display: grid;
			grid-template-columns: repeat(2, 1fr);
			gap: 16px;
		}

		.stat {
			padding: 20px;
		}

		.stat strong {
			display: block;
			margin-top: 7px;
			font-size: 30px;
		}

		.muted {
			color: #94a3b8;
		}

		.table-card {
			overflow: hidden;
		}

		table {
			width: 100%;
			border-collapse: collapse;
		}

		th,
		td {
			border-bottom: 1px solid #1e293b;
			padding: 14px 16px;
			text-align: left;
		}

		th {
			color: #94a3b8;
			font-size: 12px;
			text-transform: uppercase;
			letter-spacing: .08em;
		}

		.badge {
			display: inline-flex;
			border-radius: 999px;
			padding: 5px 9px;
			background: #1e293b;
			color: #cbd5e1;
			font-size: 12px;
			font-weight: 800;
			text-transform: capitalize;
		}

		.badge-published,
		.badge-live {
			background: rgba(52, 211, 153, .12);
			color: #6ee7b7;
		}

		.badge-draft,
		.badge-waiting {
			background: rgba(251, 191, 36, .12);
			color: #fcd34d;
		}

		.alert {
			margin-bottom: 18px;
			border: 1px solid rgba(52, 211, 153, .22);
			border-radius: 10px;
			background: rgba(52, 211, 153, .08);
			padding: 12px 14px;
			color: #a7f3d0;
		}

		.error-box {
			margin-bottom: 18px;
			border: 1px solid rgba(248, 113, 113, .25);
			border-radius: 10px;
			background: rgba(127, 29, 29, .18);
			padding: 12px 14px;
			color: #fecaca;
		}

		.form-card {
			max-width: 720px;
			padding: 24px;
		}

		.field {
			margin-bottom: 16px;
		}

		.field label {
			display: block;
			margin-bottom: 7px;
			color: #cbd5e1;
			font-size: 13px;
			font-weight: 800;
		}

		.field input,
		.field textarea,
		.field select {
			width: 100%;
			border: 1px solid #334155;
			border-radius: 10px;
			background: #09111e;
			padding: 11px 12px;
			color: #fff;
			font: inherit;
		}

		.field textarea {
			min-height: 100px;
			resize: vertical;
		}

		.actions {
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
		}

		.auth-page {
			display: grid;
			min-height: 100vh;
			place-items: center;
			background-image: linear-gradient(rgba(148, 163, 184, .05) 1px, transparent 1px), linear-gradient(90deg, rgba(148, 163, 184, .05) 1px, transparent 1px);
			background-size: 32px 32px;
		}

		.auth-card {
			width: min(420px, calc(100% - 28px));
			border: 1px solid #1e293b;
			border-radius: 18px;
			background: #0f1928;
			padding: 28px;
			box-shadow: 0 30px 70px rgba(0, 0, 0, .28);
		}

		.auth-card h1 {
			margin: 14px 0 8px;
		}

		.auth-card .button {
			width: 100%;
		}

		.auth-card .brand {
			padding-left: 0;
		}

		@media (max-width: 900px) {
			.app-shell {
				display: block;
			}

			.sidebar {
				position: static;
				width: 100%;
				height: auto;
				border-right: 0;
				border-bottom: 1px solid #1e293b;
			}

			.nav {
				display: flex;
				overflow-x: auto;
			}

			.nav a {
				white-space: nowrap;
			}

			.sidebar-user {
				display: none;
			}

			.content {
				width: calc(100% - 28px);
			}

			.topbar {
				height: 62px;
				padding: 0 14px;
			}

			.grid-3 {
				grid-template-columns: 1fr;
			}

			.grid-2 {
				grid-template-columns: 1fr;
			}
		}
	</style>
</head>

<body>
	@hasSection('plain')
		@yield('plain')
	@else
		<div class="app-shell">
			<aside class="sidebar">
				<a href="{{ url('/') }}" class="brand">
					<span class="brand-mark">Q</span>
					<span>Scan<span class="brand-accent">Mo</span></span>
				</a>
				<nav class="nav">
					<a href="{{ route('dashboard') }}">Dashboard</a>
					<a href="{{ route('quizzes.index') }}">Quiz Library</a>
					<a href="{{ route('join') }}">Join a Quiz</a>
				</nav>
				<div class="sidebar-user">
					<p class="muted" style="margin:0 0 8px;font-size:12px">{{ auth()->user()->email }}</p>
					<form method="POST" action="{{ route('logout') }}">
						@csrf
						<button class="button button-secondary" type="submit">Log out</button>
					</form>
				</div>
			</aside>
			<main class="main">
				<header class="topbar">
					<h1>@yield('title', 'ScanMo')</h1>
					<a href="{{ route('quizzes.create') }}" class="button button-primary">Create quiz</a>
				</header>
				<div class="content">
					@if (session('success'))
						<div class="alert">{{ session('success') }}</div>
					@endif
					@if ($errors->any())
						<div class="error-box">
							@foreach ($errors->all() as $error)
								<div>{{ $error }}</div>
							@endforeach
						</div>
					@endif
					@yield('content')
				</div>
			</main>
		</div>
	@endif
</body>

</html>
