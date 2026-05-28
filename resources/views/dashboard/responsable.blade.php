<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Responsable — SGSU</title>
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
        .nav-badge{margin-left:auto;color:#fff;font-size:10px;font-weight:600;padding:2px 7px;border-radius:99px;background:var(--accent)}
        .nav-badge.amber{background:var(--amber)}
        .nav-badge.red{background:var(--red)}
        .sidebar-user{padding:14px 12px;border-top:1px solid var(--border)}
        .user-card{display:flex;align-items:center;gap:11px;padding:10px 12px;border-radius:10px;background:var(--surface2);border:1px solid var(--border)}
        .user-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#22c55e,#5b7cff);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;color:#fff;flex-shrink:0}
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
        .notif-dot{position:absolute;top:7px;right:7px;width:7px;height:7px;border-radius:50%;background:var(--red);border:2px solid var(--bg)}
        .sidebar-toggle{display:none;background:none;border:none;cursor:pointer;padding:4px}
        .sidebar-toggle svg{width:20px;height:20px;stroke:var(--text);fill:none;stroke-width:2;stroke-linecap:round}

        /* MAIN */
        .main{margin-left:var(--sidebar-w);margin-top:60px;flex:1;padding:32px 28px;position:relative;z-index:1}
        .page-header{margin-bottom:24px}
        .page-title{font-family:'Playfair Display',serif;font-size:26px;font-weight:500;color:var(--text);margin-bottom:4px}
        .page-sub{font-size:13px;color:var(--muted)}

        /* FLASH */
        .flash{display:flex;align-items:center;gap:12px;border-radius:12px;padding:13px 18px;margin-bottom:20px;font-size:13px}
        .flash.success{background:var(--green-lt);border:1px solid rgba(34,197,94,.25);color:#86efac}
        .flash.error  {background:var(--red-lt);  border:1px solid rgba(239,68,68,.25); color:#fca5a5}
        .flash svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;flex-shrink:0}

        /* STATS */
        .stats-row{display:grid;grid-template-columns:repeat(6,1fr);gap:13px;margin-bottom:24px}
        .stat-card{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:16px 18px;transition:border-color .2s,transform .2s}
        .stat-card:hover{border-color:var(--border-md);transform:translateY(-2px)}
        .stat-icon{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;margin-bottom:12px}
        .stat-icon svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
        .stat-icon.blue  {background:var(--accent-lt);color:var(--accent)}
        .stat-icon.green {background:var(--green-lt); color:var(--green)}
        .stat-icon.amber {background:var(--amber-lt); color:var(--amber)}
        .stat-icon.red   {background:var(--red-lt);   color:var(--red)}
        .stat-icon.purple{background:var(--purple-lt);color:var(--purple)}
        .stat-icon.teal  {background:rgba(20,184,166,.12);color:#14b8a6}
        .stat-num{font-family:'Playfair Display',serif;font-size:26px;font-weight:500;color:var(--text);margin-bottom:2px}
        .stat-lbl{font-size:11px;color:var(--muted);line-height:1.4}

        /* TABS */
        .tabs{display:flex;gap:4px;background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:4px;margin-bottom:20px;width:fit-content}
        .tab{padding:8px 18px;border-radius:7px;font-size:13px;font-weight:500;cursor:pointer;color:var(--muted);border:none;background:none;font-family:'DM Sans',sans-serif;transition:background .18s,color .18s}
        .tab.active{background:var(--accent-lt);color:var(--accent)}
        .tab-panel{display:none}
        .tab-panel.active{display:block}

        /* GRID */
        .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:18px}

        /* CARD */
        .card{background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;margin-bottom:18px}
        .card:last-child{margin-bottom:0}
        .card-hd{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border)}
        .card-title{font-size:14px;font-weight:500;color:var(--text)}
        .card-body{padding:18px 20px}

        /* TABLE */
        .tbl{width:100%;border-collapse:collapse}
        .tbl th{font-size:11px;font-weight:500;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);padding:10px 14px;text-align:left;border-bottom:1px solid var(--border)}
        .tbl td{padding:13px 14px;border-bottom:1px solid var(--border);vertical-align:middle;font-size:13px}
        .tbl tr:last-child td{border-bottom:none}
        .tbl tr:hover td{background:rgba(255,255,255,.012)}
        .tbl-scroll{overflow-x:auto}

        /* CELLS */
        .user-cell{display:flex;align-items:center;gap:10px}
        .av{width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:#fff;flex-shrink:0;background:linear-gradient(135deg,var(--accent),var(--purple))}
        .av.green{background:linear-gradient(135deg,var(--green),#14b8a6)}
        .cell-name{font-size:13px;font-weight:500;color:var(--text)}
        .cell-sub{font-size:11px;color:var(--muted)}
        .titre-trunc{max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--text)}

        /* STATUS PILL */
        .pill{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:99px;font-size:11px;font-weight:500;white-space:nowrap}
        .pill-dot{width:5px;height:5px;border-radius:50%;background:currentColor}
        .pill.draft    {background:var(--surface3);color:var(--muted)}
        .pill.pending  {background:var(--amber-lt); color:var(--amber)}
        .pill.validated{background:var(--green-lt); color:var(--green)}
        .pill.rejected {background:var(--red-lt);   color:var(--red)}
        .pill.planned  {background:var(--accent-lt);color:var(--accent)}
        .pill.none     {background:var(--red-lt);   color:var(--red)}

        /* BUTTONS */
        .btn-sm{display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:7px;font-size:12px;font-weight:500;cursor:pointer;text-decoration:none;border:none;font-family:'DM Sans',sans-serif;transition:background .18s,transform .15s}
        .btn-sm:hover{transform:translateY(-1px)}
        .btn-sm svg{width:12px;height:12px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round}
        .btn-sm.accent{background:var(--accent);color:#fff}
        .btn-sm.accent:hover{background:#6d8fff}
        .btn-sm.ghost{background:var(--surface2);color:var(--text);border:1px solid var(--border)}
        .btn-sm.ghost:hover{background:var(--surface3)}
        .btn-sm.red{background:var(--red-lt);color:var(--red)}
        .btn-sm.red:hover{background:rgba(239,68,68,.2)}
        .btn-sm.green{background:var(--green-lt);color:var(--green)}
        .btn-sm.amber{background:var(--amber-lt);color:var(--amber)}
        .actions{display:flex;gap:6px;align-items:center}

        /* SOUTENANCE CARD */
        .sout-card{background:var(--surface2);border:1px solid var(--border);border-radius:12px;padding:18px 20px;margin-bottom:12px;transition:border-color .2s}
        .sout-card:last-child{margin-bottom:0}
        .sout-card:hover{border-color:rgba(91,124,255,.25)}
        .sout-hd{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px}
        .sout-info{}
        .sout-etudiant{font-size:14px;font-weight:500;color:var(--text);margin-bottom:3px}
        .sout-titre{font-size:12px;color:var(--muted);max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .sout-meta{display:flex;flex-wrap:wrap;gap:14px;font-size:12px;color:var(--muted);margin-bottom:12px}
        .sout-meta-item{display:flex;align-items:center;gap:5px}
        .sout-meta-item svg{width:12px;height:12px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round}
        .jury-chips{display:flex;flex-wrap:wrap;gap:7px}
        .jury-chip{display:flex;align-items:center;gap:6px;padding:4px 10px;background:var(--surface);border:1px solid var(--border);border-radius:99px;font-size:11px;color:var(--muted)}
        .jury-chip-role{font-size:10px;font-weight:500;padding:1px 6px;border-radius:99px}
        .jury-chip-role.president {background:var(--accent-lt);color:var(--accent)}
        .jury-chip-role.directeur {background:var(--green-lt); color:var(--green)}
        .jury-chip-role.rapporteur{background:var(--purple-lt);color:var(--purple)}

        /* ENCADREUR LOAD */
        .enc-load{display:flex;align-items:center;gap:10px;padding:12px 14px;background:var(--surface2);border:1px solid var(--border);border-radius:10px;margin-bottom:10px;transition:border-color .2s}
        .enc-load:hover{border-color:var(--border-md)}
        .enc-load-bar{flex:1;height:4px;background:rgba(255,255,255,.06);border-radius:99px;overflow:hidden}
        .enc-load-fill{height:100%;border-radius:99px}
        .enc-load-num{font-size:12px;font-weight:500;color:var(--text);min-width:24px;text-align:right}

        /* PROGRESS */
        .prog-track{height:4px;background:rgba(255,255,255,.06);border-radius:99px;overflow:hidden}
        .prog-fill{height:100%;border-radius:99px;background:var(--accent)}

        /* MODAL */
        .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.65);backdrop-filter:blur(4px);z-index:200;display:none;align-items:center;justify-content:center;padding:20px}
        .modal-overlay.open{display:flex}
        .modal{background:var(--surface);border:1px solid var(--border-md);border-radius:18px;padding:28px;width:100%;max-width:540px;max-height:90vh;overflow-y:auto;animation:fadeUp .25s ease}
        @keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
        .modal-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:500;color:var(--text);margin-bottom:22px}
        .modal-sub{font-size:13px;color:var(--muted);margin-bottom:20px;line-height:1.6}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .form-group{margin-bottom:15px}
        .form-label{display:block;font-size:11px;font-weight:500;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin-bottom:7px}
        .form-select,.form-input{width:100%;background:rgba(255,255,255,.04);border:1px solid var(--border);border-radius:9px;padding:10px 14px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--text);outline:none;transition:border-color .2s,box-shadow .2s;-webkit-appearance:none}
        .form-select:focus,.form-input:focus{border-color:rgba(91,124,255,.55);box-shadow:0 0 0 3px rgba(91,124,255,.12)}
        .form-select option{background:var(--surface)}
        .modal-actions{display:flex;gap:10px;justify-content:flex-end;margin-top:22px}
        .btn{display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:9px;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:500;cursor:pointer;border:none;transition:background .18s,transform .15s}
        .btn:hover{transform:translateY(-1px)}
        .btn svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round}
        .btn.accent{background:var(--accent);color:#fff;box-shadow:0 3px 12px var(--accent-gl)}
        .btn.accent:hover{background:#6d8fff}
        .btn.ghost{background:var(--surface2);color:var(--text);border:1px solid var(--border)}
        .btn.red{background:var(--red-lt);color:var(--red)}
        .conflict-alert{display:none;background:var(--red-lt);border:1px solid rgba(239,68,68,.25);border-radius:9px;padding:10px 14px;font-size:12px;color:#fca5a5;margin-bottom:14px}
        .conflict-alert.show{display:flex;align-items:center;gap:8px}
        .conflict-alert svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;flex-shrink:0}

        /* NOTIF */
        .notif-list{display:flex;flex-direction:column}
        .notif-item{display:flex;align-items:flex-start;gap:11px;padding:13px 20px;border-bottom:1px solid var(--border);transition:background .15s}
        .notif-item:last-child{border-bottom:none}
        .notif-item:hover{background:rgba(255,255,255,.02)}
        .notif-icon{width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .notif-icon svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round}
        .notif-icon.blue{background:var(--accent-lt);color:var(--accent)}
        .notif-icon.amber{background:var(--amber-lt);color:var(--amber)}
        .notif-title{font-size:13px;font-weight:500;color:var(--text);margin-bottom:2px}
        .notif-text{font-size:12px;color:var(--muted)}
        .notif-time{font-size:11px;color:var(--faint);white-space:nowrap}
        .notif-unread{width:7px;height:7px;border-radius:50%;background:var(--accent);margin-top:7px;flex-shrink:0}

        /* EMPTY */
        .empty{text-align:center;padding:32px 20px;color:var(--muted);font-size:13px}
        .empty svg{width:36px;height:36px;stroke:var(--faint);fill:none;stroke-width:1.5;stroke-linecap:round;margin:0 auto 10px;display:block;opacity:.35}

        /* SIDEBAR OVERLAY */
        .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:45}

        @media(max-width:1300px){.stats-row{grid-template-columns:repeat(3,1fr)}}
        @media(max-width:1000px){.grid-2{grid-template-columns:1fr}.grid-3{grid-template-columns:1fr 1fr}}
        @media(max-width:900px){.sidebar{transform:translateX(-100%)}.sidebar.open{transform:translateX(0)}.sidebar-overlay.show{display:block}.sidebar-toggle{display:flex}.main{margin-left:0}.topbar{left:0}}
        @media(max-width:640px){.stats-row{grid-template-columns:repeat(2,1fr)}.form-row{grid-template-columns:1fr}.main{padding:18px 14px}}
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
        <div class="nav-label">Vue d'ensemble</div>

        <a href="#" class="nav-item active" onclick="showTab('overview')">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Tableau de bord
        </a>

        <div class="nav-label" style="margin-top:12px">Gestion</div>

        <a href="#" class="nav-item" onclick="showTab('affectation')">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="23" y1="11" x2="17" y2="11"/><line x1="20" y1="8" x2="20" y2="14"/></svg>
            Affectation encadreurs
            @if($stats['sans_encadreur'] > 0)
                <span class="nav-badge red">{{ $stats['sans_encadreur'] }}</span>
            @endif
        </a>

        <a href="#" class="nav-item" onclick="showTab('planification')">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Programmer soutenances
            @if($stats['a_planifier'] > 0)
                <span class="nav-badge amber">{{ $stats['a_planifier'] }}</span>
            @endif
        </a>

        <a href="#" class="nav-item" onclick="showTab('soutenances')">
            <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            Soutenances planifiees
            <span class="nav-badge">{{ $stats['soutenances_plan'] }}</span>
        </a>

        <a href="#" class="nav-item" onclick="showTab('etudiants')">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Tous les etudiants
        </a>

        <div class="nav-label" style="margin-top:12px">Compte</div>

        <a href="#" class="nav-item">
            <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            Notifications
            @if(($notifications ?? collect())->count() > 0)
                <span class="nav-badge">{{ $notifications->count() }}</span>
            @endif
        </a>

    </nav>

    <div class="sidebar-user">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr($responsable->name, 0, 2)) }}</div>
            <div>
                <div class="user-name">{{ $responsable->name }}</div>
                <div class="user-role">Responsable de filiere</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn" type="submit" title="Deconnexion">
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
    <span class="topbar-sub">Responsable de filiere</span>
    <div class="topbar-right">
        <button class="topbar-btn" onclick="showTab('planification')" title="Programmer une soutenance" style="background:var(--accent-lt);border-color:rgba(91,124,255,.25)">
            <svg viewBox="0 0 24 24" style="stroke:var(--accent)"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        </button>
        <a href="#" class="topbar-btn">
            <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            @if($notifications->count() > 0)<span class="notif-dot"></span>@endif
        </a>
    </div>
