<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Encadreur — SGSU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,500;1,500&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{
            --bg:#09090e;--surface:#0f0f17;--surface2:#13131c;--surface3:#1a1a26;
            --border:rgba(255,255,255,0.06);--border-md:rgba(255,255,255,0.1);
            --text:#e6e6f0;--muted:#6a6a80;--faint:#38384a;
            --accent:#5b7cff;--accent-lt:rgba(91,124,255,0.12);--accent-gl:rgba(91,124,255,0.20);
            --green:#22c55e;--green-lt:rgba(34,197,94,0.12);
            --amber:#f59e0b;--amber-lt:rgba(245,158,11,0.12);
            --red:#ef4444;--red-lt:rgba(239,68,68,0.12);
            --purple:#a78bfa;--purple-lt:rgba(167,139,250,0.12);
            --sidebar-w:260px;
        }
        html,body{height:100%}
        body{background:var(--bg);color:var(--text);font-family:'DM Sans',sans-serif;font-size:15px;line-height:1.6;-webkit-font-smoothing:antialiased;display:flex}
        body::before{content:'';position:fixed;inset:0;background-image:linear-gradient(rgba(255,255,255,0.015) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.015) 1px,transparent 1px);background-size:52px 52px;pointer-events:none;z-index:0}

        /* SIDEBAR */
        .sidebar{width:var(--sidebar-w);height:100vh;position:fixed;top:0;left:0;background:var(--surface);border-right:1px solid var(--border);display:flex;flex-direction:column;z-index:50;transition:transform .3s}
        .sidebar-brand{display:flex;align-items:center;gap:12px;padding:24px 22px 20px;border-bottom:1px solid var(--border);text-decoration:none}
        .brand-icon{width:32px;height:32px;border-radius:8px;background:var(--accent);display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .brand-icon svg{width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .brand-name{font-family:'Playfair Display',serif;font-size:17px;font-weight:500;color:var(--text)}
        .sidebar-nav{flex:1;padding:16px 12px;overflow-y:auto}
        .nav-label{font-size:10px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--faint);padding:8px 10px 6px;margin-top:4px}
        .nav-item{display:flex;align-items:center;gap:11px;padding:9px 12px;border-radius:9px;font-size:13px;color:var(--muted);text-decoration:none;transition:background .18s,color .18s;margin-bottom:2px;position:relative}
        .nav-item:hover{background:rgba(255,255,255,0.04);color:var(--text)}
        .nav-item.active{background:var(--accent-lt);color:var(--accent);font-weight:500}
        .nav-item.active::before{content:'';position:absolute;left:0;top:20%;bottom:20%;width:3px;border-radius:99px;background:var(--accent)}
        .nav-item svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}
        .nav-badge{margin-left:auto;background:var(--accent);color:#fff;font-size:10px;font-weight:600;padding:2px 7px;border-radius:99px}
        .nav-badge.amber{background:var(--amber)}
        .nav-badge.green{background:var(--green)}
        .sidebar-user{padding:14px 12px;border-top:1px solid var(--border)}
        .user-card{display:flex;align-items:center;gap:11px;padding:10px 12px;border-radius:10px;background:var(--surface2);border:1px solid var(--border)}
        .user-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--purple));display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;color:#fff;flex-shrink:0}
        .user-name{font-size:13px;font-weight:500;color:var(--text)}
        .user-role{font-size:11px;color:var(--muted)}
        .logout-btn{margin-left:auto;background:none;border:none;cursor:pointer;padding:4px}
        .logout-btn svg{width:14px;height:14px;stroke:var(--muted);fill:none;stroke-width:2;stroke-linecap:round}

        /* TOPBAR */
        .topbar{position:fixed;top:0;left:var(--sidebar-w);right:0;height:60px;background:rgba(9,9,14,0.85);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 28px;gap:16px;z-index:40}
        .topbar-title{font-size:15px;font-weight:500;color:var(--text)}
        .topbar-sep{color:var(--faint);margin:0 4px}
        .topbar-sub{font-size:13px;color:var(--muted)}
        .topbar-right{margin-left:auto;display:flex;align-items:center;gap:12px}
        .topbar-btn{width:36px;height:36px;border-radius:9px;background:var(--surface2);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;transition:background .2s;text-decoration:none}
        .topbar-btn:hover{background:var(--surface3)}
        .topbar-btn svg{width:16px;height:16px;stroke:var(--muted);fill:none;stroke-width:1.8;stroke-linecap:round}
        .notif-dot{position:absolute;top:7px;right:7px;width:7px;height:7px;border-radius:50%;background:var(--accent);border:2px solid var(--bg)}
        .sidebar-toggle{display:none;background:none;border:none;cursor:pointer;padding:4px}
        .sidebar-toggle svg{width:20px;height:20px;stroke:var(--text);fill:none;stroke-width:2;stroke-linecap:round}

        /* MAIN */
        .main{margin-left:var(--sidebar-w);margin-top:60px;flex:1;padding:32px 28px;position:relative;z-index:1;min-height:calc(100vh - 60px)}
        .page-header{margin-bottom:24px}
        .page-title{font-family:'Playfair Display',serif;font-size:26px;font-weight:500;color:var(--text);margin-bottom:4px}
        .page-sub{font-size:13px;color:var(--muted)}

        /* ALERTS */
        .flash-success,.flash-error{display:flex;align-items:center;gap:12px;border-radius:12px;padding:13px 18px;margin-bottom:20px;font-size:13px}
        .flash-success{background:var(--green-lt);border:1px solid rgba(34,197,94,0.25);color:#86efac}
        .flash-error  {background:var(--red-lt);  border:1px solid rgba(239,68,68,0.25); color:#fca5a5}
        .flash-success svg,.flash-error svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;flex-shrink:0}

        /* STATS */
        .stats-row{display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:26px}
        .stat-card{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:18px 20px;transition:border-color .2s,transform .2s}
        .stat-card:hover{border-color:var(--border-md);transform:translateY(-2px)}
        .stat-card-hd{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px}
        .stat-icon{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center}
        .stat-icon svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
        .stat-icon.blue  {background:var(--accent-lt);color:var(--accent)}
        .stat-icon.green {background:var(--green-lt); color:var(--green)}
        .stat-icon.amber {background:var(--amber-lt); color:var(--amber)}
        .stat-icon.red   {background:var(--red-lt);   color:var(--red)}
        .stat-icon.purple{background:var(--purple-lt);color:var(--purple)}
        .stat-num{font-family:'Playfair Display',serif;font-size:28px;font-weight:500;color:var(--text);margin-bottom:2px}
        .stat-lbl{font-size:12px;color:var(--muted)}

        /* GRID */
        .grid-2{display:grid;grid-template-columns:1.6fr 1fr;gap:18px;margin-bottom:18px}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:18px}
        .grid-2eq{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px}

        /* CARD */
        .card{background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden}
        .card-hd{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border)}
        .card-title{font-size:14px;font-weight:500;color:var(--text)}
        .card-action{font-size:12px;color:var(--accent);text-decoration:none;font-weight:500;padding:5px 12px;background:var(--accent-lt);border-radius:7px;transition:background .2s}
        .card-action:hover{background:rgba(91,124,255,.2)}
        .card-body{padding:18px 20px}

        /* MEMOIRE TABLE */
        .memoire-table{width:100%;border-collapse:collapse}
        .memoire-table th{font-size:11px;font-weight:500;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);padding:10px 16px;text-align:left;border-bottom:1px solid var(--border)}
        .memoire-table td{padding:14px 16px;border-bottom:1px solid var(--border);vertical-align:middle}
        .memoire-table tr:last-child td{border-bottom:none}
        .memoire-table tr:hover td{background:rgba(255,255,255,.015)}

        /* ETUDIANT CELL */
        .etd-cell{display:flex;align-items:center;gap:11px}
        .etd-av{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--purple));display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:#fff;flex-shrink:0}
        .etd-name{font-size:13px;font-weight:500;color:var(--text)}
        .etd-email{font-size:11px;color:var(--muted)}

        /* TITRE CELL */
        .titre-cell{font-size:13px;color:var(--text);max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .version-tag{display:inline-block;font-size:10px;font-weight:500;padding:2px 7px;background:var(--surface3);border:1px solid var(--border);border-radius:99px;color:var(--muted);margin-left:6px;vertical-align:middle}

        /* STATUS PILL */
        .pill{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:99px;font-size:11px;font-weight:500;white-space:nowrap}
        .pill-dot{width:5px;height:5px;border-radius:50%;background:currentColor}
        .pill.draft    {background:var(--surface3);color:var(--muted)}
        .pill.pending  {background:var(--amber-lt); color:var(--amber)}
        .pill.validated{background:var(--green-lt); color:var(--green)}
        .pill.rejected {background:var(--red-lt);   color:var(--red)}
        .pill.active   {background:var(--accent-lt);color:var(--accent)}

        /* PROGRESS */
        .prog-wrap{display:flex;align-items:center;gap:10px}
        .prog-track{flex:1;height:4px;background:rgba(255,255,255,.06);border-radius:99px;overflow:hidden;cursor:pointer}
        .prog-fill{height:100%;border-radius:99px;background:var(--accent);transition:width .6s ease}
        .prog-pct{font-size:12px;font-weight:500;color:var(--text);min-width:32px;text-align:right}

        /* ACTION BUTTONS */
        .actions{display:flex;gap:6px}
        .btn-sm{display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:7px;font-size:12px;font-weight:500;cursor:pointer;text-decoration:none;border:none;transition:background .18s,transform .15s;font-family:'DM Sans',sans-serif}
        .btn-sm:hover{transform:translateY(-1px)}
        .btn-sm svg{width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round}
        .btn-sm.accent{background:var(--accent);color:#fff;box-shadow:0 2px 8px var(--accent-gl)}
        .btn-sm.accent:hover{background:#6d8fff}
        .btn-sm.ghost {background:var(--surface2);color:var(--text);border:1px solid var(--border)}
        .btn-sm.ghost:hover{background:var(--surface3)}
        .btn-sm.green {background:var(--green-lt);color:var(--green)}
        .btn-sm.green:hover{background:rgba(34,197,94,.2)}
        .btn-sm.red   {background:var(--red-lt);  color:var(--red)}
        .btn-sm.red:hover{background:rgba(239,68,68,.2)}

        /* OBS MINI */
        .obs-mini{display:flex;flex-direction:column;gap:10px}
        .obs-item{background:var(--surface2);border:1px solid var(--border);border-radius:10px;padding:12px 14px}
        .obs-hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
        .obs-auth{display:flex;align-items:center;gap:9px}
        .obs-av{width:26px;height:26px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--purple));display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:600;color:#fff}
        .obs-name{font-size:12px;font-weight:500;color:var(--text)}
        .obs-date{font-size:11px;color:var(--faint)}
        .obs-text{font-size:13px;color:var(--muted);line-height:1.6}
        .obs-tag{display:inline-block;font-size:10px;font-weight:500;padding:2px 8px;border-radius:99px}
        .obs-tag.correction {background:var(--amber-lt);color:var(--amber)}
        .obs-tag.remarque   {background:var(--accent-lt);color:var(--accent)}
        .obs-tag.validation {background:var(--green-lt); color:var(--green)}
        .obs-tag.information{background:var(--surface3);  color:var(--muted)}

        /* NOTIF LIST */
        .notif-list{display:flex;flex-direction:column}
        .notif-item{display:flex;align-items:flex-start;gap:11px;padding:13px 20px;border-bottom:1px solid var(--border);transition:background .15s}
        .notif-item:last-child{border-bottom:none}
        .notif-item:hover{background:rgba(255,255,255,.02)}
        .notif-icon{width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px}
        .notif-icon svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round}
        .notif-icon.blue  {background:var(--accent-lt);color:var(--accent)}
        .notif-icon.green {background:var(--green-lt); color:var(--green)}
        .notif-icon.amber {background:var(--amber-lt); color:var(--amber)}
        .notif-title{font-size:13px;font-weight:500;color:var(--text);margin-bottom:2px}
        .notif-text {font-size:12px;color:var(--muted);line-height:1.5}
        .notif-time {font-size:11px;color:var(--faint);white-space:nowrap}
        .notif-unread{width:7px;height:7px;border-radius:50%;background:var(--accent);flex-shrink:0;margin-top:7px}

        /* SOUTENANCE CARD */
        .sout-item{background:var(--surface2);border:1px solid var(--border);border-radius:12px;padding:16px 18px;margin-bottom:12px;transition:border-color .2s}
        .sout-item:last-child{margin-bottom:0}
        .sout-item:hover{border-color:rgba(91,124,255,.25)}
        .sout-hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
        .sout-name{font-size:13px;font-weight:500;color:var(--text)}
        .sout-meta{display:flex;align-items:center;gap:14px;font-size:12px;color:var(--muted)}
        .sout-meta svg{width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round}
        .sout-meta-item{display:flex;align-items:center;gap:5px}

        /* FORM MODAL */
        .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.65);backdrop-filter:blur(4px);z-index:200;display:none;align-items:center;justify-content:center}
        .modal-overlay.open{display:flex}
        .modal{background:var(--surface);border:1px solid var(--border-md);border-radius:18px;padding:28px;width:100%;max-width:480px;animation:fadeUp .25s ease}
        @keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
        .modal-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:500;color:var(--text);margin-bottom:20px}
        .form-group{margin-bottom:16px}
        .form-label{display:block;font-size:11px;font-weight:500;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin-bottom:8px}
        .form-select,.form-textarea{width:100%;background:rgba(255,255,255,.04);border:1px solid var(--border);border-radius:9px;padding:10px 14px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--text);outline:none;transition:border-color .2s,box-shadow .2s;-webkit-appearance:none}
        .form-select:focus,.form-textarea:focus{border-color:rgba(91,124,255,.55);box-shadow:0 0 0 3px rgba(91,124,255,.12)}
        .form-textarea{resize:vertical;min-height:110px;line-height:1.6}
        .form-select option{background:var(--surface)}
        .modal-actions{display:flex;gap:10px;justify-content:flex-end;margin-top:22px}
        .btn{display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:9px;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:500;cursor:pointer;border:none;transition:background .18s,transform .15s}
        .btn:hover{transform:translateY(-1px)}
        .btn svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round}
        .btn.accent{background:var(--accent);color:#fff;box-shadow:0 3px 12px var(--accent-gl)}
        .btn.accent:hover{background:#6d8fff}
        .btn.ghost {background:var(--surface2);color:var(--text);border:1px solid var(--border)}
        .btn.green {background:var(--green-lt);color:var(--green)}
        .btn.green:hover{background:rgba(34,197,94,.2)}
        .btn.red   {background:var(--red-lt);  color:var(--red)}
        .btn.red:hover{background:rgba(239,68,68,.2)}

        /* EMPTY */
        .empty{text-align:center;padding:36px 20px;color:var(--muted);font-size:13px}
        .empty svg{width:40px;height:40px;stroke:var(--faint);fill:none;stroke-width:1.5;stroke-linecap:round;margin:0 auto 12px;display:block;opacity:.4}

        /* OVERLAY / RESPONSIVE */
        .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:45}
        @media(max-width:1200px){.stats-row{grid-template-columns:repeat(3,1fr)}.grid-2{grid-template-columns:1fr}}
        @media(max-width:900px){.sidebar{transform:translateX(-100%)}.sidebar.open{transform:translateX(0)}.sidebar-overlay.show{display:block}.sidebar-toggle{display:flex}.main{margin-left:0}.topbar{left:0}.stats-row{grid-template-columns:repeat(2,1fr)}.grid-2eq{grid-template-columns:1fr}.grid-3{grid-template-columns:1fr}}
        @media(max-width:600px){.stats-row{grid-template-columns:1fr 1fr}.main{padding:18px 14px}}
    </style>
</head>
<body>

<div class="sidebar-overlay" id="overlay" onclick="closeSidebar()"></div>

{{-- ======== SIDEBAR ======== --}}
<aside class="sidebar" id="sidebar">
    <a href="{{ url('/') }}" class="sidebar-brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
        </div>
        <span class="brand-name">SGSU</span>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-label">Navigation</div>

        <a href="{{ route('encadreur.dashboard') }}" class="nav-item active">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Tableau de bord
        </a>

        <a href="#memoires" class="nav-item">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Mes etudiants
            @if($stats['soumis'] > 0)
                <span class="nav-badge amber">{{ $stats['soumis'] }}</span>
            @endif
        </a>

        <a href="#soutenances" class="nav-item">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Soutenances
            @if($soutenances->count() > 0)
                <span class="nav-badge">{{ $soutenances->count() }}</span>
            @endif
        </a>

        <a href="#observations" class="nav-item">
            <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Observations
        </a>

        <div class="nav-label" style="margin-top:12px">Compte</div>

        <a href="#notifications" class="nav-item">
            <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            Notifications
            @if($notifications->count() > 0)
                <span class="nav-badge">{{ $notifications->count() }}</span>
            @endif
        </a>

        <a href="#" class="nav-item">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Mon profil
        </a>
    </nav>

    <div class="sidebar-user">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr($encadreur->name, 0, 2)) }}</div>
            <div>
                <div class="user-name">{{ $encadreur->name }}</div>
                <div class="user-role">Encadreur</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn" title="Deconnexion">
                    <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- ======== TOPBAR ======== --}}
