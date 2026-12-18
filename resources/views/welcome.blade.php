<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#020617">
	<title>{{ config('app.name', 'ScanMo') }}</title>

	@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
		@vite(['resources/css/app.css', 'resources/js/app.js'])
	@endif

	<style>
		:root {
			color-scheme: dark;
			font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
		}

		* {
			box-sizing: border-box;
		}

		html,
		body {
			min-height: 100%;
			margin: 0;
		}

		body {
			background: #020617;
			color: #f8fafc;
		}

		a {
			color: inherit;
			text-decoration: none;
		}

		.welcome-page {
			position: relative;
			isolation: isolate;
			min-height: 100vh;
			overflow: hidden;
			background-color: #020617;
			background-image:
				linear-gradient(rgba(148, 163, 184, .06) 1px, transparent 1px),
				linear-gradient(90deg, rgba(148, 163, 184, .06) 1px, transparent 1px);
			background-size: 32px 32px;
		}

		.welcome-page::before {
			content: "";
			position: absolute;
			z-index: -1;
			width: 520px;
			height: 520px;
			left: -220px;
			top: 60px;
			border-radius: 999px;
			background: radial-gradient(circle, rgba(45, 212, 191, .16), transparent 68%);
		}

		.shell {
			width: min(1120px, calc(100% - 40px));
			margin: 0 auto;
		}

		.header {
			display: flex;
			align-items: center;
			justify-content: space-between;
			min-height: 78px;
		}

		.brand {
			display: inline-flex;
			align-items: center;
			gap: 12px;
			font-size: 19px;
			font-weight: 800;
		}

		.brand-mark {
			display: grid;
			width: 42px;
			height: 42px;
			place-items: center;
			border: 1px solid rgba(94, 234, 212, .25);
			border-radius: 13px;
			background: rgba(45, 212, 191, .10);
			color: #5eead4;
		}

		.brand-accent {
			color: #5eead4;
		}

		.header-actions,
		.hero-actions {
			display: flex;
			align-items: center;
			gap: 10px;
		}

		.button {
			display: inline-flex;
			min-height: 44px;
			align-items: center;
			justify-content: center;
			border: 1px solid transparent;
			border-radius: 12px;
			padding: 11px 18px;
			font-size: 14px;
			font-weight: 750;
			transition: .18s ease;
		}

		.button-primary {
			background: #2dd4bf;
			color: #020617;
			box-shadow: 0 14px 34px rgba(20, 184, 166, .12);
		}

		.button-primary:hover {
			transform: translateY(-2px);
			background: #5eead4;
		}

		.button-secondary {
			border-color: #334155;
			background: rgba(15, 23, 42, .72);
			color: #e2e8f0;
		}

		.button-secondary:hover {
			border-color: #64748b;
			background: #0f172a;
		}

		.button-ghost {
			color: #cbd5e1;
		}

		.hero {
			display: grid;
			min-height: calc(100vh - 150px);
			grid-template-columns: 1.08fr .92fr;
			align-items: center;
			gap: 44px;
			padding: 38px 0 52px;
		}

		.eyebrow {
			display: inline-flex;
			align-items: center;
			gap: 9px;
			margin-bottom: 18px;
			border: 1px solid rgba(94, 234, 212, .16);
			border-radius: 999px;
			background: rgba(94, 234, 212, .07);
			padding: 7px 12px;
			color: #5eead4;
			font-size: 12px;
			font-weight: 800;
			letter-spacing: .16em;
			text-transform: uppercase;
		}

		.eyebrow-dot {
			width: 6px;
			height: 6px;
			border-radius: 999px;
			background: #5eead4;
			box-shadow: 0 0 12px rgba(94, 234, 212, .9);
		}

		h1 {
			max-width: 650px;
			margin: 0;
			color: #fff;
			font-size: clamp(44px, 6vw, 68px);
			line-height: 1.05;
			letter-spacing: -.04em;
		}

		h1 span {
			color: #5eead4;
		}

		.lead {
			max-width: 590px;
			margin: 22px 0 0;
			color: #94a3b8;
			font-size: 18px;
			line-height: 1.75;
		}

		.hero-actions {
			margin-top: 28px;
		}

		.stats {
			display: grid;
			max-width: 590px;
			grid-template-columns: repeat(3, 1fr);
			gap: 12px;
			margin: 36px 0 0;
			border-top: 1px solid #1e293b;
			padding-top: 22px;
		}

		.stats div {
			min-width: 0;
		}

		.stats dt {
			color: #fff;
			font-size: 17px;
			font-weight: 800;
		}

		.stats dd {
			margin: 5px 0 0;
			color: #64748b;
			font-size: 12px;
		}

		.scanner-card {
			position: relative;
			width: min(100%, 460px);
			justify-self: end;
			border: 1px solid rgba(71, 85, 105, .75);
			border-radius: 28px;
			background: rgba(15, 23, 42, .88);
			box-shadow: 0 28px 70px rgba(0, 0, 0, .38);
			padding: 16px;
		}

		.scanner-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			border-bottom: 1px solid #1e293b;
			padding: 4px 8px 16px;
		}

		.scanner-head p {
			margin: 0;
		}

		.scanner-label {
			color: #64748b;
			font-size: 12px;
		}

		.scanner-status {
			margin-top: 5px !important;
			font-size: 14px;
			font-weight: 750;
		}

		.active {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			border: 1px solid rgba(52, 211, 153, .20);
			border-radius: 999px;
			background: rgba(52, 211, 153, .10);
			padding: 6px 10px;
			color: #6ee7b7;
			font-size: 12px;
			font-weight: 800;
		}

		.active-dot {
			width: 6px;
			height: 6px;
			border-radius: 999px;
			background: #6ee7b7;
		}

		.scan-area {
			position: relative;
			width: min(330px, calc(100% - 32px));
			aspect-ratio: 1;
			margin: 20px auto;
			overflow: hidden;
			border: 1px solid #334155;
			border-radius: 18px;
			background: #020617;
		}

		.corner {
			position: absolute;
			width: 48px;
			height: 48px;
			border-color: #5eead4;
			border-style: solid;
		}

		.corner-tl {
			left: 32px;
			top: 32px;
			border-width: 2px 0 0 2px;
		}

		.corner-tr {
			right: 32px;
			top: 32px;
			border-width: 2px 2px 0 0;
		}

		.corner-bl {
			bottom: 32px;
			left: 32px;
			border-width: 0 0 2px 2px;
		}

		.corner-br {
			right: 32px;
			bottom: 32px;
			border-width: 0 2px 2px 0;
		}

		.scan-line {
			position: absolute;
			left: 14%;
			right: 14%;
			top: 50%;
			height: 1px;
			background: #5eead4;
			box-shadow: 0 0 18px rgba(94, 234, 212, .9);
			animation: scanMove 3s ease-in-out infinite;
		}

		@keyframes scanMove {

			0%,
			100% {
				transform: translateY(-72px);
				opacity: .35;
			}

			50% {
				transform: translateY(72px);
				opacity: 1;
			}
		}

		.qr-icon {
			position: absolute;
			inset: 0;
			display: grid;
			place-items: center;
			color: #334155;
		}

		.upload-button {
			display: flex;
			min-height: 50px;
			align-items: center;
			justify-content: space-between;
			border: 1px solid #334155;
			border-radius: 12px;
			background: rgba(30, 41, 59, .65);
			padding: 12px 16px;
			color: #e2e8f0;
			font-size: 14px;
			font-weight: 750;
		}

		.upload-button:hover {
			border-color: rgba(45, 212, 191, .45);
			color: #5eead4;
		}

		.footer {
			display: flex;
			min-height: 72px;
			align-items: center;
			justify-content: space-between;
			color: #64748b;
			font-size: 12px;
		}

		@media (max-width: 850px) {
			.hero {
				grid-template-columns: 1fr;
				gap: 48px;
				padding-top: 48px;
			}

			.hero-copy {
				text-align: center;
			}

			.lead,
			.stats {
				margin-left: auto;
				margin-right: auto;
			}

			.hero-actions {
				justify-content: center;
			}

			.scanner-card {
				justify-self: center;
			}
		}

		@media (max-width: 560px) {
			.shell {
				width: min(100% - 28px, 1120px);
			}

			.header {
				min-height: 68px;
			}

			.header .button-ghost {
				display: none;
			}

			.hero {
				min-height: auto;
				padding: 28px 0 40px;
			}

			h1 {
				font-size: clamp(38px, 12vw, 52px);
			}

			.lead {
				font-size: 16px;
			}

			.hero-actions {
				flex-direction: column;
			}

			.hero-actions .button {
				width: 100%;
			}

			.stats {
				gap: 7px;
			}

			.stats dt {
				font-size: 14px;
			}

			.stats dd {
				line-height: 1.5;
			}

			.footer span:last-child {
				display: none;
			}
		}
	</style>
