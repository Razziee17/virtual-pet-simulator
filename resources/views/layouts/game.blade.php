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
            --ink: #263c32;
            --muted: #718078;
            --paper: #fbfaf5;
            --green: #496d53;
            --green-dark: #31523b;
            --sage: #e8eee4;
            --line: #e7e8df;
            --coral: #e98f74;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); }
        a { color: inherit; }
        button, input { font: inherit; }
        .shell { min-height: 100vh; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 18px max(24px, calc((100vw - 1120px) / 2)); border-bottom: 1px solid var(--line); background: rgba(255,255,255,.82); }
        .brand { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font-weight: 800; letter-spacing: -.04em; font-size: 19px; }
        .brand-mark { display: grid; width: 36px; height: 36px; place-items: center; border-radius: 12px; background: #e7efe4; font-size: 20px; }
        .nav { display: flex; align-items: center; gap: 18px; color: var(--muted); font-size: 14px; }
        .nav a { text-decoration: none; }
        .nav a:hover { color: var(--green-dark); }
        .nav form { margin: 0; }
        .nav button { padding: 0; border: 0; background: none; color: inherit; cursor: pointer; }
        .container { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
        .button { display: inline-flex; justify-content: center; align-items: center; gap: 8px; min-height: 46px; padding: 0 20px; border: 1px solid transparent; border-radius: 14px; background: var(--green); color: white; text-decoration: none; font-weight: 700; cursor: pointer; transition: transform .18s, background .18s; }
        .button:hover { background: var(--green-dark); transform: translateY(-1px); }
        .button.secondary { background: white; border-color: var(--line); color: var(--ink); }
        .button.small { min-height: 38px; padding: 0 14px; border-radius: 11px; font-size: 13px; }
        .eyebrow { color: var(--green); text-transform: uppercase; letter-spacing: .14em; font-size: 11px; font-weight: 800; }
        .muted { color: var(--muted); }
        .hero { display: grid; grid-template-columns: 1.05fr .95fr; align-items: center; gap: 72px; min-height: 590px; padding: 62px 0 74px; }
        .hero h1 { max-width: 620px; margin: 16px 0 18px; font-size: clamp(42px, 6vw, 72px); letter-spacing: -.065em; line-height: .99; }
        .hero p { max-width: 500px; color: var(--muted); font-size: 17px; line-height: 1.75; }
        .actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 27px; }
        .egg-art { position: relative; display: grid; min-height: 360px; place-items: center; overflow: hidden; border: 1px solid #e8eadf; border-radius: 36px; background: radial-gradient(circle at 50% 45%, #faf6df 0, #f1f0df 42%, #e6ecdf 100%); }
        .egg-interaction { position: relative; display: grid; width: 100%; min-height: 330px; place-items: center; overflow: hidden; perspective: 900px; touch-action: pan-y; }
        .egg-scene-stars { position: absolute; inset: 0; color: #a89c70; }
        .egg-scene-stars span { position: absolute; animation: star-glimmer 2.8s ease-in-out infinite; }
        .egg-scene-stars span:nth-child(1) { top: 20%; left: 22%; font-size: 22px; }
        .egg-scene-stars span:nth-child(2) { top: 34%; right: 21%; font-size: 17px; animation-delay: .6s; }
        .egg-scene-stars span:nth-child(3) { bottom: 25%; left: 28%; font-size: 14px; animation-delay: 1.1s; }
        .egg-scene-floor { position: absolute; bottom: 65px; width: 150px; height: 30px; border-radius: 50%; background: rgba(72, 81, 57, .15); filter: blur(9px); }
        .egg-model { --tilt-x: -8deg; --tilt-y: -18deg; position: relative; z-index: 1; display: grid; width: 156px; height: 204px; place-items: center; padding: 0; border: 0; border-radius: 50%; background: transparent; cursor: grab; outline-offset: 9px; touch-action: none; transform: perspective(900px) rotateX(var(--tilt-x)) rotateY(var(--tilt-y)); transform-style: preserve-3d; animation: egg-hover 3.6s ease-in-out infinite; }
        .egg-model:focus-visible { outline: 3px solid #65866a; }
        .egg-model.is-dragging { cursor: grabbing; animation: none; transition: none; }
        .egg-shell { position: relative; display: block; width: 142px; height: 188px; overflow: hidden; border: 5px solid rgba(255,255,255,.78); border-radius: 50% 50% 48% 48% / 58% 58% 42% 42%; background: radial-gradient(ellipse at 29% 21%, rgba(255,255,255,.95) 0 5%, transparent 6%), linear-gradient(112deg, rgba(255,255,255,.65) 0%, transparent 23% 64%, rgba(83,73,43,.2) 100%), linear-gradient(145deg, #f6f5dd, #cbd9bd 58%, #879d7e); box-shadow: inset 12px 4px 16px rgba(255,255,255,.68), inset -14px -10px 24px rgba(69,82,57,.2), 0 22px 38px rgba(77,83,56,.18); transform: translateZ(14px); }
        .egg-model--meadow .egg-shell { background: radial-gradient(ellipse at 29% 21%, rgba(255,255,255,.95) 0 5%, transparent 6%), linear-gradient(112deg, rgba(255,255,255,.65) 0%, transparent 23% 64%, rgba(83,73,43,.2) 100%), linear-gradient(145deg, #eff4d8, #c9dfa9 58%, #7d9a69); }
        .egg-model--starlight .egg-shell { background: radial-gradient(ellipse at 29% 21%, rgba(255,255,255,.95) 0 5%, transparent 6%), linear-gradient(112deg, rgba(255,255,255,.65) 0%, transparent 23% 64%, rgba(62,51,101,.25) 100%), linear-gradient(145deg, #f1eafd, #bbb5e4 58%, #7772ad); }
        .egg-model--sunburst .egg-shell { background: radial-gradient(ellipse at 29% 21%, rgba(255,255,255,.95) 0 5%, transparent 6%), linear-gradient(112deg, rgba(255,255,255,.65) 0%, transparent 23% 64%, rgba(106,72,37,.2) 100%), linear-gradient(145deg, #fff5d5, #f4d18e 58%, #d79b53); }
        .egg-shell-shimmer { position: absolute; top: 13%; left: 14%; width: 28px; height: 86px; border-radius: 50%; background: linear-gradient(180deg, rgba(255,255,255,.72), rgba(255,255,255,0)); filter: blur(2px); transform: rotate(12deg) translateZ(8px); }
        .egg-shell-mark { position: absolute; top: 45%; left: 50%; display: grid; width: 48px; height: 48px; place-items: center; border: 1px solid rgba(255,255,255,.65); border-radius: 50%; background: rgba(255,255,255,.24); box-shadow: 0 4px 12px rgba(63,77,51,.1); font-size: 26px; transform: translate(-50%, -50%) translateZ(16px); }
        .egg-shell-speckle { position: absolute; width: 9px; height: 9px; border-radius: 50%; background: rgba(255,255,255,.58); box-shadow: 0 0 8px rgba(255,255,255,.4); transform: translateZ(11px); }
        .egg-shell-speckle--one { top: 31%; right: 24%; }
        .egg-shell-speckle--two { top: 67%; left: 24%; width: 6px; height: 6px; }
        .egg-shell-speckle--three { right: 30%; bottom: 17%; width: 5px; height: 5px; }
        .egg-model.is-wiggling .egg-shell { animation: egg-wiggle .62s ease-in-out; }
        .egg-scene-hint { position: absolute; z-index: 2; right: 10px; bottom: 10px; left: 10px; margin: 0; color: #627364; text-align: center; font-size: 12px; }
        .egg-care-scene { margin: 8px 0 18px; border: 1px solid #e8eadf; border-radius: 22px; background: radial-gradient(circle at 50% 38%, #fffdf1 0, #f3f3e7 56%, #e9eee4 100%); }
        @keyframes egg-hover { 50% { transform: perspective(900px) translateY(-8px) rotateX(var(--tilt-x)) rotateY(var(--tilt-y)); } }
        @keyframes egg-wiggle { 0%, 100% { transform: rotateZ(0); } 20% { transform: rotateZ(-9deg); } 40% { transform: rotateZ(8deg); } 60% { transform: rotateZ(-6deg); } 80% { transform: rotateZ(4deg); } }
        @keyframes star-glimmer { 50% { opacity: .4; transform: scale(.8); } }
        .feature-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; padding: 12px 0 74px; }
        .feature { padding: 24px; border: 1px solid var(--line); border-radius: 20px; background: white; }
        .feature-icon { display: grid; width: 42px; height: 42px; place-items: center; border-radius: 14px; background: var(--sage); font-size: 20px; }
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
        .egg-icon { display: grid; width: 58px; height: 58px; flex: 0 0 auto; place-items: center; border-radius: 18px; background: var(--sage); font-size: 30px; }
        .egg-card h3 { margin: 0 0 4px; font-size: 17px; }
        .egg-card p { color: var(--muted); font-size: 13px; line-height: 1.6; }
        .egg-card form { margin-top: 16px; }
        .garden-card { padding: 24px; }
        .garden-card-top { display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .garden-title { display: flex; align-items: center; gap: 15px; }
        .garden-title .egg-icon { width: 70px; height: 70px; font-size: 36px; }
        .garden-title h2 { margin: 0 0 5px; font-size: 21px; }
        .garden-title p { margin: 0; color: var(--muted); font-size: 13px; }
        .tag { padding: 7px 10px; border-radius: 99px; background: #f0f3eb; color: var(--green-dark); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; }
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
        .care-actions { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 18px; }
        .pet-reveal { display: flex; align-items: center; gap: 18px; margin-top: 18px; padding: 17px; border-radius: 16px; background: #fff9e9; animation: reveal .65s ease both; }
        .pet-reveal .pet-face { font-size: 38px; }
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
        .placement-choice.is-selected { border-color: #78977b; background: #f0f6ee; }
        .placement-icon { display: grid; width: 42px; height: 42px; flex: 0 0 auto; place-items: center; border-radius: 13px; background: var(--sage); font-size: 22px; }
        .placement-copy { display: grid; gap: 4px; }
        .placement-copy strong { font-size: 13px; }
        .placement-copy small { color: var(--muted); font-size: 11px; }
        .placement-action { margin-left: auto; color: var(--green-dark); font-size: 11px; font-weight: 800; }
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
        .auth-card .button { width: 100%; margin-top: 9px; }
        .auth-foot { margin-top: 20px; text-align: center; color: var(--muted); font-size: 13px; }
        .auth-foot a { color: var(--green-dark); font-weight: 700; }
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
            .egg-model { transform: perspective(900px) rotateX(var(--tilt-x)) rotateY(var(--tilt-y)) scale(.9); }
            .feature-row, .egg-grid { grid-template-columns: 1fr; }
            .pet-stat-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .page-heading { align-items: start; flex-direction: column; }
        }
        @media (max-width: 460px) {
            .container { width: min(100% - 28px, 1120px); }
            .brand { font-size: 16px; }
            .nav { font-size: 12px; }
            .stat-grid { grid-template-columns: 1fr; }
            .pet-stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .placement-options { grid-template-columns: 1fr; }
            .placement-heading { align-items: start; flex-direction: column; }
            .garden-card { padding: 17px; }
            .garden-card-top { align-items: start; }
            .auth-card { padding: 24px; }
        }
    </style>
</head>
<body>
<div class="shell">
    <header class="topbar">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark">🌿</span>
            <span>{{ config('app.name') }}</span>
        </a>
        <nav class="nav" aria-label="Main navigation">
            @auth
                <a href="{{ route('garden') }}">My garden</a>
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
    <footer class="footer">A little care goes a long way. Made for cozy days and curious hearts.</footer>
</div>
<script src="{{ asset('js/egg-interactions.js') }}" defer></script>
</body>
</html>