<header class="topbar">
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <svg viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <span class="topbar-title">Dashboard</span>
    <span class="topbar-sep">/</span>
    <span class="topbar-sub">Encadreur</span>
    <div class="topbar-right">
        <a href="#notifications" class="topbar-btn">
            <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            @if($notifications->count() > 0)<span class="notif-dot"></span>@endif
        </a>
        <a href="#" class="topbar-btn">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </a>
    </div>
</header>

{{-- ======== MAIN ======== --}}
<main class="main">

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="flash-success">
            <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="flash-error">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Page header --}}
    <div class="page-header">
        <h1 class="page-title">Bonjour, {{ $encadreur->name }}</h1>
        <p class="page-sub">
            Vous encadrez {{ $stats['total'] }} etudiant{{ $stats['total'] > 1 ? 's' : '' }} —
            {{ $stats['soumis'] }} en attente de retour —
            {{ date('d/m/Y') }}
        </p>
    </div>

    {{-- ── STATISTIQUES ── --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-card-hd">
                <div class="stat-icon blue"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
            </div>
            <div class="stat-num">{{ $stats['total'] }}</div>
            <div class="stat-lbl">Etudiants encadres</div>
        </div>

        <div class="stat-card">
            <div class="stat-card-hd">
                <div class="stat-icon amber"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            </div>
            <div class="stat-num">{{ $stats['soumis'] }}</div>
            <div class="stat-lbl">En attente de retour</div>
        </div>

        <div class="stat-card">
            <div class="stat-card-hd">
                <div class="stat-icon green"><svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
            </div>
            <div class="stat-num">{{ $stats['valides'] }}</div>
            <div class="stat-lbl">Memoires valides</div>
        </div>

        <div class="stat-card">
            <div class="stat-card-hd">
                <div class="stat-icon red"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
            </div>
            <div class="stat-num">{{ $stats['rejetes'] }}</div>
            <div class="stat-lbl">Rejetes</div>
        </div>

        <div class="stat-card">
            <div class="stat-card-hd">
                <div class="stat-icon purple"><svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div>
            </div>
            <div class="stat-num">{{ round($stats['progression_moy']) }}%</div>
            <div class="stat-lbl">Progression moyenne</div>
        </div>
    </div>

    {{-- ── LISTE DES MEMOIRES ── --}}
    <div class="card" id="memoires" style="margin-bottom:18px">
        <div class="card-hd">
            <span class="card-title">Memoires de mes etudiants</span>
            <span style="font-size:12px;color:var(--muted)">{{ $memoires->count() }} au total</span>
        </div>

        @if($memoires->isEmpty())
            <div class="empty">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Aucun etudiant ne vous est encore assigne.
            </div>
        @else
            <div style="overflow-x:auto">
                <table class="memoire-table">
                    <thead>
                        <tr>
                            <th>Etudiant</th>
                            <th>Titre du memoire</th>
                            <th>Statut</th>
                            <th>Progression</th>
                            <th>Depot</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($memoires as $memoire)
                        <tr>
                            {{-- Etudiant --}}
                            <td>
                                <div class="etd-cell">
                                    <div class="etd-av">{{ strtoupper(substr($memoire->etudiant->name, 0, 2)) }}</div>
                                    <div>
                                        <div class="etd-name">{{ $memoire->etudiant->name }}</div>
                                        <div class="etd-email">{{ $memoire->etudiant->email }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Titre --}}
                            <td>
                                <span class="titre-cell" title="{{ $memoire->titre }}">{{ $memoire->titre }}</span>
                                <span class="version-tag">v{{ $memoire->version }}</span>
                            </td>

                            {{-- Statut --}}
                            <td>
                                <span class="pill {{ $memoire->statut_color }}">
                                    <span class="pill-dot"></span>
                                    {{ $memoire->statut_label }}
                                </span>
                            </td>

                            {{-- Progression --}}
                            <td style="min-width:140px">
                                <div class="prog-wrap">
                                    <div class="prog-track"
                                         onclick="ouvrirProgressionModal({{ $memoire->id }}, {{ $memoire->progression }})"
                                         title="Cliquer pour modifier">
                                        <div class="prog-fill"
                                             style="width:{{ $memoire->progression }}%;
                                                    background:{{ $memoire->progression >= 80 ? 'var(--green)' : ($memoire->progression >= 40 ? 'var(--accent)' : 'var(--amber)') }}">
                                        </div>
                                    </div>
                                    <span class="prog-pct">{{ $memoire->progression }}%</span>
                                </div>
                            </td>

                            {{-- Date depot --}}
                            <td style="font-size:12px;color:var(--muted);white-space:nowrap">
                                {{ $memoire->date_depot ? $memoire->date_depot->format('d/m/Y') : '—' }}
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="actions">
                                    <a href="{{ route('encadreur.memoire.voir', $memoire) }}"
                                       class="btn-sm accent">
                                        <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        Voir
                                    </a>

                                    <button class="btn-sm ghost"
                                            onclick="ouvrirObsModal({{ $memoire->id }})">
                                        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                        Obs.
                                    </button>

                                    @if(in_array($memoire->statut, ['soumis','en_revision']))
                                        <button class="btn-sm green"
                                                onclick="confirmerValidation({{ $memoire->id }}, '{{ addslashes($memoire->etudiant->name) }}')">
                                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                            Valider
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ── SOUTENANCES + OBSERVATIONS ── --}}
    <div class="grid-2eq" id="soutenances">

        {{-- Soutenances --}}
        <div class="card">
            <div class="card-hd">
                <span class="card-title">Soutenances programmees</span>
                <span class="pill active">{{ $soutenances->count() }} a venir</span>
            </div>
            <div class="card-body">
                @forelse($soutenances as $sout)
                    <div class="sout-item">
                        <div class="sout-hd">
                            <div class="etd-cell">
                                <div class="etd-av" style="width:28px;height:28px;font-size:11px">
                                    {{ strtoupper(substr($sout->memoire->etudiant->name, 0, 2)) }}
                                </div>
                                <span class="sout-name">{{ $sout->memoire->etudiant->name }}</span>
                            </div>
                            <span class="pill validated">
                                <span class="pill-dot"></span>Planifiee
                            </span>
                        </div>
                        <div class="sout-meta">
                            <span class="sout-meta-item">
                                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                {{ $sout->date_heure ? $sout->date_heure->format('d/m/Y') : '—' }}
                            </span>
                            <span class="sout-meta-item">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                {{ $sout->date_heure ? $sout->date_heure->format('H\hi') : '—' }}
                            </span>
                            @if($sout->salle)
                                <span class="sout-meta-item">
                                    <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                    {{ $sout->salle->nom }}
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Aucune soutenance programmee pour l'instant.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Observations recentes --}}
        <div class="card" id="observations">
            <div class="card-hd">
                <span class="card-title">Mes observations recentes</span>
                <span style="font-size:12px;color:var(--muted)">{{ $observationsRecentes->count() }} cette session</span>
            </div>
            <div class="card-body">
                @forelse($observationsRecentes as $obs)
                    <div class="obs-item" style="margin-bottom:10px">
                        <div class="obs-hd">
                            <div class="obs-auth">
                                <div class="obs-av">{{ strtoupper(substr($obs->memoire->etudiant->name ?? 'E', 0, 2)) }}</div>
                                <div>
                                    <div class="obs-name">{{ $obs->memoire->etudiant->name ?? '—' }}</div>
                                    <div class="obs-date">{{ $obs->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <span class="obs-tag {{ $obs->type }}">{{ $obs->type_label }}</span>
                        </div>
                        <p class="obs-text">{{ Str::limit($obs->contenu, 120) }}</p>
                    </div>
                @empty
                    <div class="empty">
                        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        Aucune observation posee pour l'instant.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ── NOTIFICATIONS ── --}}
    <div class="card" id="notifications">
        <div class="card-hd">
            <span class="card-title">Notifications</span>
            @if($notifications->count() > 0)
                <button class="card-action"
                        onclick="marquerToutLu()"
                        style="cursor:pointer;background:none;border:none;color:var(--accent);font-size:12px;font-weight:500;padding:5px 12px;background:var(--accent-lt);border-radius:7px">
                    Tout marquer lu
                </button>
            @endif
        </div>

        @if($notifications->isEmpty())
            <div class="empty">
                <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                Aucune notification non lue.
            </div>
        @else
            <div class="notif-list">
                @foreach($notifications as $notif)
                    @php $data = $notif->data; @endphp
                    <div class="notif-item" id="notif-{{ $notif->id }}">
                        <div class="notif-icon {{ $data['type'] === 'depot' ? 'amber' : 'blue' }}">
                            <svg viewBox="0 0 24 24">
                                @if($data['icon'] ?? '' === 'check')
                                    <polyline points="20 6 9 17 4 12"/>
                                @elseif($data['icon'] ?? '' === 'alert')
                                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                @else
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
                                @endif
                            </svg>
                        </div>
                        <div style="flex:1;min-width:0">
                            <div class="notif-title">{{ $data['titre'] ?? 'Notification' }}</div>
                            <div class="notif-text">{{ $data['message'] ?? '' }}</div>
                        </div>
                        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px">
                            <span class="notif-time">{{ $notif->created_at->diffForHumans() }}</span>
                            <span class="notif-unread"></span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</main>

{{-- ======== MODAL : AJOUTER OBSERVATION ======== --}}
<div class="modal-overlay" id="obsModal">
    <div class="modal">
        <div class="modal-title">Ajouter une observation</div>
        <form method="POST" id="obsForm" action="">
            @csrf
            <div class="form-group">
                <label class="form-label">Type d'observation</label>
                <select name="type" class="form-select" required>
                    <option value="correction">Correction</option>
                    <option value="remarque">Remarque</option>
                    <option value="information">Information</option>
                    <option value="validation">Note de validation</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Contenu</label>
                <textarea name="contenu" class="form-textarea" placeholder="Redigez votre observation..." required maxlength="2000"></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn ghost" onclick="fermerModal('obsModal')">Annuler</button>
                <button type="submit" class="btn accent">
                    <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Envoyer
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ======== MODAL : VALIDATION ======== --}}
<div class="modal-overlay" id="validModal">
    <div class="modal">
        <div class="modal-title">Valider le memoire</div>
        <p style="font-size:14px;color:var(--muted);margin-bottom:22px;line-height:1.7">
            Vous etes sur le point de valider le memoire de <strong id="validEtudiantName" style="color:var(--text)"></strong>.
            Cette action notifiera l'etudiant et signalera au responsable que le dossier est pret pour la soutenance.
        </p>
        <form method="POST" id="validForm" action="">
            @csrf
            <div class="modal-actions">
                <button type="button" class="btn ghost" onclick="fermerModal('validModal')">Annuler</button>
                <button type="submit" class="btn green">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    Confirmer la validation
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ======== MODAL : REJET ======== --}}
<div class="modal-overlay" id="rejetModal">
    <div class="modal">
        <div class="modal-title">Rejeter le memoire</div>
        <form method="POST" id="rejetForm" action="">
            @csrf
            <div class="form-group">
                <label class="form-label">Motif du rejet</label>
                <textarea name="motif_rejet" class="form-textarea" placeholder="Expliquez clairement pourquoi le memoire est rejete..." required maxlength="1000"></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn ghost" onclick="fermerModal('rejetModal')">Annuler</button>
                <button type="submit" class="btn red">
                    <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    Confirmer le rejet
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ======== MODAL : PROGRESSION ======== --}}
<div class="modal-overlay" id="progModal">
    <div class="modal">
        <div class="modal-title">Mettre a jour la progression</div>
        <div class="form-group">
            <label class="form-label">Progression : <span id="progValue">0</span>%</label>
            <input type="range" id="progSlider" min="0" max="100" value="0"
                   style="width:100%;accent-color:var(--accent);margin-top:10px;cursor:pointer"
                   oninput="document.getElementById('progValue').textContent=this.value">
        </div>
        <div class="modal-actions">
            <button class="btn ghost" onclick="fermerModal('progModal')">Annuler</button>
            <button class="btn accent" onclick="sauvegarderProgression()">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Sauvegarder
            </button>
        </div>
    </div>
