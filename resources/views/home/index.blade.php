<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGSU — Système de Gestion des Soutenances Universitaires</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&family=Playfair+Display:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #09090e; --surface: #0f0f17; --surface2: #15151f;
            --border: rgba(255,255,255,0.06); --border-md: rgba(255,255,255,0.1);
            --text: #e6e6f0; --muted: #6a6a80; --faint: #38384a;
            --accent: #5b7cff; --accent-lt: rgba(91,124,255,0.12);
            --accent-glow: rgba(91,124,255,0.22);
        }
        html { scroll-behavior: smooth; }
        body {
            background: var(--bg); color: var(--text);
            font-family: 'DM Sans', sans-serif; font-size: 16px;
            line-height: 1.65; -webkit-font-smoothing: antialiased; overflow-x: hidden;
        }
        body::before {
            content: ''; position: fixed; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 52px 52px; pointer-events: none; z-index: 0;
        }
        .orb { position: fixed; border-radius: 50%; filter: blur(120px); pointer-events: none; z-index: 0; }
        .orb-a { width: 600px; height: 600px; top: -200px; left: -100px; background: rgba(91,124,255,0.07); }
        .orb-b { width: 400px; height: 400px; bottom: 10%; right: -100px; background: rgba(91,124,255,0.05); }
        .container { max-width: 1160px; margin: 0 auto; padding: 0 32px; }
        section { position: relative; z-index: 1; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 10px;
            font-size: 11px; font-weight: 500; letter-spacing: 0.14em; text-transform: uppercase;
            color: var(--accent); margin-bottom: 20px;
        }
        .eyebrow::before { content: ''; display: block; width: 22px; height: 1px; background: var(--accent); }

        /* NAVBAR */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            border-bottom: 1px solid transparent;
            transition: background 0.3s, border-color 0.3s;
        }
        nav.scrolled {
            background: rgba(9,9,14,0.88); backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px); border-color: var(--border);
        }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 68px; }
        .nav-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .nav-logo {
            width: 34px; height: 34px; border-radius: 8px; background: var(--accent);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .nav-logo svg { width: 18px; height: 18px; stroke: #fff; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .nav-name { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 500; color: var(--text); }
        .nav-links { display: flex; align-items: center; gap: 36px; }
        .nav-links a { font-size: 14px; color: var(--muted); text-decoration: none; transition: color 0.2s; }
        .nav-links a:hover { color: var(--text); }
        .nav-actions { display: flex; align-items: center; gap: 12px; }
        .btn-ghost {
            height: 38px; padding: 0 20px; border: 1px solid var(--border-md);
            border-radius: 8px; background: transparent; color: var(--text);
            font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 500;
            text-decoration: none; display: inline-flex; align-items: center;
            transition: background 0.2s, border-color 0.2s;
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.18); }
        .btn-primary {
            height: 38px; padding: 0 22px; border: none; border-radius: 8px;
            background: var(--accent); color: #fff; font-family: 'DM Sans', sans-serif;
            font-size: 13px; font-weight: 500; text-decoration: none;
            display: inline-flex; align-items: center; gap: 7px;
            box-shadow: 0 4px 16px var(--accent-glow);
            transition: transform 0.18s, box-shadow 0.18s, background 0.18s;
        }
        .btn-primary:hover { transform: translateY(-1px); background: #6d8fff; }
        .btn-primary svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; }

        /* HERO */
        .hero { min-height: 100vh; display: flex; align-items: center; padding: 140px 0 100px; }
        .hero-inner { display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 80px; }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--accent-lt); border: 1px solid rgba(91,124,255,0.25);
            border-radius: 99px; padding: 6px 14px 6px 8px; margin-bottom: 28px;
        }
        .badge-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--accent); animation: pulse 2s ease infinite; }
        @keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:0.4;} }
        .badge-text { font-size: 12px; font-weight: 500; color: var(--accent); letter-spacing: 0.03em; }
        .hero-title {
            font-family: 'Playfair Display', serif; font-size: clamp(38px,5vw,62px);
            font-weight: 500; line-height: 1.1; color: var(--text); margin-bottom: 24px;
        }
        .hero-title em { font-style: italic; color: var(--accent); }
        .hero-sub { font-size: 17px; font-weight: 300; color: var(--muted); line-height: 1.75; max-width: 480px; margin-bottom: 44px; }
        .hero-cta { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
        .btn-hero-primary {
            height: 50px; padding: 0 30px; border: none; border-radius: 10px;
            background: var(--accent); color: #fff; font-family: 'DM Sans', sans-serif;
            font-size: 15px; font-weight: 500; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
            box-shadow: 0 6px 24px var(--accent-glow);
            transition: transform 0.18s, box-shadow 0.18s, background 0.18s;
        }
        .btn-hero-primary:hover { transform: translateY(-2px); background: #6d8fff; }
        .btn-hero-primary svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; }
        .btn-hero-ghost {
            height: 50px; padding: 0 28px; border: 1px solid var(--border-md); border-radius: 10px;
            background: transparent; color: var(--text); font-family: 'DM Sans', sans-serif;
            font-size: 15px; font-weight: 400; text-decoration: none;
            display: inline-flex; align-items: center;
            transition: background 0.2s, border-color 0.2s;
        }
        .btn-hero-ghost:hover { background: rgba(255,255,255,0.05); }

        /* HERO VISUAL */
        .hero-visual { position: relative; display: flex; align-items: center; justify-content: center; }
        .hero-card-stack { position: relative; width: 100%; max-width: 420px; }
        .hcard { background: var(--surface2); border: 1px solid var(--border); border-radius: 16px; padding: 22px 24px; }
        .hcard-main { z-index: 3; position: relative; }
        .hcard-behind { position: absolute; left: 18px; right: 18px; border-radius: 16px; background: var(--surface); border: 1px solid var(--border); }
        .hcard-behind-1 { top: -10px; z-index: 2; opacity: 0.7; }
        .hcard-behind-2 { top: -20px; z-index: 1; opacity: 0.4; }
        .hcard-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
        .hcard-title { font-size: 13px; font-weight: 500; color: var(--text); }
        .hcard-meta  { font-size: 11px; color: var(--muted); }
        .progress-item { margin-bottom: 14px; }
        .progress-item:last-child { margin-bottom: 0; }
        .progress-row { display: flex; justify-content: space-between; margin-bottom: 6px; }
        .progress-label { font-size: 12px; color: var(--muted); }
        .progress-pct { font-size: 12px; color: var(--text); font-weight: 500; }
        .progress-track { height: 4px; background: rgba(255,255,255,0.07); border-radius: 99px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 99px; background: var(--accent); }
        .hcard-footer { display: flex; align-items: center; justify-content: space-between; margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border); }
        .hcard-stat-num { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 500; color: var(--text); text-align: center; }
        .hcard-stat-label { font-size: 11px; color: var(--muted); margin-top: 2px; text-align: center; }
        .float-tag {
            position: absolute; background: var(--surface2); border: 1px solid var(--border-md);
            border-radius: 10px; padding: 10px 14px; font-size: 12px;
            animation: floatAnim 4s ease-in-out infinite; white-space: nowrap;
        }
        @keyframes floatAnim { 0%,100%{transform:translateY(0);} 50%{transform:translateY(-6px);} }
        .float-tag-1 { top: -28px; right: -24px; animation-delay: 0s; }
        .float-tag-2 { bottom: -28px; left: -24px; animation-delay: 2s; }
        .tag-dot { display: inline-block; width: 7px; height: 7px; border-radius: 50%; margin-right: 7px; vertical-align: middle; }
        .dot-green { background: #22c55e; } .dot-amber { background: #f59e0b; }

        /* STATS BAND */
        .stats-band { border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); padding: 56px 0; position: relative; z-index: 1; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); }
        .stat-item { text-align: center; padding: 0 32px; border-right: 1px solid var(--border); }
        .stat-item:last-child { border-right: none; }
        .stat-num { font-family: 'Playfair Display', serif; font-size: 42px; font-weight: 500; color: var(--text); display: block; margin-bottom: 6px; }
        .stat-label { font-size: 13px; color: var(--muted); }

        /* FEATURES */
        .features { padding: 120px 0; }
        .section-header { text-align: center; margin-bottom: 72px; }
        .section-title { font-family: 'Playfair Display', serif; font-size: clamp(30px,3.5vw,46px); font-weight: 500; color: var(--text); margin-bottom: 16px; line-height: 1.2; }
        .section-sub { font-size: 16px; color: var(--muted); max-width: 520px; margin: 0 auto; line-height: 1.7; }
        .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px; background: var(--border); border: 1px solid var(--border); border-radius: 18px; overflow: hidden; }
        .feature-card { background: var(--surface); padding: 40px 36px; transition: background 0.2s; }
        .feature-card:hover { background: var(--surface2); }
        .feature-icon {
            width: 44px; height: 44px; border-radius: 10px; background: var(--accent-lt);
            border: 1px solid rgba(91,124,255,0.2); display: flex; align-items: center;
            justify-content: center; margin-bottom: 22px;
        }
        .feature-icon svg { width: 20px; height: 20px; stroke: var(--accent); fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .feature-title { font-size: 16px; font-weight: 500; color: var(--text); margin-bottom: 10px; }
        .feature-desc  { font-size: 14px; color: var(--muted); line-height: 1.7; }

        /* ROLES */
        .roles { padding: 80px 0 120px; }
        .roles-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 64px; }
        .role-card { background: var(--surface); border: 1px solid var(--border); border-radius: 18px; padding: 36px; transition: border-color 0.2s, background 0.2s; }
        .role-card:hover { border-color: rgba(91,124,255,0.3); background: var(--surface2); }
        .role-header { display: flex; align-items: center; gap: 16px; margin-bottom: 20px; }
        .role-avatar { width: 48px; height: 48px; border-radius: 12px; background: var(--accent-lt); border: 1px solid rgba(91,124,255,0.2); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .role-avatar svg { width: 22px; height: 22px; stroke: var(--accent); fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .role-name { font-size: 16px; font-weight: 500; color: var(--text); }
        .role-access { font-size: 12px; color: var(--accent); background: var(--accent-lt); padding: 3px 10px; border-radius: 99px; display: inline-block; margin-top: 3px; }
        .role-desc { font-size: 14px; color: var(--muted); line-height: 1.75; margin-bottom: 20px; }
        .role-perms { display: flex; flex-direction: column; gap: 8px; }
        .role-perm { display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--muted); }
        .perm-check { width: 18px; height: 18px; border-radius: 50%; background: rgba(34,197,94,0.12); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .perm-check svg { width: 10px; height: 10px; stroke: #22c55e; fill: none; stroke-width: 2.5; stroke-linecap: round; }

        /* WHY */
        .why { padding: 80px 0 120px; }
        .why-inner { display: grid; grid-template-columns: 1fr 1fr; gap: 100px; align-items: center; }
        .why-title { font-family: 'Playfair Display', serif; font-size: clamp(28px,3vw,42px); font-weight: 500; line-height: 1.2; color: var(--text); margin-bottom: 20px; }
        .why-title em { font-style: italic; color: var(--accent); }
        .why-sub { font-size: 15px; color: var(--muted); line-height: 1.75; margin-bottom: 40px; }
        .why-points { display: flex; flex-direction: column; gap: 20px; }
        .why-point { display: flex; align-items: flex-start; gap: 16px; }
        .why-icon { width: 36px; height: 36px; border-radius: 9px; background: var(--accent-lt); border: 1px solid rgba(91,124,255,0.2); display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px; }
        .why-icon svg { width: 16px; height: 16px; stroke: var(--accent); fill: none; stroke-width: 2; stroke-linecap: round; }
        .why-point-title { font-size: 14px; font-weight: 500; color: var(--text); margin-bottom: 4px; }
        .why-point-desc { font-size: 13px; color: var(--muted); line-height: 1.65; }
        .compare-table { background: var(--surface); border: 1px solid var(--border); border-radius: 18px; overflow: hidden; }
        .ct-header { display: grid; grid-template-columns: 1fr 1fr 1fr; padding: 18px 24px; border-bottom: 1px solid var(--border); font-size: 12px; font-weight: 500; letter-spacing: 0.06em; text-transform: uppercase; }
        .ct-header span:not(:first-child) { text-align: center; }
        .ct-col-avant { color: var(--muted); } .ct-col-sgsu { color: var(--accent); }
        .ct-row { display: grid; grid-template-columns: 1fr 1fr 1fr; padding: 14px 24px; border-bottom: 1px solid var(--border); align-items: center; transition: background 0.15s; }
        .ct-row:last-child { border-bottom: none; }
        .ct-row:hover { background: rgba(255,255,255,0.02); }
        .ct-feature { font-size: 13px; color: var(--muted); }
        .ct-cell { text-align: center; }
        .ct-no,.ct-yes { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; }
        .ct-no  { background: rgba(255,107,107,0.1); }
        .ct-yes { background: rgba(34,197,94,0.1); }
        .ct-no svg { width: 11px; height: 11px; stroke: #ff6b6b; fill: none; stroke-width: 2.5; stroke-linecap: round; }
        .ct-yes svg { width: 11px; height: 11px; stroke: #22c55e; fill: none; stroke-width: 2.5; stroke-linecap: round; }

        /* CTA BAND */
        .cta-band { margin: 0 0 120px; background: linear-gradient(135deg, rgba(91,124,255,0.12) 0%, rgba(91,124,255,0.04) 100%); border: 1px solid rgba(91,124,255,0.2); border-radius: 24px; padding: 80px 60px; text-align: center; }
        .cta-title { font-family: 'Playfair Display', serif; font-size: clamp(28px,3.5vw,46px); font-weight: 500; line-height: 1.2; color: var(--text); margin-bottom: 16px; }
        .cta-sub { font-size: 16px; color: var(--muted); margin-bottom: 40px; }
        .cta-actions { display: flex; align-items: center; justify-content: center; gap: 14px; }

        /* FOOTER */
        footer { border-top: 1px solid var(--border); padding: 48px 0 36px; position: relative; z-index: 1; }
        .footer-inner { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; }
        .footer-brand { display: flex; align-items: center; gap: 12px; }
        .footer-brand-name { font-family: 'Playfair Display', serif; font-size: 16px; font-weight: 500; color: var(--text); }
        .footer-tagline { font-size: 12px; color: var(--muted); margin-top: 3px; }
        .footer-links { display: flex; gap: 28px; }
        .footer-links a { font-size: 13px; color: var(--muted); text-decoration: none; transition: color 0.2s; }
        .footer-links a:hover { color: var(--text); }
        .footer-copy { font-size: 12px; color: var(--faint); }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .hero-inner { grid-template-columns: 1fr; } .hero-visual { display: none; }
            .why-inner { grid-template-columns: 1fr; gap: 60px; }
            .features-grid { grid-template-columns: repeat(2,1fr); }
        }
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .stats-grid { grid-template-columns: repeat(2,1fr); gap: 32px; }
            .stat-item { border-right: none; padding: 0; }
            .features-grid { grid-template-columns: 1fr; }
            .roles-grid { grid-template-columns: 1fr; }
            .cta-band { padding: 52px 28px; }
            .footer-inner { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

<div class="orb orb-a"></div>
<div class="orb orb-b"></div>

{{-- NAVBAR --}}
<nav id="navbar">
    <div class="container">
        <div class="nav-inner">
            <a href="{{ url('/') }}" class="nav-brand">
                <div class="nav-logo">
                    <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </div>
                <span class="nav-name">SGSU</span>
            </a>
            <div class="nav-links">
                <a href="#fonctionnalites">Fonctionnalites</a>
                <a href="#roles">Profils</a>
                <a href="#pourquoi">Pourquoi SGSU</a>
            </div>
            <div class="nav-actions">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-primary">
                        Mon espace
                        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">Se connecter</a>
                    <a href="{{ route('register') }}" class="btn-primary">
                        Commencer
                        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <div>
                <div class="hero-badge">
                    <span class="badge-dot"></span>
                    <span class="badge-text">Plateforme universitaire — ESGIS 2025</span>
                </div>
                <h1 class="hero-title">
                    La gestion des<br>soutenances,<br><em>enfin centralisee.</em>
                </h1>
                <p class="hero-sub">
                    Une plateforme moderne pour coordonner etudiants, encadreurs et responsables de filiere.
                    Depots, validations, plannings et resultats — tout en un seul endroit.
                </p>
                <div class="hero-cta">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-hero-primary">
                            Acceder au dashboard
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn-hero-primary">
                            Creer un compte
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('login') }}" class="btn-hero-ghost">Se connecter</a>
                    @endauth
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-card-stack">
                    <div class="hcard-behind hcard-behind-2" style="height:12px;"></div>
                    <div class="hcard-behind hcard-behind-1" style="height:10px;"></div>
                    <div class="hcard hcard-main">
                        <div class="hcard-header">
                            <span class="hcard-title">Avancement des soutenances</span>
                            <span class="hcard-meta">Promotion 2025</span>
                        </div>
                        <div class="progress-item">
                            <div class="progress-row"><span class="progress-label">Memoires deposes</span><span class="progress-pct">87%</span></div>
                            <div class="progress-track"><div class="progress-fill" style="width:87%"></div></div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-row"><span class="progress-label">Validations encadreurs</span><span class="progress-pct">64%</span></div>
                            <div class="progress-track"><div class="progress-fill" style="width:64%;background:#a78bfa;"></div></div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-row"><span class="progress-label">Soutenances planifiees</span><span class="progress-pct">42%</span></div>
                            <div class="progress-track"><div class="progress-fill" style="width:42%;background:#22c55e;"></div></div>
                        </div>
                        <div class="hcard-footer">
                            <div><div class="hcard-stat-num">142</div><div class="hcard-stat-label">Etudiants</div></div>
                            <div><div class="hcard-stat-num">18</div><div class="hcard-stat-label">Encadreurs</div></div>
                            <div><div class="hcard-stat-num">6</div><div class="hcard-stat-label">Salles</div></div>
                        </div>
                    </div>
                    <div class="float-tag float-tag-1">
                        <span class="tag-dot dot-green"></span>Memoire valide — 09h41
                    </div>
                    <div class="float-tag float-tag-2">
                        <span class="tag-dot dot-amber"></span>Soutenance programmee — Salle B
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<div class="stats-band">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item"><span class="stat-num">100%</span><span class="stat-label">Tracabilite des echanges</span></div>
            <div class="stat-item"><span class="stat-num">4</span><span class="stat-label">Profils utilisateurs distincts</span></div>
            <div class="stat-item"><span class="stat-num">0</span><span class="stat-label">Document perdu ou egare</span></div>
            <div class="stat-item"><span class="stat-num">-60%</span><span class="stat-label">Retards administratifs</span></div>
        </div>
    </div>
</div>

{{-- FEATURES --}}
<section class="features" id="fonctionnalites">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow">Fonctionnalites</span>
            <h2 class="section-title">Tout ce dont vous avez besoin</h2>
            <p class="section-sub">De la soumission du sujet a la publication des resultats, chaque etape du processus est couverte.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg></div>
                <div class="feature-title">Depot de memoire</div>
                <div class="feature-desc">Les etudiants deposent leurs documents directement sur la plateforme. Historique complet des versions et des modifications.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                <div class="feature-title">Validation par l'encadreur</div>
                <div class="feature-desc">Les encadreurs consultent les travaux, ajoutent des observations et valident ou rejettent les memoires en quelques clics.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
                <div class="feature-title">Programmation des soutenances</div>
                <div class="feature-desc">Le responsable planifie les soutenances, assigne les salles et gere le calendrier depuis un tableau de bord centralise.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                <div class="feature-title">Gestion des jurys</div>
                <div class="feature-desc">Constitution et gestion des jurys de soutenance. Affectation des membres, roles et disponibilites organises automatiquement.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></div>
                <div class="feature-title">Notifications automatiques</div>
                <div class="feature-desc">Rappels, alertes de validation et informations de soutenance transmis automatiquement a chaque acteur concerne.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div>
                <div class="feature-title">Statistiques et rapports</div>
                <div class="feature-desc">Vue d'ensemble en temps reel : avancement des memoires, taux de validation, soutenances planifiees et historiques complets.</div>
            </div>
        </div>
    </div>
</section>

{{-- ROLES --}}
<section class="roles" id="roles">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow">Profils</span>
            <h2 class="section-title">Un espace pour chaque acteur</h2>
            <p class="section-sub">Chaque profil dispose d'un tableau de bord dedie avec uniquement les fonctionnalites dont il a besoin.</p>
        </div>
        <div class="roles-grid">
            <div class="role-card">
                <div class="role-header">
                    <div class="role-avatar"><svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></div>
                    <div><div class="role-name">Etudiant</div><span class="role-access">Acces standard</span></div>
                </div>
                <p class="role-desc">Deposez vos memoires, suivez les retours de votre encadreur et consultez toutes les informations relatives a votre soutenance en temps reel.</p>
                <div class="role-perms">
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Depot et gestion des documents</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Suivi de l'avancement du memoire</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Consultation des dates de soutenance</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Reception des notifications</div>
                </div>
            </div>
            <div class="role-card">
                <div class="role-header">
                    <div class="role-avatar"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
                    <div><div class="role-name">Encadreur</div><span class="role-access">Acces etendu</span></div>
                </div>
                <p class="role-desc">Accedez aux memoires de vos etudiants, laissez des observations detaillees et validez chaque etape depuis votre espace dedie.</p>
                <div class="role-perms">
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Consultation des memoires assignes</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Ajout d'observations et corrections</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Validation ou rejet des documents</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Suivi de l'evolution des travaux</div>
                </div>
            </div>
            <div class="role-card">
                <div class="role-header">
                    <div class="role-avatar"><svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8m-4-4v4"/></svg></div>
                    <div><div class="role-name">Responsable de filiere</div><span class="role-access">Acces superviseur</span></div>
                </div>
                <p class="role-desc">Affectez les encadreurs, planifiez les soutenances, gerez les jurys et supervisez l'ensemble du processus academique.</p>
                <div class="role-perms">
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Affectation des encadreurs</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Programmation des soutenances</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Gestion des jurys et salles</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Consultation des statistiques</div>
                </div>
            </div>
            <div class="role-card">
                <div class="role-header">
                    <div class="role-avatar"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg></div>
                    <div><div class="role-name">Administrateur</div><span class="role-access">Acces total</span></div>
                </div>
                <p class="role-desc">Gerez l'ensemble des utilisateurs, controlez les acces et roles, consultez les historiques et assurez le bon fonctionnement.</p>
                <div class="role-perms">
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Gestion complete des utilisateurs</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Controle des roles et permissions</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Consultation des journaux d'activite</div>
                    <div class="role-perm"><div class="perm-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>Supervision globale du systeme</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- WHY --}}
<section class="why" id="pourquoi">
    <div class="container">
        <div class="why-inner">
            <div>
                <span class="eyebrow">Pourquoi SGSU</span>
                <h2 class="why-title">La fin des echanges<br><em>informels et non traces.</em></h2>
                <p class="why-sub">Plus de WhatsApp, plus de fichiers perdus, plus de retards inexpliques. Le SGSU centralise tout et donne a chaque acteur la visibilite dont il a besoin.</p>
                <div class="why-points">
                    <div class="why-point">
                        <div class="why-icon"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                        <div><div class="why-point-title">Tracabilite complete</div><div class="why-point-desc">Chaque echange, validation ou modification est enregistre et consultable par les personnes autorisees.</div></div>
                    </div>
                    <div class="why-point">
                        <div class="why-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                        <div><div class="why-point-title">Moins de retards</div><div class="why-point-desc">Les rappels automatiques et la visibilite en temps reel permettent d'anticiper les blocages avant qu'ils surviennent.</div></div>
                    </div>
                    <div class="why-point">
                        <div class="why-icon"><svg viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg></div>
                        <div><div class="why-point-title">Organisation simplifiee</div><div class="why-point-desc">Jurys, salles, calendriers et documents geres depuis un seul tableau de bord, sans effort supplementaire.</div></div>
                    </div>
                </div>
            </div>
            <div>
                <div class="compare-table">
                    <div class="ct-header">
                        <span style="color:var(--muted)">Fonctionnalite</span>
                        <span class="ct-col-avant">Avant</span>
                        <span class="ct-col-sgsu">Avec SGSU</span>
                    </div>
                    <div class="ct-row"><span class="ct-feature">Depot centralise des documents</span><div class="ct-cell"><span class="ct-no"><svg viewBox="0 0 12 12"><line x1="9" y1="3" x2="3" y2="9"/><line x1="3" y1="3" x2="9" y2="9"/></svg></span></div><div class="ct-cell"><span class="ct-yes"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></span></div></div>
                    <div class="ct-row"><span class="ct-feature">Tracabilite des echanges</span><div class="ct-cell"><span class="ct-no"><svg viewBox="0 0 12 12"><line x1="9" y1="3" x2="3" y2="9"/><line x1="3" y1="3" x2="9" y2="9"/></svg></span></div><div class="ct-cell"><span class="ct-yes"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></span></div></div>
                    <div class="ct-row"><span class="ct-feature">Notifications automatiques</span><div class="ct-cell"><span class="ct-no"><svg viewBox="0 0 12 12"><line x1="9" y1="3" x2="3" y2="9"/><line x1="3" y1="3" x2="9" y2="9"/></svg></span></div><div class="ct-cell"><span class="ct-yes"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></span></div></div>
                    <div class="ct-row"><span class="ct-feature">Suivi en temps reel</span><div class="ct-cell"><span class="ct-no"><svg viewBox="0 0 12 12"><line x1="9" y1="3" x2="3" y2="9"/><line x1="3" y1="3" x2="9" y2="9"/></svg></span></div><div class="ct-cell"><span class="ct-yes"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></span></div></div>
                    <div class="ct-row"><span class="ct-feature">Gestion des jurys</span><div class="ct-cell"><span class="ct-no"><svg viewBox="0 0 12 12"><line x1="9" y1="3" x2="3" y2="9"/><line x1="3" y1="3" x2="9" y2="9"/></svg></span></div><div class="ct-cell"><span class="ct-yes"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></span></div></div>
                    <div class="ct-row"><span class="ct-feature">Statistiques disponibles</span><div class="ct-cell"><span class="ct-no"><svg viewBox="0 0 12 12"><line x1="9" y1="3" x2="3" y2="9"/><line x1="3" y1="3" x2="9" y2="9"/></svg></span></div><div class="ct-cell"><span class="ct-yes"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></span></div></div>
                    <div class="ct-row"><span class="ct-feature">Acces multi-profils</span><div class="ct-cell"><span class="ct-no"><svg viewBox="0 0 12 12"><line x1="9" y1="3" x2="3" y2="9"/><line x1="3" y1="3" x2="9" y2="9"/></svg></span></div><div class="ct-cell"><span class="ct-yes"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></span></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA BAND --}}
<div style="position:relative;z-index:1;">
    <div class="container">
        <div class="cta-band">
            <h2 class="cta-title">Pret a moderniser la gestion<br>de vos soutenances ?</h2>
            <p class="cta-sub">Rejoignez la plateforme et simplifiez l'ensemble du processus des aujourd'hui.</p>
            <div class="cta-actions">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-hero-primary">
                        Acceder au dashboard
                        <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-hero-primary">
                        Creer un compte gratuitement
                        <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('login') }}" class="btn-hero-ghost">Se connecter</a>
                @endauth
            </div>
        </div>
    </div>
</div>

{{-- FOOTER --}}
<footer>
    <div class="container">
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="nav-logo" style="width:30px;height:30px;border-radius:7px;">
                    <svg viewBox="0 0 24 24" style="width:15px;height:15px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </div>
                <div>
                    <div class="footer-brand-name">SGSU</div>
                    <div class="footer-tagline">Systeme de Gestion des Soutenances Universitaires</div>
                </div>
            </div>
            <div class="footer-links">
                <a href="#fonctionnalites">Fonctionnalites</a>
                <a href="#roles">Profils</a>
                <a href="#pourquoi">Pourquoi SGSU</a>
                @guest
                    <a href="{{ route('login') }}">Connexion</a>
                    <a href="{{ route('register') }}">Inscription</a>
                @endguest
            </div>
            <span class="footer-copy">ESGIS &copy; {{ date('Y') }} — Tous droits reserves</span>
        </div>
    </div>
</footer>

<script>
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 30);
    }, { passive: true });
</script>

</body>
</html>