</header>

{{-- ======== MAIN ======== --}}
<main class="main">

    @if(session('success'))
        <div class="flash success">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="flash error">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="page-header">
        <h1 class="page-title">Bonjour, {{ $responsable->name }}</h1>
        <p class="page-sub">
            {{ $stats['total_etudiants'] }} etudiants —
            {{ $stats['sans_encadreur'] }} sans encadreur —
            {{ $stats['a_planifier'] }} memoires a planifier
        </p>
    </div>

    {{-- TABS --}}
    <div class="tabs">
        <button class="tab active" onclick="showTab('overview')"   id="tab-overview">Vue d'ensemble</button>
        <button class="tab"        onclick="showTab('affectation')" id="tab-affectation">
            Affectation
            @if($stats['sans_encadreur'] > 0)
                ({{ $stats['sans_encadreur'] }})
            @endif
        </button>
        <button class="tab"        onclick="showTab('planification')" id="tab-planification">
            Programmer
            @if($stats['a_planifier'] > 0)
                ({{ $stats['a_planifier'] }})
            @endif
        </button>
        <button class="tab"        onclick="showTab('soutenances')"   id="tab-soutenances">Soutenances</button>
        <button class="tab"        onclick="showTab('etudiants')"     id="tab-etudiants">Etudiants</button>
    </div>

    {{-- ════════════ TAB : VUE D'ENSEMBLE ════════════ --}}
    <div class="tab-panel active" id="panel-overview">

        {{-- Stats --}}
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon blue"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                <div class="stat-num">{{ $stats['total_etudiants'] }}</div>
                <div class="stat-lbl">Etudiants total</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon amber"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                <div class="stat-num">{{ $stats['memoires_soumis'] }}</div>
                <div class="stat-lbl">Memoires en revision</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
                <div class="stat-num">{{ $stats['memoires_valides'] }}</div>
                <div class="stat-lbl">Memoires valides</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
                <div class="stat-num">{{ $stats['soutenances_plan'] }}</div>
                <div class="stat-lbl">Soutenances planifiees</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/><line x1="23" y1="11" x2="17" y2="11"/></svg></div>
                <div class="stat-num">{{ $stats['sans_encadreur'] }}</div>
                <div class="stat-lbl">Sans encadreur</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon teal"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"/></svg></div>
                <div class="stat-num">{{ $stats['a_planifier'] }}</div>
                <div class="stat-lbl">A planifier</div>
            </div>
        </div>

        <div class="grid-2">
            {{-- Charge par encadreur --}}
            <div class="card">
                <div class="card-hd">
                    <span class="card-title">Charge des encadreurs</span>
                    <span style="font-size:12px;color:var(--muted)">{{ $encadreurs->count() }} encadreurs</span>
                </div>
                <div class="card-body">
                    @forelse($encadreurs as $enc)
                        @php
                            $max   = $encadreurs->max('memoires_encadres_count') ?: 1;
                            $pct   = round(($enc->memoires_encadres_count / $max) * 100);
                            $color = $pct > 70 ? 'var(--red)' : ($pct > 40 ? 'var(--amber)' : 'var(--green)');
                        @endphp
                        <div class="enc-load">
                            <div class="av green" style="width:28px;height:28px;font-size:11px">{{ strtoupper(substr($enc->name,0,2)) }}</div>
                            <div style="flex:1;min-width:0">
                                <div style="font-size:12px;font-weight:500;color:var(--text);margin-bottom:5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $enc->name }}</div>
                                <div class="enc-load-bar">
                                    <div class="enc-load-fill" style="width:{{ $pct }}%;background:{{ $color }};height:100%"></div>
                                </div>
                            </div>
                            <div class="enc-load-num">{{ $enc->memoires_encadres_count }}</div>
                        </div>
                    @empty
                        <div class="empty">
                            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                            Aucun encadreur enregistre.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Prochaines soutenances --}}
            <div class="card">
                <div class="card-hd">
                    <span class="card-title">Prochaines soutenances</span>
                    <button class="btn-sm accent" onclick="showTab('planification')" style="font-size:11px;padding:5px 10px">
                        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Planifier
                    </button>
                </div>
                <div class="card-body">
                    @forelse($soutenances->take(4) as $sout)
                        <div class="sout-card" style="padding:14px 16px;margin-bottom:10px">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px">
                                <div style="font-size:13px;font-weight:500;color:var(--text)">{{ $sout->memoire->etudiant->name }}</div>
                                <span class="pill planned"><span class="pill-dot"></span>{{ $sout->date_heure ? $sout->date_heure->format('d/m') : '—' }}</span>
                            </div>
                            <div class="sout-meta">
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
                            Aucune soutenance planifiee.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- ════════════ TAB : AFFECTATION ════════════ --}}
    <div class="tab-panel" id="panel-affectation">

        @if($memoiresSansEncadreur->isEmpty())
            <div class="card">
                <div class="card-body">
                    <div class="empty">
                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        Tous les etudiants ont un encadreur assigne. Aucune action requise.
                    </div>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-hd">
                    <span class="card-title">Etudiants sans encadreur</span>
                    <span class="pill none"><span class="pill-dot"></span>{{ $memoiresSansEncadreur->count() }} en attente</span>
                </div>
                <div class="tbl-scroll">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Etudiant</th>
                                <th>Titre du memoire</th>
                                <th>Date depot</th>
                                <th>Affecter encadreur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($memoiresSansEncadreur as $mem)
                                <tr>
                                    <td>
                                        <div class="user-cell">
                                            <div class="av">{{ strtoupper(substr($mem->etudiant->name,0,2)) }}</div>
                                            <div>
                                                <div class="cell-name">{{ $mem->etudiant->name }}</div>
                                                <div class="cell-sub">{{ $mem->etudiant->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="titre-trunc" title="{{ $mem->titre }}">{{ $mem->titre }}</span></td>
                                    <td style="color:var(--muted);white-space:nowrap">
                                        {{ $mem->date_depot ? $mem->date_depot->format('d/m/Y') : '—' }}
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('responsable.affecter') }}" style="display:flex;align-items:center;gap:8px">
                                            @csrf
                                            <input type="hidden" name="memoire_id" value="{{ $mem->id }}">
                                            <select name="encadreur_id" class="form-select" style="width:auto;padding:6px 10px;font-size:12px" required>
                                                <option value="">Choisir...</option>
                                                @foreach($encadreurs as $enc)
                                                    <option value="{{ $enc->id }}">
                                                        {{ $enc->name }} ({{ $enc->memoires_encadres_count }} etudiants)
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn-sm accent">
                                                <svg viewBox="0 0 24 24"><line x1="20" y1="12" x2="4" y2="12"/><polyline points="10 18 4 12 10 6"/></svg>
                                                Affecter
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Tableau de toutes les affectations --}}
        <div class="card">
            <div class="card-hd">
                <span class="card-title">Toutes les affectations actuelles</span>
            </div>
            <div class="tbl-scroll">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Etudiant</th>
                            <th>Encadreur assigne</th>
                            <th>Statut memoire</th>
                            <th>Progression</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($etudiants->filter(fn($e) => $e->memoire && $e->memoire->encadreur_id) as $etd)
                            @php $mem = $etd->memoire; @endphp
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="av">{{ strtoupper(substr($etd->name,0,2)) }}</div>
                                        <div><div class="cell-name">{{ $etd->name }}</div></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="user-cell">
                                        <div class="av green" style="width:26px;height:26px;font-size:10px">{{ strtoupper(substr($mem->encadreur->name??'?',0,2)) }}</div>
                                        <div class="cell-name">{{ $mem->encadreur->name ?? '—' }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="pill {{ $mem->statut_color }}">
                                        <span class="pill-dot"></span>{{ $mem->statut_label }}
                                    </span>
                                </td>
                                <td style="min-width:120px">
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <div class="prog-track" style="flex:1">
                                            <div class="prog-fill" style="width:{{ $mem->progression }}%;background:{{ $mem->progression>=80?'var(--green)':($mem->progression>=40?'var(--accent)':'var(--amber)') }}"></div>
                                        </div>
                                        <span style="font-size:11px;color:var(--muted)">{{ $mem->progression }}%</span>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn-sm ghost"
                                            onclick="ouvrirReaffectation({{ $mem->id }}, '{{ addslashes($etd->name) }}')">
                                        Reaffecter
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ════════════ TAB : PLANIFICATION ════════════ --}}
    <div class="tab-panel" id="panel-planification">

        @if($memoiresAPlannifier->isEmpty())
            <div class="card">
                <div class="card-body">
                    <div class="empty">
                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        Tous les memoires valides ont deja une soutenance programmee.
                    </div>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-hd">
                    <span class="card-title">Memoires valides a planifier</span>
                    <span class="pill validated"><span class="pill-dot"></span>{{ $memoiresAPlannifier->count() }} prets</span>
                </div>
                <div class="tbl-scroll">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Etudiant</th>
                                <th>Titre</th>
                                <th>Encadreur</th>
                                <th>Valide le</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($memoiresAPlannifier as $mem)
                                <tr>
                                    <td>
                                        <div class="user-cell">
                                            <div class="av">{{ strtoupper(substr($mem->etudiant->name,0,2)) }}</div>
                                            <div>
                                                <div class="cell-name">{{ $mem->etudiant->name }}</div>
                                                <div class="cell-sub">{{ $mem->etudiant->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="titre-trunc" title="{{ $mem->titre }}">{{ $mem->titre }}</span></td>
                                    <td style="color:var(--muted);font-size:12px">{{ $mem->encadreur->name ?? '—' }}</td>
                                    <td style="color:var(--muted);font-size:12px;white-space:nowrap">
                                        {{ $mem->date_validation ? $mem->date_validation->format('d/m/Y') : '—' }}
                                    </td>
                                    <td>
                                        <button class="btn-sm accent"
                                                onclick="ouvrirPlanification({{ $mem->id }}, '{{ addslashes($mem->etudiant->name) }}', '{{ addslashes(Str::limit($mem->titre, 40)) }}')">
                                            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                            Programmer
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>

    {{-- ════════════ TAB : SOUTENANCES ════════════ --}}
    <div class="tab-panel" id="panel-soutenances">

        <div class="card">
            <div class="card-hd">
                <span class="card-title">Toutes les soutenances planifiees</span>
                <span class="pill planned"><span class="pill-dot"></span>{{ $soutenances->count() }}</span>
            </div>
            @forelse($soutenances as $sout)
                <div style="padding:16px 20px;border-bottom:1px solid var(--border)">
                    <div class="sout-card" style="margin:0">
                        <div class="sout-hd">
                            <div>
                                <div class="sout-etudiant">{{ $sout->memoire->etudiant->name }}</div>
                                <div class="sout-titre">{{ $sout->memoire->titre }}</div>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px">
                                <span class="pill planned"><span class="pill-dot"></span>Planifiee</span>
                                <form method="POST" action="{{ route('responsable.annuler', $sout) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-sm red"
                                            onclick="return confirm('Confirmer l\'annulation ?')">
                                        Annuler
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="sout-meta">
                            <span class="sout-meta-item">
                                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                {{ $sout->date_heure ? $sout->date_heure->format('l d F Y') : '—' }}
                            </span>
                            <span class="sout-meta-item">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                {{ $sout->date_heure ? $sout->date_heure->format('H\hi') : '—' }} — {{ $sout->duree }} min
                            </span>
                            @if($sout->salle)
                                <span class="sout-meta-item">
                                    <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                    {{ $sout->salle->nom }}
                                </span>
                            @endif
                            <span class="sout-meta-item">
                                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                Encadreur : {{ $sout->memoire->encadreur->name ?? '—' }}
                            </span>
                        </div>
                        @if($sout->jurys && $sout->jurys->count() > 0)
                            <div class="jury-chips">
                                @foreach($sout->jurys as $jury)
                                    <div class="jury-chip">
                                        <span>{{ $jury->enseignant->name ?? '—' }}</span>
                                        <span class="jury-chip-role {{ $jury->role_jury }}">{{ ucfirst($jury->role_jury) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="card-body">
                    <div class="empty">
                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Aucune soutenance planifiee pour le moment.
                    </div>
                </div>
            @endforelse
        </div>

    </div>

    {{-- ════════════ TAB : ETUDIANTS ════════════ --}}
    <div class="tab-panel" id="panel-etudiants">

        <div class="card">
            <div class="card-hd">
                <span class="card-title">Tous les etudiants</span>
                <span style="font-size:12px;color:var(--muted)">{{ $etudiants->count() }} au total</span>
            </div>
            <div class="tbl-scroll">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Etudiant</th>
                            <th>Memoire</th>
                            <th>Encadreur</th>
                            <th>Statut</th>
                            <th>Soutenance</th>
                            <th>Progression</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($etudiants as $etd)
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="av">{{ strtoupper(substr($etd->name,0,2)) }}</div>
                                        <div>
                                            <div class="cell-name">{{ $etd->name }}</div>
                                            <div class="cell-sub">{{ $etd->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($etd->memoire)
                                        <span class="titre-trunc" title="{{ $etd->memoire->titre }}">{{ $etd->memoire->titre }}</span>
                                    @else
                                        <span style="color:var(--faint);font-size:12px">Aucun memoire</span>
                                    @endif
                                </td>
                                <td style="font-size:12px;color:var(--muted)">
                                    {{ $etd->memoire?->encadreur?->name ?? '—' }}
                                </td>
                                <td>
                                    @if($etd->memoire)
                                        <span class="pill {{ $etd->memoire->statut_color }}">
                                            <span class="pill-dot"></span>{{ $etd->memoire->statut_label }}
                                        </span>
                                    @else
                                        <span class="pill draft"><span class="pill-dot"></span>Aucun</span>
                                    @endif
                                </td>
                                <td>
                                    @if($etd->memoire?->soutenance)
                                        <span style="font-size:12px;color:var(--accent)">
                                            {{ $etd->memoire->soutenance->date_heure?->format('d/m/Y H\hi') }}
                                        </span>
                                    @else
                                        <span style="font-size:12px;color:var(--faint)">Non planifiee</span>
                                    @endif
                                </td>
                                <td style="min-width:110px">
                                    @if($etd->memoire)
                                        <div style="display:flex;align-items:center;gap:8px">
                                            <div class="prog-track" style="flex:1">
                                                <div class="prog-fill" style="width:{{ $etd->memoire->progression }}%"></div>
                                            </div>
                                            <span style="font-size:11px;color:var(--muted)">{{ $etd->memoire->progression }}%</span>
                                        </div>
                                    @else
                                        <span style="color:var(--faint);font-size:12px">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="empty"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>Aucun etudiant enregistre.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</main>

{{-- ════════ MODAL : PROGRAMMER SOUTENANCE ════════ --}}
<div class="modal-overlay" id="planModal">
    <div class="modal">
        <div class="modal-title">Programmer une soutenance</div>
        <div class="modal-sub" id="planModalSub">Etudiant : —</div>

        <div class="conflict-alert" id="conflictAlert">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span id="conflictMsg">Conflit detecte.</span>
        </div>

        <form method="POST" action="{{ route('responsable.programmer.store') }}" id="planForm">
            @csrf
            <input type="hidden" name="memoire_id" id="planMemoireId">

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Date et heure</label>
                    <input type="datetime-local" name="date_heure" id="planDateHeure" class="form-input" required
                           min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                           onchange="verifierConflits()">
                </div>
                <div class="form-group">
                    <label class="form-label">Duree (minutes)</label>
                    <select name="duree" class="form-select">
                        <option value="30">30 minutes</option>
                        <option value="45" selected>45 minutes</option>
                        <option value="60">1 heure</option>
                        <option value="90">1h30</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Salle</label>
                <select name="salle_id" class="form-select" required onchange="verifierConflits()">
                    <option value="">Choisir une salle...</option>
                    @foreach($salles as $salle)
                        <option value="{{ $salle->id }}">{{ $salle->nom }} — Capacite : {{ $salle->capacite }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">President du jury</label>
                    <select name="president_id" class="form-select" required onchange="verifierMembresJury()">
                        <option value="">Choisir...</option>
                        @foreach($encadreurs as $enc)
                            <option value="{{ $enc->id }}">{{ $enc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Directeur (encadreur)</label>
                    <select name="directeur_id" class="form-select" required onchange="verifierMembresJury()">
                        <option value="">Choisir...</option>
                        @foreach($encadreurs as $enc)
                            <option value="{{ $enc->id }}">{{ $enc->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Rapporteur</label>
                <select name="rapporteur_id" class="form-select" required onchange="verifierMembresJury()">
                    <option value="">Choisir...</option>
                    @foreach($encadreurs as $enc)
                        <option value="{{ $enc->id }}">{{ $enc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn ghost" onclick="fermerModal('planModal')">Annuler</button>
                <button type="submit" class="btn accent" id="planSubmit">
                    <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Confirmer la programmation
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ════════ MODAL : REAFFECTATION ════════ --}}
<div class="modal-overlay" id="reaffModal">
    <div class="modal">
        <div class="modal-title">Modifier l'affectation</div>
        <div class="modal-sub" id="reaffModalSub">Etudiant : —</div>
        <form method="POST" action="{{ route('responsable.affecter') }}" id="reaffForm">
            @csrf
            <input type="hidden" name="memoire_id" id="reaffMemoireId">
            <div class="form-group">
                <label class="form-label">Nouvel encadreur</label>
                <select name="encadreur_id" class="form-select" required>
                    <option value="">Choisir un encadreur...</option>
                    @foreach($encadreurs as $enc)
                        <option value="{{ $enc->id }}">{{ $enc->name }} ({{ $enc->memoires_encadres_count }} etudiants)</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn ghost" onclick="fermerModal('reaffModal')">Annuler</button>
                <button type="submit" class="btn accent">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    Confirmer la reaffectation
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // SIDEBAR
    function toggleSidebar(){document.getElementById('sidebar').classList.toggle('open');document.getElementById('overlay').classList.toggle('show')}
    function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('overlay').classList.remove('show')}

    // TABS
    function showTab(name){
        document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
        document.querySelectorAll('.tab-panel').forEach(p=>p.classList.remove('active'));
        document.getElementById('tab-'+name)?.classList.add('active');
        document.getElementById('panel-'+name)?.classList.add('active');
        // Sync nav items
        document.querySelectorAll('.nav-item').forEach(n=>{
            n.classList.toggle('active', n.getAttribute('onclick')?.includes(name));
        });
    }

    // MODALS
    function fermerModal(id){document.getElementById(id).classList.remove('open')}
    document.querySelectorAll('.modal-overlay').forEach(m=>{
        m.addEventListener('click',function(e){if(e.target===this)this.classList.remove('open')})
    });

    // PLANIFICATION
    function ouvrirPlanification(memoireId, etudiantName, titre){
        document.getElementById('planMemoireId').value = memoireId;
        document.getElementById('planModalSub').textContent = etudiantName + ' — ' + titre;
        document.getElementById('planModal').classList.add('open');
        showTab('planification');
    }

    // REAFFECTATION
    function ouvrirReaffectation(memoireId, etudiantName){
        document.getElementById('reaffMemoireId').value = memoireId;
        document.getElementById('reaffModalSub').textContent = 'Etudiant : ' + etudiantName;
        document.getElementById('reaffModal').classList.add('open');
    }

    // VERIFICATION CONFLITS JURY (cote client, basique)
    function verifierMembresJury(){
        const p = document.querySelector('[name="president_id"]').value;
        const d = document.querySelector('[name="directeur_id"]').value;
        const r = document.querySelector('[name="rapporteur_id"]').value;
        const vals = [p,d,r].filter(v=>v!=='');
        const uniques = new Set(vals);
        if(vals.length === 3 && uniques.size < 3){
            afficherConflict('Un meme enseignant ne peut pas avoir deux roles dans le jury.');
        } else {
            cacherConflict();
        }
    }

    function verifierConflits(){ cacherConflict(); }

    function afficherConflict(msg){
        const el = document.getElementById('conflictAlert');
        document.getElementById('conflictMsg').textContent = msg;
        el.classList.add('show');
        document.getElementById('planSubmit').disabled = true;
    }

    function cacherConflict(){
        document.getElementById('conflictAlert').classList.remove('show');
        document.getElementById('planSubmit').disabled = false;
    }

    // ANIMATION PROGRESS
    window.addEventListener('load',()=>{
        document.querySelectorAll('.prog-fill,.enc-load-fill').forEach(b=>{
            const w = b.style.width;
            b.style.width='0%';
            setTimeout(()=>{ b.style.width=w; },300);
        });
    });
</script>

</body>
</html>