</head>

<body>
	<main class="welcome-page">
		<header class="header shell">
			<a href="{{ url('/') }}" class="brand" aria-label="ScanMo home">
				<span class="brand-mark" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none">
						<path d="M8 3H5a2 2 0 0 0-2 2v3M16 3h3a2 2 0 0 1 2 2v3M8 21H5a2 2 0 0 1-2-2v-3M16 21h3a2 2 0 0 0 2-2v-3"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" />
						<path d="M7 12h10" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
					</svg>
				</span>
				<span>Scan<span class="brand-accent">Mo</span></span>
			</a>

			<div class="header-actions">
				@auth
					<a href="{{ url('/dashboard') }}" class="button button-primary">Dashboard</a>
				@else
					@if (Route::has('login'))
						<a href="{{ route('login') }}" class="button button-ghost">Log in</a>
					@endif
					@if (Route::has('register'))
						<a href="{{ route('register') }}" class="button button-primary">Create account</a>
					@else
						<a href="{{ url('/login') }}" class="button button-primary">Get started</a>
					@endif
				@endauth
			</div>
		</header>

		<section class="hero shell">
			<div class="hero-copy">
				<div class="eyebrow">
					<span class="eyebrow-dot"></span>
					Live classroom quizzes
				</div>
				<h1>Play. Learn.<br><span>Compete.</span></h1>
				<p class="lead">
					Create engaging multiple-choice quizzes, compete in live classroom rooms, or let students learn at their own pace.
				</p>

				<div class="hero-actions">
					@auth
						<a href="{{ url('/dashboard') }}" class="button button-primary">Open dashboard</a>
						<a href="{{ url('/quizzes/create') }}" class="button button-secondary">Create a quiz</a>
					@else
						<a href="{{ route('register') }}" class="button button-primary">Start for free</a>
						<a href="{{ url('/join') }}" class="button button-secondary">Join a quiz</a>
					@endauth
				</div>

				<dl class="stats">
					<div>
						<dt>Fast</dt>
						<dd>Instant feedback</dd>
					</div>
					<div>
						<dt>Social</dt>
						<dd>Live leaderboards</dd>
					</div>
					<div>
						<dt>Flexible</dt>
						<dd>Live or self-paced</dd>
					</div>
				</dl>
			</div>

			<div class="scanner-card">
				<div class="scanner-head">
					<div>
						<p class="scanner-label">Quiz preview</p>
						<p class="scanner-status">Ready to play</p>
					</div>
					<span class="active">
						<span class="active-dot"></span>
						Live
					</span>
				</div>

				<div class="scan-area" aria-label="QR scanner preview">
					<span class="corner corner-tl"></span>
					<span class="corner corner-tr"></span>
					<span class="corner corner-bl"></span>
					<span class="corner corner-br"></span>
					<span class="scan-line"></span>
					<div class="qr-icon" aria-hidden="true">
						<svg width="130" height="130" viewBox="0 0 130 130" fill="none">
							<rect x="12" y="12" width="106" height="106" rx="12" stroke="currentColor" stroke-width="8" />
							<rect x="33" y="33" width="20" height="20" rx="3" fill="currentColor" />
							<rect x="77" y="33" width="20" height="20" rx="3" fill="currentColor" />
							<rect x="33" y="77" width="20" height="20" rx="3" fill="currentColor" />
							<path d="M77 77h8v8h-8zM91 77h6v14h-6zM77 91h20v6H77z" fill="currentColor" />
						</svg>
					</div>
				</div>

				<a href="{{ url('/join') }}" class="upload-button">
					<span>Enter room code</span>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M12 16V4M7 9l5-5 5 5M5 20h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"
							stroke-linejoin="round" />
					</svg>
				</a>
			</div>
		</section>

		<footer class="footer shell">
			<span>© {{ date('Y') }} ScanMo</span>
			<span>Safe, fast, and engaging</span>
		</footer>
	</main>
</body>

</html>