</div>

<script>
    // ── SIDEBAR ──
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('show');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('show');
    }

    // ── MODALS ──
    function fermerModal(id) {
        document.getElementById(id).classList.remove('open');
    }
    document.querySelectorAll('.modal-overlay').forEach(m => {
        m.addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('open');
        });
    });

    // ── MODAL OBSERVATION ──
    function ouvrirObsModal(memoireId) {
        const url = `/encadreur/memoire/${memoireId}/observation`;
        document.getElementById('obsForm').action = url;
        document.getElementById('obsModal').classList.add('open');
    }

    // ── MODAL VALIDATION ──
    function confirmerValidation(memoireId, etudiantName) {
        document.getElementById('validEtudiantName').textContent = etudiantName;
        document.getElementById('validForm').action = `/encadreur/memoire/${memoireId}/valider`;
        document.getElementById('validModal').classList.add('open');
    }

    // ── MODAL REJET ──
    function confirmerRejet(memoireId) {
        document.getElementById('rejetForm').action = `/encadreur/memoire/${memoireId}/rejeter`;
        document.getElementById('rejetModal').classList.add('open');
    }

    // ── MODAL PROGRESSION ──
    let currentMemoireId = null;
    function ouvrirProgressionModal(memoireId, valeurActuelle) {
        currentMemoireId = memoireId;
        document.getElementById('progSlider').value = valeurActuelle;
        document.getElementById('progValue').textContent = valeurActuelle;
        document.getElementById('progModal').classList.add('open');
    }

    function sauvegarderProgression() {
        const val = document.getElementById('progSlider').value;
        fetch(`/encadreur/memoire/${currentMemoireId}/progression`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ progression: parseInt(val) })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                fermerModal('progModal');
                window.location.reload();
            }
        });
    }

    // ── MARQUER NOTIFICATIONS LUES ──
    function marquerToutLu() {
        document.querySelectorAll('[id^="notif-"]').forEach(el => {
            const id = el.id.replace('notif-', '');
            fetch('/encadreur/notification/lue', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ id })
            });
            el.style.opacity = '0.5';
        });
        document.querySelector('.notif-dot')?.remove();
    }

    // ── ANIMATION PROGRESS BARS ──
    window.addEventListener('load', () => {
        document.querySelectorAll('.prog-fill').forEach(bar => {
            const w = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => { bar.style.width = w; }, 200);
        });
    });
</script>

</body>
</html>