<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) · {{ config('app.name') }}</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #342b35;
            --muted: #7d7480;
            --paper: #fffaf6;
            --accent: #b9654d;
            --accent-dark: #8e4939;
            --accent-soft: #f8e9df;
            --line: #ede4df;
            --coral: #e77e67;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); }
        a { color: inherit; }
        button, input { font: inherit; }
        .shell { min-height: 100vh; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 18px max(24px, calc((100vw - 1120px) / 2)); border-bottom: 1px solid var(--line); background: rgba(255,255,255,.82); }
        .brand { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font-weight: 800; letter-spacing: -.04em; font-size: 19px; }
        .brand-mark { display: grid; width: 36px; height: 36px; place-items: center; border-radius: 12px; background: var(--accent-soft); font-size: 20px; }
        .nav { display: flex; align-items: center; gap: 18px; color: var(--muted); font-size: 14px; }
        .nav a { text-decoration: none; }
        .nav a:hover { color: var(--accent-dark); }
        .nav form { margin: 0; }
        .nav button { padding: 0; border: 0; background: none; color: inherit; cursor: pointer; }
        .container { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
        .button { display: inline-flex; justify-content: center; align-items: center; gap: 8px; min-height: 46px; padding: 0 20px; border: 1px solid transparent; border-radius: 14px; background: var(--accent); color: white; text-decoration: none; font-weight: 700; cursor: pointer; transition: transform .18s, background .18s; }
        .button:hover { background: var(--accent-dark); transform: translateY(-1px); }
        .button.is-loading::after { width: 13px; height: 13px; border: 2px solid currentColor; border-right-color: transparent; border-radius: 50%; content: ""; animation: garden-button-spin .7s linear infinite; }
        .button:disabled { cursor: wait; opacity: .8; }
        @keyframes garden-button-spin { to { transform: rotate(360deg); } }
        .button.secondary { background: white; border-color: var(--line); color: var(--ink); }
        .button.small { min-height: 38px; padding: 0 14px; border-radius: 11px; font-size: 13px; }
        .eyebrow { color: var(--accent); text-transform: uppercase; letter-spacing: .14em; font-size: 11px; font-weight: 800; }
        .muted { color: var(--muted); }
        .hero { display: grid; grid-template-columns: 1.05fr .95fr; align-items: center; gap: 72px; min-height: 590px; padding: 62px 0 74px; }
        .hero h1 { max-width: 620px; margin: 16px 0 18px; font-size: clamp(42px, 6vw, 72px); letter-spacing: -.065em; line-height: .99; }
        .hero p { max-width: 500px; color: var(--muted); font-size: 17px; line-height: 1.75; }
        .actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 27px; }
        .egg-art { position: relative; display: grid; min-height: 360px; place-items: center; overflow: hidden; border: 1px solid #f0e2d9; border-radius: 36px; background: radial-gradient(circle at 50% 42%, #fff8ed 0, #f6e8df 52%, #e9e4ed 100%); }
        .egg-interaction { position: relative; display: grid; width: 100%; min-height: 330px; place-items: center; overflow: hidden; touch-action: pan-y; }
        .egg-scene-stars { position: absolute; inset: 0; color: #bd8d83; }
        .egg-scene-stars span { position: absolute; animation: star-glimmer 2.8s ease-in-out infinite; }
        .egg-scene-stars span:nth-child(1) { top: 20%; left: 22%; font-size: 22px; }
        .egg-scene-stars span:nth-child(2) { top: 34%; right: 21%; font-size: 17px; animation-delay: .6s; }
        .egg-scene-stars span:nth-child(3) { bottom: 25%; left: 28%; font-size: 14px; animation-delay: 1.1s; }
        .egg-scene-floor { position: absolute; bottom: 65px; width: 150px; height: 30px; border-radius: 50%; background: rgba(100, 72, 70, .16); filter: blur(9px); }
        .egg-canvas { position: absolute; inset: 0; z-index: 1; display: block; width: 100%; height: 100%; cursor: grab; touch-action: none; }
        .egg-canvas.is-dragging { cursor: grabbing; }
        .egg-unavailable { position: absolute; z-index: 2; inset: 50% 12px auto; margin: 0; color: #766b64; text-align: center; font-size: 13px; transform: translateY(-50%); }
        .egg-scene-hint { position: absolute; z-index: 2; right: 10px; bottom: 10px; left: 10px; margin: 0; color: #627364; text-align: center; font-size: 12px; }
        .egg-care-scene { margin: 8px 0 18px; border: 1px solid #f0e2d9; border-radius: 22px; background: radial-gradient(circle at 50% 38%, #fffaf3 0, #f7eee7 56%, #ece8ef 100%); }
        @keyframes star-glimmer { 50% { opacity: .4; transform: scale(.8); } }
        .feature-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; padding: 12px 0 74px; }
        .feature { padding: 24px; border: 1px solid var(--line); border-radius: 20px; background: white; }
        .feature-icon { display: grid; width: 42px; height: 42px; place-items: center; border-radius: 14px; background: var(--accent-soft); font-size: 20px; }
        .feature h3 { margin: 16px 0 8px; font-size: 17px; }
        .feature p { margin: 0; color: var(--muted); font-size: 14px; line-height: 1.65; }
        .page { padding: 50px 0 76px; }
        .page-heading { display: flex; justify-content: space-between; align-items: end; gap: 20px; margin-bottom: 28px; }
        .page-heading h1 { margin: 8px 0 4px; font-size: clamp(32px, 4vw, 46px); letter-spacing: -.05em; }
        .page-heading p { margin: 0; color: var(--muted); }
        .section-title { margin: 38px 0 18px; font-size: 21px; letter-spacing: -.03em; }
        .egg-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .card { border: 1px solid var(--line); border-radius: 20px; background: white; box-shadow: 0 10px 24px rgba(40,55,43,.035); }
        .egg-card { padding: 20px; }
        .egg-card-head { display: flex; align-items: center; gap: 14px; }
        .egg-icon { display: grid; width: 58px; height: 58px; flex: 0 0 auto; place-items: center; border-radius: 18px; background: var(--accent-soft); font-size: 30px; }
        .egg-card h3 { margin: 0 0 4px; font-size: 17px; }
        .egg-card p { color: var(--muted); font-size: 13px; line-height: 1.6; }
        .egg-card form { margin-top: 16px; }
        .garden-card { padding: 24px; }
        .garden-card-top { display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .garden-title { display: flex; align-items: center; gap: 15px; }
        .garden-title .egg-icon { width: 70px; height: 70px; font-size: 36px; }
        .garden-title h2 { margin: 0 0 5px; font-size: 21px; }
        .garden-title p { margin: 0; color: var(--muted); font-size: 13px; }
        .tag { padding: 7px 10px; border-radius: 99px; background: #f8eee8; color: var(--accent-dark); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; }
        .progress-wrap { margin: 23px 0 18px; }
        .progress-label { display: flex; justify-content: space-between; margin-bottom: 9px; color: var(--muted); font-size: 12px; font-weight: 700; }
        .progress-track { height: 9px; overflow: hidden; border-radius: 10px; background: #edf0e9; }
        .progress-fill { height: 100%; border-radius: inherit; background: linear-gradient(90deg, #9db88e, #597b60); transition: width .3s ease; }
        .stat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .stat { padding: 12px; border-radius: 14px; background: #f8f8f3; }
        .stat-label { display: flex; justify-content: space-between; color: var(--muted); font-size: 11px; }
        .stat-track { height: 5px; margin-top: 8px; overflow: hidden; border-radius: 10px; background: #e6e9df; }
        .stat-track span { display: block; height: 100%; border-radius: inherit; background: #85a27d; }
        .stat-track span.hunger-level { background: var(--coral); }
        .pet-status { margin-top: 16px; padding: 18px; border: 1px solid var(--line); border-radius: 17px; background: #fcfcf8; }
        .pet-status .placement-heading h3 { margin: 0 0 5px; font-size: 16px; }
        .pet-status .placement-heading p { margin: 0; color: var(--muted); font-size: 12px; }
        .pet-stat-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 9px; margin-top: 14px; }
        .pet-model-stage { display: grid; width: min(340px, 46%); height: 290px; flex: 0 0 min(340px, 46%); place-items: center; }
        .pet-model-viewer { position: relative; width: 100%; height: 100%; overflow: hidden; border: 1px solid rgba(212, 193, 169, .6); border-radius: 20px; background: radial-gradient(ellipse at 50% 76%, #f7eddc 0, #fffaf3 55%, #f5e9dd 100%); }
        .pet-model-viewer--memorial { background: radial-gradient(ellipse at 50% 75%, #d7ddc9 0, #edf0e7 56%, #f3efe7 100%); }
        .pet-model-viewer canvas { position: absolute; inset: 0; display: block; width: 100%; height: 100%; cursor: grab; touch-action: none; }
        .pet-model-viewer canvas.is-dragging { cursor: grabbing; }
        .pet-model-hint { position: absolute; right: 8px; bottom: 8px; left: 8px; z-index: 1; color: #766b64; text-align: center; font-size: 11px; pointer-events: none; }
        .pet-model-unavailable { position: absolute; inset: 50% 12px auto; margin: 0; color: #766b64; text-align: center; font-size: 13px; transform: translateY(-50%); }
        .pet-preview { padding: 16px 0 78px; }
        .pet-preview-heading { max-width: 600px; margin: 0 auto 24px; text-align: center; }
        .pet-preview-heading h2 { margin: 9px 0; font-size: clamp(26px, 4vw, 36px); letter-spacing: -.05em; }
        .pet-preview-heading p { margin: 0; color: var(--muted); line-height: 1.6; }
        .pet-preview-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .pet-preview-card { display: grid; justify-items: center; gap: 9px; padding: 16px; border: 1px solid var(--line); border-radius: 20px; background: white; box-shadow: 0 10px 24px rgba(40,55,43,.035); }
        .pet-preview-card h3 { margin: 0; font-size: 16px; }
        .care-actions { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 18px; }
        .inventory-pill { display: inline-flex; align-items: center; gap: 8px; padding: 10px 13px; border: 1px solid var(--line); border-radius: 99px; background: white; color: var(--accent-dark); font-size: 13px; font-weight: 700; }
        .illness-panel { margin-top: 14px; padding: 14px; border: 1px solid #f0c5b9; border-radius: 14px; background: #fff3ef; color: #854633; }
        .illness-panel h4 { margin: 0 0 5px; font-size: 14px; }
        .illness-panel p { margin: 0 0 10px; font-size: 12px; line-height: 1.5; }
        .illness-panel .button { margin-top: 2px; }
        .pet-reveal { display: flex; align-items: center; gap: 18px; margin-top: 18px; padding: 17px; border-radius: 16px; background: #fff9e9; animation: reveal .65s ease both; }
        .pet-reveal h3 { margin: 0 0 4px; }
        .pet-reveal p { margin: 0; color: var(--muted); font-size: 13px; }
        .placement-panel { margin-top: 16px; padding: 18px; border: 1px solid var(--line); border-radius: 17px; background: #fcfcf8; }
        .placement-heading { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .placement-heading h3 { margin: 0 0 5px; font-size: 16px; }
        .placement-heading p { margin: 0; color: var(--muted); font-size: 12px; }
        .placement-options { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-top: 14px; }
        .placement-options form { margin: 0; }
        .placement-choice { display: flex; align-items: center; gap: 11px; width: 100%; min-height: 78px; padding: 11px; border: 1px solid var(--line); border-radius: 14px; background: white; color: var(--ink); text-align: left; cursor: pointer; transition: border-color .18s, background .18s, transform .18s; }
        .placement-choice:hover { border-color: #9ab19a; transform: translateY(-1px); }
        .placement-choice.is-selected { border-color: #cf917e; background: #fff3ec; }
        .placement-icon { display: grid; width: 42px; height: 42px; flex: 0 0 auto; place-items: center; border-radius: 13px; background: var(--accent-soft); font-size: 22px; }
        .placement-copy { display: grid; gap: 4px; }
        .placement-copy strong { font-size: 13px; }
        .placement-copy small { color: var(--muted); font-size: 11px; }
        .placement-action { margin-left: auto; color: var(--accent-dark); font-size: 11px; font-weight: 800; }
        .life-panel { margin-top: 14px; padding: 14px; border: 1px solid #edc7b9; border-radius: 14px; background: #fff3ef; color: #854633; }
        .life-panel h3 { margin: 0 0 5px; font-size: 15px; }
        .life-panel p { margin: 0; font-size: 13px; line-height: 1.55; }
        .game-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .game-card, .game-round { padding: 22px; }
        .game-card h2, .game-round h1 { margin: 0 0 8px; }
        .game-card p, .game-round p { color: var(--muted); line-height: 1.6; }
        .game-card form { margin-top: 16px; }
        .game-choices { display: grid; gap: 10px; margin: 22px 0; }
        .game-choice { display: flex; align-items: center; gap: 10px; min-height: 48px; padding: 12px; border: 1px solid var(--line); border-radius: 12px; background: #fff; cursor: pointer; }
        .game-choice:hover { border-color: #9ab19a; }
        .game-round-list { display: grid; gap: 8px; margin-top: 24px; }
        .game-round-row { display: flex; justify-content: space-between; gap: 12px; padding: 12px; border-radius: 12px; background: #f8f8f3; font-size: 13px; }
        .button:disabled { opacity: .48; cursor: not-allowed; transform: none; }
        @keyframes reveal { from { opacity: 0; transform: translateY(10px) scale(.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
        .empty-state { padding: 38px 20px; text-align: center; color: var(--muted); }
        .empty-state .empty-emoji { font-size: 42px; }
        .empty-state h3 { margin: 12px 0 6px; color: var(--ink); }
        .auth-wrap { display: grid; min-height: calc(100vh - 74px); place-items: center; padding: 48px 20px; }
        .auth-card { width: min(460px, 100%); padding: 32px; border: 1px solid var(--line); border-radius: 24px; background: white; box-shadow: 0 20px 60px rgba(40,55,43,.06); }
        .auth-card h1 { margin: 9px 0 8px; font-size: 32px; letter-spacing: -.05em; }
        .auth-card > p { margin: 0 0 24px; color: var(--muted); line-height: 1.6; }
        .field { margin: 16px 0; }
        .field label { display: block; margin-bottom: 7px; font-size: 13px; font-weight: 700; }
        .field input { width: 100%; min-height: 46px; padding: 0 13px; border: 1px solid #dfe3da; border-radius: 12px; outline: none; background: #fff; color: var(--ink); }
        .field input:focus { border-color: #78977b; box-shadow: 0 0 0 3px #78977b20; }
        .pet-name-form { display: grid; gap: 8px; max-width: 430px; margin: 14px 0; padding: 14px; border: 1px solid var(--line); border-radius: 14px; background: #fcfcf8; }
        .pet-name-form label { font-size: 13px; font-weight: 700; }
        .pet-name-controls { display: flex; gap: 8px; }
        .pet-name-controls input { width: 100%; min-width: 0; min-height: 40px; padding: 0 12px; border: 1px solid #dfe3da; border-radius: 10px; outline: none; }
        .pet-name-controls input:focus { border-color: #78977b; box-shadow: 0 0 0 3px #78977b20; }
        .form-error { margin: 0; color: #9f4935; font-size: 12px; }
        .shop-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .shop-card { padding: 22px; }
        .shop-card h2 { margin: 8px 0; }
        .shop-card p { color: var(--muted); line-height: 1.6; }
        .shop-card form { display: grid; gap: 12px; margin-top: 16px; }
        .shop-card label { display: grid; gap: 6px; font-size: 13px; font-weight: 700; }
        .shop-card select { min-height: 42px; padding: 0 10px; border: 1px solid #dfe3da; border-radius: 10px; background: white; color: var(--ink); }
        .shop-card .button { justify-self: start; }
        .auth-card .button { width: 100%; margin-top: 9px; }
        .auth-foot { margin-top: 20px; text-align: center; color: var(--muted); font-size: 13px; }
        .auth-foot a { color: var(--accent-dark); font-weight: 700; }
        .alert { margin-bottom: 18px; padding: 12px 14px; border-radius: 12px; background: #edf5e9; color: #35563c; font-size: 14px; }
        .alert.error { background: #fff0ed; color: #9f4935; }
        .alert ul { margin: 0; padding-left: 18px; }
        .footer { padding: 24px 20px; border-top: 1px solid var(--line); color: var(--muted); text-align: center; font-size: 12px; }
        @media (max-width: 760px) {
            .topbar { padding: 14px 20px; }
            .nav { gap: 12px; }
            .nav .optional { display: none; }
            .hero { grid-template-columns: 1fr; gap: 28px; min-height: auto; padding: 52px 0; }
            .egg-art { min-height: 290px; }
            .egg-interaction { min-height: 290px; }

            .feature-row, .egg-grid, .shop-grid { grid-template-columns: 1fr; }
            .pet-preview-grid { grid-template-columns: 1fr; }
            .pet-stat-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .page-heading { align-items: start; flex-direction: column; }
            .pet-model-stage { width: min(340px, 100%); flex-basis: min(340px, 100%); }
        }
        @media (max-width: 460px) {
            .container { width: min(100% - 28px, 1120px); }
            .brand { font-size: 16px; }
            .nav { font-size: 12px; }
            .stat-grid { grid-template-columns: 1fr; }
            .pet-stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .placement-options { grid-template-columns: 1fr; }
            .pet-name-controls { align-items: stretch; flex-direction: column; }
            .placement-heading { align-items: start; flex-direction: column; }
            .garden-card { padding: 17px; }
            .garden-card-top { align-items: start; }
            .pet-reveal { align-items: start; flex-direction: column; }
            .pet-model-stage { width: 100%; flex-basis: 100%; }
            .auth-card { padding: 24px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; scroll-behavior: auto !important; }
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="shell">
    <header class="topbar">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark">🐾</span>
            <span>{{ config('app.name') }}</span>
        </a>
        <nav class="nav" aria-label="Main navigation">
            @auth
                <a href="{{ route('garden') }}" @class(['is-active' => request()->routeIs('garden')]) @if (request()->routeIs('garden')) aria-current="page" @endif>My pets</a>
                <a href="{{ route('mini-games.index') }}" @class(['is-active' => request()->routeIs('mini-games.*')]) @if (request()->routeIs('mini-games.*')) aria-current="page" @endif>Mini-games</a>
                <a href="{{ route('shop.index') }}" @class(['is-active' => request()->routeIs('shop.*')]) @if (request()->routeIs('shop.*')) aria-current="page" @endif>Shop</a>
                <span class="inventory-pill inventory-pill--coin" aria-label="Coin balance">🪙 {{ auth()->user()->coins }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Sign out</button>
                </form>
            @else
                <a class="optional" href="{{ route('home') }}#how-it-works">How it works</a>
                <a href="{{ route('login') }}">Sign in</a>
                <a class="button small" href="{{ route('register') }}">Start playing</a>
            @endauth
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
    <footer class="footer">Raise, care for, and play with your next best friend.</footer>
</div>
</body>
</html>
