<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — SGSU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:           #0a0a0f;
            --border:       rgba(255,255,255,0.07);
            --border-focus: rgba(99,130,255,0.55);
            --text:         #e8e8f0;
            --muted:        #6b6b80;
            --accent:       #6382ff;
            --accent-glow:  rgba(99,130,255,0.18);
            --error:        #ff6b6b;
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

        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(110px);
            pointer-events: none;
            z-index: 0;
        }
        .orb-1 { width: 500px; height: 500px; top: -140px; right: -100px; background: rgba(99,130,255,0.08); }
        .orb-2 { width: 360px; height: 360px; bottom: -80px; left: -80px; background: rgba(99,130,255,0.05); }

        .page {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── LEFT ── */
        .left-panel {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 52px 60px;
            border-right: 1px solid var(--border);
            background: linear-gradient(160deg, rgba(99,130,255,0.04) 0%, transparent 60%);
        }

        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-icon {
            width: 34px; height: 34px; border-radius: 8px;
            background: var(--accent);
            display: flex; align-items: center; justify-content: center;
        }
        .brand-icon svg { width: 17px; height: 17px; stroke: #fff; fill: none; stroke-width: 2; stroke-linecap: round; }
        .brand-name { font-family: 'Playfair Display', serif; font-size: 17px; font-weight: 500; color: var(--text); }

        .left-content { flex: 1; display: flex; flex-direction: column; justify-content: center; padding: 40px 0; }

        .left-tag {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 11px; font-weight: 500; letter-spacing: 0.12em;
            text-transform: uppercase; color: var(--accent); margin-bottom: 26px;
        }
        .left-tag::before { content: ''; display: block; width: 20px; height: 1px; background: var(--accent); }

        .left-headline {
            font-family: 'Playfair Display', serif;
            font-size: clamp(26px, 2.8vw, 42px);
            font-weight: 500; line-height: 1.22;
            color: var(--text); margin-bottom: 18px;
        }
        .left-headline em { font-style: italic; color: var(--accent); }

        .left-sub {
            font-size: 14px; color: var(--muted);
            max-width: 360px; line-height: 1.75; margin-bottom: 44px;
        }

        .steps { display: flex; flex-direction: column; gap: 18px; }
        .step { display: flex; align-items: flex-start; gap: 14px; }
        .step-num {
            width: 28px; height: 28px; border-radius: 50%;
            border: 1px solid rgba(99,130,255,0.35);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 500; color: var(--accent);
            flex-shrink: 0; margin-top: 2px;
        }
        .step-title { font-size: 13px; font-weight: 500; color: var(--text); margin-bottom: 2px; }
        .step-desc  { font-size: 12px; color: var(--muted); line-height: 1.6; }

        .info-card {
            background: rgba(99,130,255,0.06);
            border: 1px solid rgba(99,130,255,0.18);
            border-radius: 12px; padding: 20px 24px;
            display: flex; align-items: flex-start; gap: 14px;
        }
        .info-card-icon {
            width: 34px; height: 34px; border-radius: 8px;
            background: rgba(99,130,255,0.15);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .info-card-icon svg { width: 16px; height: 16px; stroke: var(--accent); fill: none; stroke-width: 2; stroke-linecap: round; }
        .info-card-text { font-size: 13px; color: #9090b8; line-height: 1.65; }
        .info-card-text strong { color: var(--text); font-weight: 500; }

        /* ── RIGHT ── */
        .right-panel {
            display: flex; align-items: center; justify-content: center;
            padding: 52px 60px; overflow-y: auto;
        }

        .form-card {
            width: 100%; max-width: 420px;
            animation: fadeUp 0.5s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-header { margin-bottom: 32px; }
        .form-title { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 500; color: var(--text); margin-bottom: 6px; }
        .form-subtitle { font-size: 13px; color: var(--muted); }

        /* ── ROLE SELECTOR ── */
        .role-label {
            display: block; font-size: 11px; font-weight: 500;
            letter-spacing: 0.06em; text-transform: uppercase;
            color: var(--muted); margin-bottom: 10px;
        }
        .role-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 24px; }
        .role-option { display: none; }
        .role-tile {
            display: flex; flex-direction: column; align-items: center; gap: 6px;
            padding: 14px 10px; border: 1px solid var(--border); border-radius: 10px;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
            background: rgba(255,255,255,0.02);
        }
        .role-tile:hover { border-color: rgba(99,130,255,0.35); background: rgba(99,130,255,0.04); }
        .role-option:checked + .role-tile { border-color: var(--accent); background: rgba(99,130,255,0.08); }
        .role-tile-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(255,255,255,0.05);
            display: flex; align-items: center; justify-content: center;
        }
        .role-tile-icon svg { width: 16px; height: 16px; stroke: var(--muted); fill: none; stroke-width: 1.8; stroke-linecap: round; }
        .role-option:checked + .role-tile .role-tile-icon { background: rgba(99,130,255,0.18); }
        .role-option:checked + .role-tile .role-tile-icon svg { stroke: var(--accent); }
        .role-tile-name { font-size: 12px; font-weight: 500; color: var(--muted); text-align: center; }
        .role-option:checked + .role-tile .role-tile-name { color: var(--text); }

        /* ── FIELDS ── */
        .fields-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px; }
        .field { margin-bottom: 18px; }

        label.field-label {
            display: block; font-size: 11px; font-weight: 500;
            letter-spacing: 0.06em; text-transform: uppercase;
            color: var(--muted); margin-bottom: 8px;
        }

        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            width: 15px; height: 15px;
            stroke: var(--muted); fill: none; stroke-width: 1.8; stroke-linecap: round;
            pointer-events: none; transition: stroke 0.2s;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%; height: 46px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0 14px 0 40px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px; color: var(--text);
            outline: none; -webkit-appearance: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }
        input::placeholder { color: #3a3a52; }
        input:focus {
            border-color: var(--border-focus);
            background: rgba(99,130,255,0.04);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .strength-bar { display: flex; gap: 4px; margin-top: 8px; }
        .strength-seg {
            flex: 1; height: 3px; border-radius: 2px;
            background: rgba(255,255,255,0.08);
            transition: background 0.3s;
        }

        .field-error {
            font-size: 12px; color: var(--error);
            margin-top: 6px; display: flex; align-items: center; gap: 5px;
        }

        .divider {
            display: flex; align-items: center; gap: 12px;
            color: var(--muted); font-size: 11px;
            letter-spacing: 0.06em; text-transform: uppercase;
            margin: 22px 0;
        }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        .btn-primary {
            width: 100%; height: 48px;
            background: var(--accent); color: #fff;
            border: none; border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px; font-weight: 500; letter-spacing: 0.03em;
            cursor: pointer; position: relative; overflow: hidden;
            transition: transform 0.18s, box-shadow 0.18s, background 0.18s;
            box-shadow: 0 4px 18px rgba(99,130,255,0.28);
        }
        .btn-primary::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(180deg, rgba(255,255,255,0.1) 0%, transparent 100%);
            pointer-events: none;
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 26px rgba(99,130,255,0.38); background: #7491ff; }
        .btn-primary:active { transform: translateY(0); }

        .login-link { text-align: center; font-size: 13px; color: var(--muted); margin-top: 20px; }
        .login-link a { color: var(--accent); text-decoration: none; font-weight: 500; }
        .login-link a:hover { text-decoration: underline; }

        /* ══════════════════════════════
           RESPONSIVE
        ══════════════════════════════ */

        /* Tablet paysage : left panel plus etroit */
        @media (max-width: 1100px) {
            .left-panel { padding: 40px 40px; }
            .right-panel { padding: 40px 40px; }
            .left-sub { max-width: 100%; }
        }

        /* Tablet portrait : masquer left panel */
        @media (max-width: 900px) {
            .page { grid-template-columns: 1fr; min-height: 100vh; }
            .left-panel { display: none; }
            .right-panel {
                padding: 40px 28px;
                align-items: flex-start;
                min-height: 100vh;
            }
            .form-card { max-width: 100%; }
        }

        /* Mobile large */
        @media (max-width: 640px) {
            .right-panel { padding: 32px 20px; }
            .form-title { font-size: 24px; }
            .form-header { margin-bottom: 24px; }

            /* Role grid : 2 colonnes maintenues mais tiles plus compactes */
            .role-tile { padding: 12px 8px; gap: 5px; }
            .role-tile-name { font-size: 11px; }
            .role-tile-icon { width: 28px; height: 28px; }
            .role-tile-icon svg { width: 14px; height: 14px; }

            /* Fields row : colonne unique sur mobile */
            .fields-row { grid-template-columns: 1fr; gap: 0; margin-bottom: 0; }
            .fields-row > div { margin-bottom: 18px; }
        }

        /* Mobile petit */
        @media (max-width: 400px) {
            .right-panel { padding: 24px 16px; }

            /* Role grid : 1 colonne sur tres petit ecran */
            .role-grid { grid-template-columns: 1fr 1fr; gap: 6px; }
            .role-tile { padding: 10px 6px; }

            input[type="text"],
            input[type="email"],
            input[type="password"] { font-size: 16px; /* evite zoom iOS */ }
        }

        /* Hauteur reduite (landscape mobile) */
        @media (max-height: 600px) and (max-width: 900px) {
            .right-panel { padding: 24px 28px; align-items: flex-start; }
            .form-header { margin-bottom: 20px; }
            .role-grid { margin-bottom: 16px; }
            .field { margin-bottom: 14px; }
            .btn-primary { margin-top: 16px !important; }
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
            <span class="left-tag">Créer un compte</span>
            <h1 class="left-headline">
                Rejoignez la<br>
                plateforme en<br>
                <em>quelques secondes.</em>
            </h1>
            <p class="left-sub">
                Votre espace personnel vous attend. Déposez vos documents,
                suivez vos validations et préparez votre soutenance
                depuis un seul endroit.
            </p>

            <div class="steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <div class="step-body">
                        <div class="step-title">Créez votre compte</div>
                        <div class="step-desc">Renseignez vos informations et choisissez votre profil.</div>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <div class="step-body">
                        <div class="step-title">Accédez à votre espace</div>
                        <div class="step-desc">Votre tableau de bord est personnalisé selon votre rôle.</div>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <div class="step-body">
                        <div class="step-title">Suivez votre parcours</div>
                        <div class="step-desc">Dépôts, validations et soutenances réunis en un seul endroit.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-card-icon">
                <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <p class="info-card-text">
                <strong>Vos données sont sécurisées.</strong>
                L'accès est réservé aux membres de l'établissement.
                Votre compte sera activé par un administrateur
                après vérification.
            </p>
        </div>

    </div>

    {{-- ====== RIGHT PANEL ====== --}}
    <div class="right-panel">
        <div class="form-card">

            <div class="form-header">
                <h2 class="form-title">Inscription</h2>
                <p class="form-subtitle">Créez votre espace universitaire</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Role selector --}}
                <span class="role-label">Votre profil</span>
                <div class="role-grid">

                    <label>
                        <input class="role-option" type="radio" name="role" value="etudiant" {{ old('role','etudiant') === 'etudiant' ? 'checked' : '' }}>
                        <div class="role-tile">
                            <div class="role-tile-icon">
                                <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5-10-5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                            </div>
                            <span class="role-tile-name">Etudiant</span>
                        </div>
                    </label>

                    <label>
                        <input class="role-option" type="radio" name="role" value="encadreur" {{ old('role') === 'encadreur' ? 'checked' : '' }}>
                        <div class="role-tile">
                            <div class="role-tile-icon">
                                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </div>
                            <span class="role-tile-name">Encadreur</span>
                        </div>
                    </label>

                    <label>
                        <input class="role-option" type="radio" name="role" value="responsable" {{ old('role') === 'responsable' ? 'checked' : '' }}>
                        <div class="role-tile">
                            <div class="role-tile-icon">
                                <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                            </div>
                            <span class="role-tile-name">Responsable</span>
                        </div>
                    </label>

                    <label>
                        <input class="role-option" type="radio" name="role" value="admin" {{ old('role') === 'admin' ? 'checked' : '' }}>
                        <div class="role-tile">
                            <div class="role-tile-icon">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>
                            </div>
                            <span class="role-tile-name">Administrateur</span>
                        </div>
                    </label>

                </div>
                @error('role')
                    <div class="field-error" style="margin-bottom:14px;margin-top:-16px">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </div>
                @enderror

                {{-- Name + Matricule --}}
                <div class="fields-row">
                    <div>
                        <label class="field-label" for="name">Nom complet</label>
                        <div class="input-wrap">
                            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Votre nom" required autofocus autocomplete="name">
                            <svg class="input-icon" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        @error('name')
                            <div class="field-error">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div>
                        <label class="field-label" for="matricule">Matricule</label>
                        <div class="input-wrap">
                            <input type="text" id="matricule" name="matricule" value="{{ old('matricule') }}" placeholder="2021AL001" autocomplete="off">
                            <svg class="input-icon" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        </div>
                        @error('matricule')
                            <div class="field-error">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="divider">Informations de connexion</div>

                {{-- Email --}}
                <div class="field">
                    <label class="field-label" for="email">Adresse email</label>
                    <div class="input-wrap">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nom@exemple.com" required autocomplete="username">
                        <svg class="input-icon" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    @error('email')
                        <div class="field-error">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Passwords --}}
                <div class="fields-row">
                    <div>
                        <label class="field-label" for="password">Mot de passe</label>
                        <div class="input-wrap">
                            <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="new-password" oninput="updateStrength(this.value)">
                            <svg class="input-icon" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <div class="strength-bar">
                            <div class="strength-seg" id="s1"></div>
                            <div class="strength-seg" id="s2"></div>
                            <div class="strength-seg" id="s3"></div>
                            <div class="strength-seg" id="s4"></div>
                        </div>
                        @error('password')
                            <div class="field-error">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div>
                        <label class="field-label" for="password_confirmation">Confirmation</label>
                        <div class="input-wrap">
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password">
                            <svg class="input-icon" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        </div>
                        @error('password_confirmation')
                            <div class="field-error">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn-primary" style="margin-top:26px">
                    Créer mon compte
                </button>

            </form>

            <p class="login-link">
                Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
            </p>

        </div>
    </div>

</div>

<script>
function updateStrength(val) {
    const segs = ['s1','s2','s3','s4'].map(id => document.getElementById(id));
    let score = 0;
    if (val.length >= 8)            score++;
    if (/[A-Z]/.test(val))         score++;
    if (/[0-9]/.test(val))         score++;
    if (/[^A-Za-z0-9]/.test(val))  score++;
    const colors = ['#ef4444','#f97316','#eab308','#22c55e'];
    segs.forEach((seg, i) => {
        seg.style.background = i < score ? colors[score - 1] : 'rgba(255,255,255,0.08)';
    });
}
</script>

</body>
</html>