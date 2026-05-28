<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — SGSU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0a0a0f;
            --surface:   #111118;
            --border:    rgba(255,255,255,0.07);
            --border-focus: rgba(99,130,255,0.55);
            --text:      #e8e8f0;
            --muted:     #6b6b80;
            --accent:    #6382ff;
            --accent-glow: rgba(99,130,255,0.18);
            --error:     #ff6b6b;
        }

        html, body {
            height: 100%;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Background grid ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
            z-index: 0;
        }

        /* ── Glow orbs ── */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(110px);
            pointer-events: none;
            z-index: 0;
        }
        .orb-1 {
            width: 520px; height: 520px;
            top: -160px; left: -140px;
            background: rgba(99, 130, 255, 0.08);
        }
        .orb-2 {
            width: 380px; height: 380px;
            bottom: -80px; right: -80px;
            background: rgba(99, 130, 255, 0.05);
        }

        /* ── Layout ── */
        .page {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── Left panel ── */
        .left-panel {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 56px 64px;
            border-right: 1px solid var(--border);
            background: linear-gradient(160deg, rgba(99,130,255,0.04) 0%, transparent 60%);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 36px; height: 36px;
            border-radius: 8px;
            background: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-icon svg {
            width: 18px; height: 18px;
            stroke: #fff;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 500;
            letter-spacing: 0.01em;
            color: var(--text);
        }

        .left-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 0;
        }

        .left-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 28px;
        }

        .left-tag::before {
            content: '';
            display: block;
            width: 20px; height: 1px;
            background: var(--accent);
        }

        .left-headline {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 3.2vw, 48px);
            font-weight: 500;
            line-height: 1.2;
            color: var(--text);
            margin-bottom: 20px;
        }

        .left-headline em {
            font-style: italic;
            color: var(--accent);
        }

        .left-sub {
            font-size: 15px;
            color: var(--muted);
            max-width: 380px;
            line-height: 1.7;
            margin-bottom: 52px;
        }

        /* Stats row */
        .stats {
            display: flex;
            gap: 40px;
        }

        .stat-item {}

        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 500;
            color: var(--text);
        }

        .stat-label {
            font-size: 12px;
            color: var(--muted);
            margin-top: 2px;
            letter-spacing: 0.02em;
        }

        /* Testimonial card */
        .testimonial {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px 28px;
        }

        .testimonial-text {
            font-size: 14px;
            color: #a0a0b8;
            line-height: 1.7;
            margin-bottom: 16px;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #a78bfa);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            flex-shrink: 0;
        }

        .author-info {}

        .author-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
        }

        .author-role {
            font-size: 12px;
            color: var(--muted);
        }

        /* ── Right panel ── */
        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px 64px;
        }

        .form-card {
            width: 100%;
            max-width: 400px;
            animation: fadeUp 0.55s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-header {
            margin-bottom: 40px;
        }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 500;
            color: var(--text);
            margin-bottom: 8px;
        }

        .form-subtitle {
            font-size: 14px;
            color: var(--muted);
        }

        /* Alert */
        .alert-status {
            background: rgba(99,130,255,0.08);
            border: 1px solid rgba(99,130,255,0.25);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            color: #a5b4fc;
            margin-bottom: 24px;
        }

        /* Field */
        .field {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 9px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px; height: 16px;
            stroke: var(--muted);
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            pointer-events: none;
            transition: stroke 0.2s;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            height: 48px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0 16px 0 42px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--text);
            outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
            -webkit-appearance: none;
        }

        input::placeholder { color: #3d3d55; }

        input:focus {
            border-color: var(--border-focus);
            background: rgba(99,130,255,0.04);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        input:focus + .input-icon,
        .input-wrap:focus-within .input-icon {
            stroke: var(--accent);
        }

        /* reorder icon inside wrap */
        .input-wrap input { order: 1; }
        .input-wrap svg   { order: 2; }

        /* Error */
        .field-error {
            font-size: 12px;
            color: var(--error);
            margin-top: 7px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Remember + forgot row */
        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 9px;
            cursor: pointer;
        }

        .checkbox-label input[type="checkbox"] {
            width: 16px; height: 16px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 0;
            cursor: pointer;
            accent-color: var(--accent);
        }

        .checkbox-label span {
            font-size: 13px;
            color: var(--muted);
            text-transform: none;
            letter-spacing: 0;
            font-weight: 400;
        }

        .forgot-link {
            font-size: 13px;
            color: var(--muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot-link:hover { color: var(--accent); }

        /* Submit button */
        .btn-primary {
            width: 100%;
            height: 50px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.03em;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform 0.18s, box-shadow 0.18s, background 0.18s;
            box-shadow: 0 4px 20px rgba(99,130,255,0.28);
        }

        .btn-primary::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(255,255,255,0.1) 0%, transparent 100%);
            pointer-events: none;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 28px rgba(99,130,255,0.38);
            background: #7491ff;
        }

        .btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(99,130,255,0.2);
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 28px 0;
            color: var(--muted);
            font-size: 12px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        /* Footer note */
        .form-footer {
            text-align: center;
            font-size: 12px;
            color: var(--muted);
            margin-top: 8px;
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .page { grid-template-columns: 1fr; }
            .left-panel { display: none; }
            .right-panel { padding: 40px 28px; }
        }
    </style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="page">

    {{-- ====== LEFT PANEL ====== --}}
    <div class="left-panel">

        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            </div>
            <span class="brand-name">SGSU</span>
        </div>

        <div class="left-content">
            <span class="left-tag">Plateforme universitaire</span>
            <h1 class="left-headline">
                La gestion des<br>
                soutenances,<br>
                <em>enfin structurée.</em>
            </h1>
            <p class="left-sub">
                Une plateforme centralisée pour les étudiants, encadreurs
                et responsables de filière. Plus de retards, plus d'échanges
                informels. Tout en un seul endroit.
            </p>

            <div class="stats">
                <div class="stat-item">
                    <div class="stat-num">100%</div>
                    <div class="stat-label">Traçabilité</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">4</div>
                    <div class="stat-label">Profils utilisateurs</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">0</div>
                    <div class="stat-label">Document perdu</div>
                </div>
            </div>
        </div>

        <div class="testimonial">
            <p class="testimonial-text">
                "Avant, je n'avais aucune visibilité sur l'avancement
                des mémoires. Maintenant tout est centralisé et je peux
                intervenir au bon moment."
            </p>
            <div class="testimonial-author">
                <div class="avatar">DR</div>
                <div class="author-info">
                    <div class="author-name">Dr. Responsable</div>
                    <div class="author-role">Responsable de filière — ESGIS</div>
                </div>
            </div>
        </div>

    </div>

    {{-- ====== RIGHT PANEL ====== --}}
    <div class="right-panel">
        <div class="form-card">

            {{-- Session status --}}
            @if (session('status'))
                <div class="alert-status">{{ session('status') }}</div>
            @endif

            <div class="form-header">
                <h2 class="form-title">Connexion</h2>
                <p class="form-subtitle">Accédez à votre espace personnel</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="field">
                    <label for="email">Adresse email</label>
                    <div class="input-wrap">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nom@exemple.com"
                            required
                            autofocus
                            autocomplete="username"
                        >
                        <svg class="input-icon" viewBox="0 0 24 24">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </div>
                    @error('email')
                        <div class="field-error">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="field">
                    <label for="password">Mot de passe</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••••"
                            required
                            autocomplete="current-password"
                        >
                        <svg class="input-icon" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </div>
                    @error('password')
                        <div class="field-error">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Meta row --}}
                <div class="form-meta">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" id="remember_me">
                        <span>Se souvenir de moi</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">
                            Mot de passe oublié ?
                        </a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-primary">
                    Se connecter
                </button>

            </form>

            <div class="form-footer">
                Systeme de Gestion des Soutenances Universitaires &mdash; ESGIS
            </div>

        </div>
    </div>

</div>

</body>
</html>