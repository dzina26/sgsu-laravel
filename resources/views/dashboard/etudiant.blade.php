<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mon espace — Etudiant | SGSU</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,500;1,500&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{
            --bg:#09090e;--surface:#0f0f17;--surface2:#13131c;--surface3:#1a1a26;
            --border:rgba(255,255,255,0.06);--border-md:rgba(255,255,255,0.10);
            --text:#e6e6f0;--muted:#6a6a80;--faint:#38384a;
            --accent:#5b7cff;--accent-lt:rgba(91,124,255,0.12);--accent-gl:rgba(91,124,255,0.20);
            --green:#22c55e;--green-lt:rgba(34,197,94,0.12);
            --amber:#f59e0b;--amber-lt:rgba(245,158,11,0.12);
            --red:#ef4444;--red-lt:rgba(239,68,68,0.12);
            --purple:#a78bfa;--purple-lt:rgba(167,139,250,0.12);
            --sw:260px;
        }
        html,body{height:100%}
        body{background:var(--bg);color:var(--text);font-family:'DM Sans',sans-serif;font-size:15px;line-height:1.6;-webkit-font-smoothing:antialiased;display:flex}
        body::before{content:'';position:fixed;inset:0;background-image:linear-gradient(rgba(255,255,255,0.015) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.015) 1px,transparent 1px);background-size:52px 52px;pointer-events:none;z-index:0}

        /* ── SIDEBAR ── */
        .sb{width:var(--sw);height:100vh;position:fixed;top:0;left:0;background:var(--surface);border-right:1px solid var(--border);display:flex;flex-direction:column;z-index:50;transition:transform .3s}
        .sb-brand{display:flex;align-items:center;gap:12px;padding:22px 20px 18px;border-bottom:1px solid var(--border);text-decoration:none}
        .logo{width:32px;height:32px;border-radius:8px;background:var(--accent);display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .logo svg{width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .logo-name{font-family:'Playfair Display',serif;font-size:17px;font-weight:500;color:var(--text)}
        .sb-nav{flex:1;padding:14px 10px;overflow-y:auto}
        .nl{font-size:10px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--faint);padding:8px 10px 5px;margin-top:6px}
        .ni{display:flex;align-items:center;gap:11px;padding:9px 12px;border-radius:9px;font-size:13px;color:var(--muted);text-decoration:none;margin-bottom:2px;position:relative;transition:background .15s,color .15s}
        .ni:hover{background:rgba(255,255,255,.04);color:var(--text)}
        .ni.on{background:var(--accent-lt);color:var(--accent);font-weight:500}
        .ni.on::before{content:'';position:absolute;left:0;top:20%;bottom:20%;width:3px;border-radius:99px;background:var(--accent)}
        .ni svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}
        .nb{margin-left:auto;color:#fff;font-size:10px;font-weight:600;padding:2px 7px;border-radius:99px;background:var(--accent)}
        .nb.am{background:var(--amber)}
        .sb-user{padding:12px 10px;border-top:1px solid var(--border)}
        .uc{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;background:var(--surface2);border:1px solid var(--border)}
        .uav{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--purple));display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:#fff;flex-shrink:0}
        .uname{font-size:13px;font-weight:500;color:var(--text)}
        .urole{font-size:11px;color:var(--muted)}
        .logout{margin-left:auto;background:none;border:none;cursor:pointer;padding:4px}
        .logout svg{width:14px;height:14px;stroke:var(--muted);fill:none;stroke-width:2;stroke-linecap:round}

        /* ── TOPBAR ── */
        .tb{position:fixed;top:0;left:var(--sw);right:0;height:60px;background:rgba(9,9,14,.86);backdrop-filter:blur(14px);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 26px;gap:14px;z-index:40}
        .tb-title{font-size:15px;font-weight:500;color:var(--text)}
        .tb-sep{color:var(--faint)}
        .tb-sub{font-size:13px;color:var(--muted)}
        .tb-r{margin-left:auto;display:flex;gap:10px}
        .tb-btn{width:36px;height:36px;border-radius:9px;background:var(--surface2);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;text-decoration:none;position:relative;transition:background .18s}
        .tb-btn:hover{background:var(--surface3)}
        .tb-btn svg{width:15px;height:15px;stroke:var(--muted);fill:none;stroke-width:1.8;stroke-linecap:round}
        .nd{position:absolute;top:7px;right:7px;width:7px;height:7px;border-radius:50%;background:var(--accent);border:2px solid var(--bg)}
        .tog{display:none;background:none;border:none;cursor:pointer;padding:4px}
        .tog svg{width:20px;height:20px;stroke:var(--text);fill:none;stroke-width:2;stroke-linecap:round}

        /* ── MAIN ── */
        .main{margin-left:var(--sw);margin-top:60px;flex:1;padding:28px 26px;position:relative;z-index:1}
        .ph{margin-bottom:22px}
        .pt{font-family:'Playfair Display',serif;font-size:24px;font-weight:500;color:var(--text);margin-bottom:3px}
        .ps{font-size:13px;color:var(--muted)}

        /* FLASH */
        .fl{display:flex;align-items:center;gap:11px;border-radius:11px;padding:12px 16px;margin-bottom:18px;font-size:13px}
        .fl.ok{background:var(--green-lt);border:1px solid rgba(34,197,94,.25);color:#86efac}
        .fl.er{background:var(--red-lt);border:1px solid rgba(239,68,68,.25);color:#fca5a5}
        .fl svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;flex-shrink:0}

        /* STATS */
        .sr{display:grid;grid-template-columns:repeat(4,1fr);gap:13px;margin-bottom:22px}
        .sc{background:var(--surface);border:1px solid var(--border);border-radius:13px;padding:17px 18px;transition:border-color .2s,transform .2s}
        .sc:hover{border-color:var(--border-md);transform:translateY(-2px)}
        .sc-hd{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:11px}
        .si{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center}
        .si svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round}
        .si.bl{background:var(--accent-lt);color:var(--accent)}
        .si.gr{background:var(--green-lt);color:var(--green)}
        .si.am{background:var(--amber-lt);color:var(--amber)}
        .si.pu{background:var(--purple-lt);color:var(--purple)}
        .sn{font-family:'Playfair Display',serif;font-size:26px;font-weight:500;color:var(--text);margin-bottom:2px}
        .sl{font-size:12px;color:var(--muted)}

        /* GRID */
        .g2{display:grid;grid-template-columns:1.55fr 1fr;gap:16px;margin-bottom:16px}
        .g2eq{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}

        /* CARD */
        .card{background:var(--surface);border:1px solid var(--border);border-radius:15px;overflow:hidden;margin-bottom:16px}
        .card:last-child{margin-bottom:0}
        .ch{display:flex;align-items:center;justify-content:space-between;padding:15px 20px;border-bottom:1px solid var(--border)}
        .ct{font-size:14px;font-weight:500;color:var(--text)}
        .ca{font-size:12px;color:var(--accent);text-decoration:none;font-weight:500;padding:4px 11px;background:var(--accent-lt);border-radius:7px;transition:background .18s;cursor:pointer;border:none;font-family:inherit}
        .ca:hover{background:rgba(91,124,255,.22)}
        .cb{padding:18px 20px}

        /* PILL */
        .pill{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:99px;font-size:11px;font-weight:500;white-space:nowrap}
        .pd{width:5px;height:5px;border-radius:50%;background:currentColor}
        .pill.draft    {background:var(--surface3);color:var(--muted)}
        .pill.pending  {background:var(--amber-lt); color:var(--amber)}
        .pill.revision {background:var(--accent-lt);color:var(--accent)}
        .pill.validated{background:var(--green-lt); color:var(--green)}
        .pill.rejected {background:var(--red-lt);   color:var(--red)}
        .pill.planned  {background:var(--purple-lt);color:var(--purple)}

        /* PROGRESS */
        .pt-wrap{display:flex;align-items:center;gap:10px;margin-bottom:8px}
        .pt-label{font-size:12px;color:var(--muted);flex:1}
        .pt-pct{font-size:12px;font-weight:500;color:var(--text);min-width:32px;text-align:right}
        .pt-track{height:5px;background:rgba(255,255,255,.06);border-radius:99px;overflow:hidden;margin-bottom:14px}
        .pt-fill{height:100%;border-radius:99px;background:var(--accent);transition:width .8s ease}
        .pt-fill.gr{background:var(--green)}
        .pt-fill.am{background:var(--amber)}

        /* TIMELINE */
        .tl{display:flex;flex-direction:column}
        .tl-item{display:flex;gap:13px;padding:13px 0;border-bottom:1px solid var(--border)}
        .tl-item:last-child{border-bottom:none}
        .tl-side{display:flex;flex-direction:column;align-items:center}
        .tl-dot{width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:10px;font-weight:700}
        .tl-dot.done{background:var(--green-lt);color:var(--green)}
        .tl-dot.done svg{width:11px;height:11px;stroke:currentColor;fill:none;stroke-width:2.5;stroke-linecap:round}
        .tl-dot.now {background:var(--accent-lt);color:var(--accent);border:1px solid rgba(91,124,255,.4)}
        .tl-dot.wait{background:var(--surface3);color:var(--faint);border:1px solid var(--border)}
        .tl-line{flex:1;width:1px;background:var(--border);margin:4px 0;min-height:14px}
        .tl-title{font-size:13px;font-weight:500;color:var(--text);margin-bottom:2px}
        .tl-desc{font-size:12px;color:var(--muted)}
        .tl-date{font-size:11px;color:var(--faint);margin-top:3px}

        /* FORM */
        .form-group{margin-bottom:14px}
        .form-label{display:block;font-size:11px;font-weight:500;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin-bottom:7px}
        .form-input,.form-textarea,.form-select{width:100%;background:rgba(255,255,255,.04);border:1px solid var(--border);border-radius:9px;padding:10px 14px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--text);outline:none;transition:border-color .2s,box-shadow .2s;-webkit-appearance:none}
        .form-input:focus,.form-textarea:focus,.form-select:focus{border-color:rgba(91,124,255,.55);box-shadow:0 0 0 3px rgba(91,124,255,.12)}
        .form-textarea{resize:vertical;min-height:100px;line-height:1.6}
        .char-count{font-size:11px;color:var(--faint);text-align:right;margin-top:4px}

        /* OBS */
        .obs-item{background:var(--surface2);border:1px solid var(--border);border-radius:10px;padding:13px 15px;margin-bottom:10px}
        .obs-item:last-child{margin-bottom:0}
        .obs-hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
        .obs-auth{display:flex;align-items:center;gap:9px}
        .obs-av{width:26px;height:26px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--purple));display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:600;color:#fff}
        .obs-name{font-size:12px;font-weight:500;color:var(--text)}
        .obs-date{font-size:11px;color:var(--faint)}
        .obs-text{font-size:13px;color:var(--muted);line-height:1.65}
        .obs-tag{display:inline-block;font-size:10px;font-weight:500;padding:2px 8px;border-radius:99px}
        .obs-tag.correction {background:var(--amber-lt);color:var(--amber)}
        .obs-tag.remarque   {background:var(--accent-lt);color:var(--accent)}
        .obs-tag.validation {background:var(--green-lt); color:var(--green)}
        .obs-tag.information{background:var(--surface3);color:var(--muted)}
        .obs-unread{display:inline-block;width:7px;height:7px;border-radius:50%;background:var(--accent);margin-left:6px;vertical-align:middle}

        /* SOUTENANCE */
        .info-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px}
        .info-box{background:var(--surface2);border:1px solid var(--border);border-radius:10px;padding:13px 15px}
        .info-lbl{font-size:10px;font-weight:500;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin-bottom:4px}
        .info-val{font-size:14px;font-weight:500;color:var(--text)}
        .info-sub{font-size:12px;color:var(--muted);margin-top:2px}
        .jury-item{display:flex;align-items:center;gap:11px;padding:10px 13px;background:var(--surface2);border:1px solid var(--border);border-radius:10px;margin-bottom:8px}
        .jury-item:last-child{margin-bottom:0}
        .jav{width:30px;height:30px;border-radius:50%;background:var(--surface3);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:var(--text);flex-shrink:0}
        .jname{font-size:13px;font-weight:500;color:var(--text)}
        .jrole{font-size:11px;color:var(--muted)}
        .jbadge{margin-left:auto;font-size:10px;font-weight:500;padding:3px 8px;border-radius:99px}
        .jbadge.president {background:var(--accent-lt);color:var(--accent)}
        .jbadge.directeur {background:var(--green-lt); color:var(--green)}
        .jbadge.rapporteur{background:var(--purple-lt);color:var(--purple)}

        /* NOTIF */
        .notif-list{display:flex;flex-direction:column}
        .notif-item{display:flex;align-items:flex-start;gap:11px;padding:13px 20px;border-bottom:1px solid var(--border);transition:background .15s}
        .notif-item:last-child{border-bottom:none}
        .notif-item:hover{background:rgba(255,255,255,.018)}
        .ni-icon{width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .ni-icon svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round}
        .ni-icon.bl{background:var(--accent-lt);color:var(--accent)}
        .ni-icon.gr{background:var(--green-lt);color:var(--green)}
        .ni-icon.am{background:var(--amber-lt);color:var(--amber)}
        .ni-icon.re{background:var(--red-lt);color:var(--red)}
        .ni-title{font-size:13px;font-weight:500;color:var(--text);margin-bottom:2px}
        .ni-text {font-size:12px;color:var(--muted)}
        .ni-time {font-size:11px;color:var(--faint);white-space:nowrap}
        .ni-dot  {width:7px;height:7px;border-radius:50%;background:var(--accent);margin-top:6px;flex-shrink:0}

        /* UPLOAD */
        .upload-zone{border:1.5px dashed var(--border-md);border-radius:12px;padding:26px 18px;text-align:center;cursor:pointer;transition:border-color .2s,background .2s}
        .upload-zone:hover{border-color:var(--accent);background:var(--accent-lt)}
        .uz-icon{width:40px;height:40px;border-radius:10px;background:var(--surface3);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;margin:0 auto 12px}
        .uz-icon svg{width:19px;height:19px;stroke:var(--muted);fill:none;stroke-width:1.8;stroke-linecap:round}
        .uz-text{font-size:13px;font-weight:500;color:var(--text);margin-bottom:4px}
        .uz-sub {font-size:12px;color:var(--muted)}

        /* BUTTONS */
        .btn{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:9px;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:500;cursor:pointer;border:none;text-decoration:none;transition:background .18s,transform .15s,box-shadow .18s}
        .btn:hover{transform:translateY(-1px)}
        .btn svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round}
        .btn.ac{background:var(--accent);color:#fff;box-shadow:0 3px 12px var(--accent-gl)}
        .btn.ac:hover{background:#6d8fff;box-shadow:0 6px 18px var(--accent-gl)}
        .btn.gh{background:var(--surface2);color:var(--text);border:1px solid var(--border)}
        .btn.gh:hover{background:var(--surface3)}
        .btn.am{background:var(--amber-lt);color:var(--amber)}
        .btn.gr{background:var(--green-lt);color:var(--green)}

        /* MODAL */
        .mo{position:fixed;inset:0;background:rgba(0,0,0,.65);backdrop-filter:blur(5px);z-index:200;display:none;align-items:center;justify-content:center;padding:20px}
        .mo.open{display:flex}
        .md{background:var(--surface);border:1px solid var(--border-md);border-radius:17px;padding:26px;width:100%;max-width:480px;animation:fu .24s ease}
        @keyframes fu{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
        .md-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:500;color:var(--text);margin-bottom:18px}
        .md-actions{display:flex;gap:9px;justify-content:flex-end;margin-top:20px}

        /* EMPTY */
        .empty{text-align:center;padding:30px 16px;color:var(--muted);font-size:13px}
        .empty svg{width:34px;height:34px;stroke:var(--faint);fill:none;stroke-width:1.5;stroke-linecap:round;margin:0 auto 10px;display:block;opacity:.35}

        /* ALERT */
        .alert-banner{display:flex;align-items:center;gap:13px;background:var(--accent-lt);border:1px solid rgba(91,124,255,.25);border-radius:12px;padding:13px 18px;margin-bottom:20px}
        .alert-banner svg{width:17px;height:17px;stroke:var(--accent);fill:none;stroke-width:2;stroke-linecap:round;flex-shrink:0}
        .alert-banner-text{font-size:13px;color:#a5b4fc;flex:1}
        .alert-action{font-size:12px;font-weight:500;color:var(--accent);padding:5px 13px;background:rgba(91,124,255,.15);border-radius:7px;text-decoration:none;white-space:nowrap;cursor:pointer;border:none;font-family:inherit}
        .alert-action:hover{background:rgba(91,124,255,.25)}

        /* REJECT NOTICE */
        .reject-box{background:var(--red-lt);border:1px solid rgba(239,68,68,.25);border-radius:11px;padding:14px 16px;margin-bottom:14px}
        .reject-box-title{font-size:13px;font-weight:500;color:var(--red);margin-bottom:5px}
        .reject-box-text{font-size:12px;color:#fca5a5;line-height:1.6}

        .sov{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:45;display:none}
        @media(max-width:1100px){.sr{grid-template-columns:repeat(2,1fr)}.g2{grid-template-columns:1fr}}
        @media(max-width:900px){.sb{transform:translateX(-100%)}.sb.open{transform:translateX(0)}.sov.show{display:block}.tog{display:flex}.main{margin-left:0}.tb{left:0}.g2eq{grid-template-columns:1fr}}
        @media(max-width:560px){.sr{grid-template-columns:1fr 1fr}.main{padding:16px 14px}}
    </style>
</head>
<body>

<div class="sov" id="ov" onclick="closeSb()"></div>

{{-- SIDEBAR --}}
<aside class="sb" id="sb">
    <a href="{{ url('/') }}" class="sb-brand">
        <div class="logo"><svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg></div>
        <span class="logo-name">SGSU</span>
    </a>

    <nav class="sb-nav">
        <div class="nl">Mon parcours</div>

        <a href="#" class="ni on" onclick="goTo('overview',this)">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Tableau de bord
        </a>

        <a href="#" class="ni" onclick="goTo('memoire',this)">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Mon memoire
        </a>

        <a href="#" class="ni" onclick="goTo('observations',this)">
            <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Observations recues
            @if(isset($observationsNonLues) && $observationsNonLues > 0)
                <span class="nb am">{{ $observationsNonLues }}</span>
            @endif
        </a>

        <div class="nl" style="margin-top:10px">Ma soutenance</div>

        <a href="#" class="ni" onclick="goTo('soutenance',this)">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Planning et jury
        </a>

        <a href="#" class="ni" onclick="goTo('notifications',this)">
            <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            Notifications
            @if(isset($unreadCount) && $unreadCount > 0)
                <span class="nb">{{ $unreadCount }}</span>
            @endif
        </a>
    </nav>

    <div class="sb-user">
        <div class="uc">
            <div class="uav">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</div>
            <div>
                <div class="uname">{{ auth()->user()->name }}</div>
                <div class="urole">Etudiant</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout" type="submit" title="Deconnexion">
                    <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- TOPBAR --}}
<header class="tb">
    <button class="tog" onclick="toggleSb()">
        <svg viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <span class="tb-title">Mon espace</span>
    <span class="tb-sep">/</span>
    <span class="tb-sub">Etudiant</span>
    <div class="tb-r">
        <a href="#" class="tb-btn" onclick="goTo('notifications',null)">
            <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            @if(isset($unreadCount) && $unreadCount > 0)<span class="nd"></span>@endif
        </a>
    </div>
</header>

{{-- MAIN --}}
<main class="main">

    @if(session('success'))
        <div class="fl ok"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="fl er"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ session('error') }}</div>
    @endif

    {{-- ════ PANEL : OVERVIEW ════ --}}
    <div id="panel-overview">
        <div class="ph">
            <h1 class="pt">Bonjour, {{ auth()->user()->name }}</h1>
            <p class="ps">Voici l'etat de votre dossier au {{ now()->format('d/m/Y') }}</p>
        </div>

        {{-- Alerte observations non lues --}}
        @if(isset($observationsNonLues) && $observationsNonLues > 0)
            <div class="alert-banner">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span class="alert-banner-text">
                    Votre encadreur a laisse <strong>{{ $observationsNonLues }} nouvelle(s) observation(s)</strong> sur votre memoire. Consultez et corrigez avant la prochaine soumission.
                </span>
                <button class="alert-action" onclick="goTo('observations',null)">Voir</button>
            </div>
        @endif

        {{-- Alerte rejet --}}
        @if(isset($memoire) && $memoire->statut === 'rejete')
            <div class="reject-box">
                <div class="reject-box-title">Memoire rejete par votre encadreur</div>
                <div class="reject-box-text">{{ $memoire->motif_rejet }}</div>
            </div>
        @endif

        {{-- Stats --}}
        <div class="sr">
            <div class="sc">
                <div class="sc-hd">
                    <div class="si am"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                    @if(isset($memoire))
                        <span class="pill {{ $memoire->statut === 'valide' ? 'validated' : ($memoire->statut === 'rejete' ? 'rejected' : ($memoire->statut === 'en_revision' ? 'revision' : 'pending')) }}">
                            <span class="pd"></span>{{ $memoire->statut_label }}
                        </span>
                    @endif
                </div>
                <div class="sn">v{{ $memoire->version ?? '—' }}</div>
                <div class="sl">Version actuelle</div>
            </div>
            <div class="sc">
                <div class="sc-hd"><div class="si am"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div></div>
                {{ $memoire?->observations->count() ?? 0 }}
                <div class="sl">Observations recues</div>
            </div>
            <div class="sc">
                <div class="sc-hd"><div class="si pu"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div></div>
                <div class="sn">{{ $memoire?->soutenance?->date_heure?->format('d/m') ?? '—' }}</div>
                <div class="sl">Date de soutenance</div>
            </div>
            <div class="sc">
                <div class="sc-hd"><div class="si gr"><svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div></div>
                <div class="sn">{{ $memoire?->soutenance?->jurys?->count() ?? 0 }}/3</div>
                <div class="sl">Jurys assignes</div>
            </div>
        </div>

        <div class="g2">
            {{-- Memoire recap --}}
            <div class="card">
                <div class="ch">
                    <span class="ct">Mon memoire</span>
                    @if(isset($memoire) && in_array($memoire->statut, ['soumis','en_revision','rejete']))
                        <button class="ca" onclick="goTo('memoire',null)">Corriger et soumettre</button>
                    @elseif(!isset($memoire))
                        <button class="ca" onclick="goTo('memoire',null)">Commencer</button>
                    @endif
                </div>
                @if(isset($memoire))
                    <div style="padding:16px 20px;display:flex;align-items:center;gap:14px;border-bottom:1px solid var(--border)">
                        <div style="width:44px;height:44px;border-radius:11px;background:var(--accent-lt);border:1px solid rgba(91,124,255,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="1.8" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        </div>
                        <div style="flex:1;min-width:0">
                            <div style="font-size:14px;font-weight:500;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $memoire->titre }}</div>
                            <div style="font-size:12px;color:var(--muted);margin-top:2px">
                                {{ $memoire->documentActuel ? 'Depose le ' . $memoire->documentActuel->created_at->format('d/m/Y') . ' — ' . $memoire->documentActuel->taille_list : 'Aucun fichier depose' }}
                            </div>
                        </div>
                        <span class="pill {{ $memoire->statut_color }}"><span class="pd"></span>{{ $memoire->statut_label }}</span>
                    </div>
                    <div style="padding:14px 20px">
                        <div class="pt-wrap"><span class="pt-label">Progression globale</span><span class="pt-pct">{{ $memoire->progression }}%</span></div>
                        <div class="pt-track"><div class="pt-fill" style="width:{{ $memoire->progression }}%"></div></div>
                        <div style="display:flex;gap:10px;flex-wrap:wrap">
                            @if($memoire->documentActuel)
                                <a href="{{ route('etudiant.document.telecharger', $memoire->documentActuel) }}" class="btn gh">
                                    <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    Telecharger
                                </a>
                            @endif
                            @if(in_array($memoire->statut, ['brouillon','rejete']))
                                <button class="btn ac" onclick="goTo('memoire',null)">
                                    <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    Deposer et soumettre
                                </button>
                            @elseif($memoire->statut === 'en_revision')
                                <button class="btn am" onclick="goTo('memoire',null)">
                                    <svg viewBox="0 0 24 24"><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    Deposer la correction
                                </button>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="empty">
                        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        Vous n'avez pas encore cree votre memoire.
                    </div>
                @endif
            </div>

            {{-- Etapes --}}
            <div class="card">
                <div class="ch"><span class="ct">Etapes du dossier</span></div>
                <div style="padding:8px 20px">
                    <div class="tl">
                        @php
                            $s = $memoire->statut ?? 'none';
                            $steps = [
                                ['label'=>'Affectation encadreur','desc'=>$memoire?->encadreur?->name ?? 'En attente','done'=>(bool)$memoire?->encadreur_id,'active'=>false],
                                ['label'=>'Memoire cree','desc'=>$memoire?->titre ? Str::limit($memoire->titre,36) : 'A creer','done'=>isset($memoire),'active'=>!isset($memoire)],
                                ['label'=>'Document soumis','desc'=>in_array($s,['soumis','en_revision','valide']) ? 'Soumis a l\'encadreur' : 'En attente de soumission','done'=>in_array($s,['soumis','en_revision','valide']),'active'=>$s==='brouillon'],
                                ['label'=>'Validation encadreur','desc'=>$s==='valide' ? 'Valide' : ($s==='rejete' ? 'Rejete — correction requise' : 'En attente'),'done'=>$s==='valide','active'=>in_array($s,['soumis','en_revision'])],
                                ['label'=>'Soutenance planifiee','desc'=>$memoire?->soutenance?->date_heure?->format('d/m/Y H\hi') ?? 'Non planifiee encore','done'=>isset($memoire?->soutenance),'active'=>$s==='valide'&&!$memoire?->soutenance],
                            ];
                        @endphp
                        @foreach($steps as $i => $step)
                            <div class="tl-item">
                                <div class="tl-side">
                                    <div class="tl-dot {{ $step['done'] ? 'done' : ($step['active'] ? 'now' : 'wait') }}">
                                        @if($step['done'])
                                            <svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg>
                                        @else
                                            {{ $i+1 }}
                                        @endif
                                    </div>
                                    @if($i < count($steps)-1)<div class="tl-line"></div>@endif
                                </div>
                                <div>
                                    <div class="tl-title">{{ $step['label'] }}</div>
                                    <div class="tl-desc">{{ $step['desc'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ════ PANEL : MEMOIRE ════ --}}
    <div id="panel-memoire" style="display:none">
        <div class="ph">
            <h1 class="pt">Mon memoire</h1>
            <p class="ps">Redigez, modifiez et soumettez votre document a votre encadreur</p>
        </div>

        @if(isset($memoire) && $memoire->statut === 'rejete')
            <div class="reject-box">
                <div class="reject-box-title">Memoire rejete — correction obligatoire</div>
                <div class="reject-box-text">{{ $memoire->motif_rejet }}</div>
            </div>
        @endif

        @if(isset($memoire) && $memoire->statut === 'valide')
            <div class="fl ok">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Votre memoire a ete valide par votre encadreur. Le responsable va planifier votre soutenance.
            </div>
        @endif

        @if(!isset($memoire) || in_array($memoire?->statut ?? '', ['brouillon','rejete','en_revision']))
            <div class="g2eq">
                {{-- Formulaire depot/soumission --}}
                <div class="card">
                    <div class="ch"><span class="ct">{{ isset($memoire) ? 'Modifier et soumettre' : 'Creer mon memoire' }}</span></div>
                    <div class="cb">
                        <form method="POST"
                              action="{{ isset($memoire) ? route('memoire.update', $memoire) : route('etudiant.memoire.store') }}"
                              enctype="multipart/form-data">
                            @csrf
                            @if(isset($memoire)) @method('PUT') @endif

                            <div class="form-group">
                                <label class="form-label">Titre du memoire</label>
                                <input type="text" name="titre" class="form-input"
                                       value="{{ old('titre', $memoire?->titre) }}"
                                       placeholder="Ex : Systeme de gestion des soutenances..."
                                       required maxlength="255">
                                @error('titre')<div style="font-size:11px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Description / Resume</label>
                                <textarea name="description" class="form-textarea"
                                          placeholder="Decrivez brievement le contenu et les objectifs de votre memoire..."
                                          maxlength="1000" id="descTA"
                                          oninput="document.getElementById('descCount').textContent=this.value.length">{{ old('description', $memoire?->description) }}</textarea>
                                <div class="char-count"><span id="descCount">{{ strlen($memoire?->description ?? '') }}</span>/1000</div>
                                @error('description')<div style="font-size:11px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Fichier PDF</label>
                                <div class="upload-zone" onclick="document.getElementById('fileIn').click()">
                                    <div class="uz-icon"><svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg></div>
                                    <div class="uz-text" id="uzText">Cliquer ou glisser votre fichier</div>
                                    <div class="uz-sub">PDF uniquement — 20 Mo maximum</div>
                                </div>
                                <input type="file" id="fileIn" name="memoire" accept=".pdf"
                                       style="display:none"
                                       onchange="document.getElementById('uzText').textContent=this.files[0]?.name||'Cliquer ou glisser'">
                                @error('fichier')<div style="font-size:11px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
                            </div>

                            <div style="display:flex;gap:10px;flex-wrap:wrap">
                                <button type="submit" name="action" value="brouillon" class="btn gh">
                                    Enregistrer brouillon
                                </button>
                                <button type="submit" name="action" value="soumettre" class="btn ac">
                                    <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                    Soumettre a l'encadreur
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Historique des versions --}}
                <div class="card">
                    <div class="ch"><span class="ct">Historique des versions</span></div>
                    <div class="cb">
                        @if(isset($memoire) && $memoire->documents->count())
                            @foreach($memoire->documents as $doc)
                                <div style="display:flex;align-items:center;gap:11px;padding:11px 13px;background:var(--surface2);border:1px solid var(--border);border-radius:10px;margin-bottom:9px">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--muted)" stroke-width="1.8" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                    <div style="flex:1;min-width:0">
                                        <div style="font-size:12px;font-weight:500;color:var(--text)">Version {{ $doc->version }}</div>
                                        <div style="font-size:11px;color:var(--muted)">{{ $doc->created_at->format('d/m/Y H\hi') }} — {{ $doc->taille_list }}</div>
                                    </div>
                                    <a href="{{ route('etudiant.document.telecharger', $doc) }}" style="font-size:11px;color:var(--accent);text-decoration:none;font-weight:500">Voir</a>
                                </div>
                            @endforeach
                        @else
                            <div class="empty">
                                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                Aucune version deposee.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @else
            {{-- Memoire soumis / en attente de retour encadreur --}}
            <div class="fl ok">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Votre memoire est soumis. Votre encadreur l'examine et vous notifiera de ses observations.
            </div>
            <div class="card">
                <div class="ch">
                    <span class="ct">Memoire soumis</span>
                    <span class="pill pending"><span class="pd"></span>En cours d'examen</span>
                </div>
                <div class="cb">
                    <div style="font-size:14px;font-weight:500;color:var(--text);margin-bottom:6px">{{ $memoire->titre }}</div>
                    <div style="font-size:13px;color:var(--muted);margin-bottom:16px">{{ $memoire->description }}</div>
                    @if($memoire->documentActuel)
                        <a href="{{ route('etudiant.document.telecharger', $memoire->documentActuel) }}" class="btn gh">
                            <svg viewBox="0 0 24 24"><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            Telecharger ma version actuelle (v{{ $memoire->version }})
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- ════ PANEL : OBSERVATIONS ════ --}}
    <div id="panel-observations" style="display:none">
        <div class="ph">
            <h1 class="pt">Observations de mon encadreur</h1>
            <p class="ps">Consultez les retours et corrigez votre memoire en consequence</p>
        </div>

        @if(!isset($memoire) || $memoire->observations->isEmpty())
            <div class="card"><div class="cb">
                <div class="empty">
                    <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    Aucune observation pour le moment. Votre encadreur vous contactera ici.
                </div>
            </div></div>
        @else
            <div class="card">
                <div class="ch">
                    <span class="ct">{{ $memoire->observations->count() }} observation(s)</span>
                    <span style="font-size:12px;color:var(--muted)">Encadreur : {{ $memoire->encadreur?->name ?? '—' }}</span>
                </div>
                <div class="cb">
                    @foreach($memoire->observations as $obs)
                        <div class="obs-item">
                            <div class="obs-hd">
                                <div class="obs-auth">
<div class="obs-av">
    {{ strtoupper(substr($obs->user->name ?? 'NA', 0, 2)) }}
</div>                                    <div>
                                        <div class="obs-name">
                                            {{ $obs->user->name ?? 'Utilisateur' }}
                                            @if(!$obs->lu)<span class="obs-unread"></span>@endif
                                        </div>
                                        <div class="obs-date">{{ $obs->created_at->format('d/m/Y H\hi') }}</div>
                                    </div>
                                </div>
                                <span class="obs-tag {{ $obs->type }}">{{ $obs->type_label }}</span>
                            </div>
                            <p class="obs-text">{{ $obs->contenu }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            @if(in_array($memoire->statut, ['en_revision','rejete']))
                <div class="card">
                    <div class="ch"><span class="ct">Corriger et soumettre une nouvelle version</span></div>
                    <div class="cb">
                        <p style="font-size:13px;color:var(--muted);margin-bottom:16px">
                            Apres avoir applique les corrections, deposez votre nouvelle version et soumettez-la a nouveau.
                        </p>
                        <button class="btn ac" onclick="goTo('memoire',null)">
                            <svg viewBox="0 0 24 24"><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            Aller deposer ma correction
                        </button>
                    </div>
                </div>
            @endif
        @endif
    </div>

    {{-- ════ PANEL : SOUTENANCE ════ --}}
    <div id="panel-soutenance" style="display:none">
        <div class="ph">
            <h1 class="pt">Ma soutenance</h1>
            <p class="ps">Consultez le planning officiel et la composition de votre jury</p>
        </div>

        @if(!isset($memoire?->soutenance))
            <div class="card"><div class="cb">
                <div class="empty">
                    <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    @if(!isset($memoire) || $memoire->statut !== 'valide')
                        Votre soutenance sera planifiee une fois votre memoire valide par l'encadreur.
                    @else
                        Votre memoire est valide. Le responsable de filiere va planifier votre soutenance prochainement.
                    @endif
                </div>
            </div></div>
        @else
            @php $sout = $memoire->soutenance; @endphp
            <div class="fl ok">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Votre soutenance est planifiee. Preparez-vous !
            </div>
            <div class="card">
                <div class="ch">
                    <span class="ct">Informations de soutenance</span>
                    <span class="pill planned"><span class="pd"></span>Planifiee</span>
                </div>
                <div class="cb">
                    <div class="info-grid">
                        <div class="info-box">
                            <div class="info-lbl">Date</div>
                            <div class="info-val">{{ $sout->date_heure?->isoFormat('dddd D MMMM YYYY') }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-lbl">Heure</div>
                            <div class="info-val">{{ $sout->date_heure?->format('H\hi') }}</div>
                            <div class="info-sub">Duree : {{ $sout->duree }} minutes</div>
                        </div>
                        <div class="info-box">
                            <div class="info-lbl">Salle</div>
                            <div class="info-val">{{ $sout->salle?->nom ?? '—' }}</div>
                            <div class="info-sub">{{ $sout->salle?->description ?? '' }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-lbl">Encadreur</div>
                            <div class="info-val">{{ $memoire->encadreur?->name ?? '—' }}</div>
                        </div>
                    </div>

                    <div style="font-size:12px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:11px;margin-top:4px">Composition du jury</div>
                    @foreach($sout->jurys as $jury)
                        <div class="jury-item">
                            <div class="jav">{{ strtoupper(substr($jury->enseignant->name,0,2)) }}</div>
                            <div>
                                <div class="jname">{{ $jury->enseignant->name }}</div>
                                <div class="jrole">{{ $jury->enseignant->email }}</div>
                            </div>
                            <span class="jbadge {{ $jury->role_jury }}">{{ ucfirst($jury->role_jury) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- ════ PANEL : NOTIFICATIONS ════ --}}
    <div id="panel-notifications" style="display:none">
        <div class="ph">
            <h1 class="pt">Notifications</h1>
            <p class="ps">Toutes les mises a jour relatives a votre dossier</p>
        </div>
        <div class="card">
            @if(!isset($notifications) || $notifications->isEmpty())
                <div class="cb">
                    <div class="empty">
                        <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        Aucune notification.
                    </div>
                </div>
            @else
                <div class="notif-list">
                    @foreach($notifications as $notif)
                        @php $d = $notif->data; @endphp
                        <div class="notif-item">
                            <div class="ni-icon {{ in_array($d['type']??'',['validation','done']) ? 'gr' : (($d['type']??'')=='rejet' ? 're' : (($d['type']??'')=='observation' ? 'am' : 'bl')) }}">
                                <svg viewBox="0 0 24 24">
                                    @if(($d['type']??'') === 'validation')<polyline points="20 6 9 17 4 12"/>
                                    @elseif(($d['type']??'') === 'rejet')<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    @else<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    @endif
                                </svg>
                            </div>
                            <div style="flex:1;min-width:0">
                                <div class="ni-title">{{ $d['titre'] ?? 'Notification' }}</div>
                                <div class="ni-text">{{ $d['message'] ?? '' }}</div>
                            </div>
                            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:7px">
                                <span class="ni-time">{{ $notif->created_at->diffForHumans() }}</span>
                                @if(!$notif->read_at)<span class="ni-dot"></span>@endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</main>

<script>
    // SIDEBAR
    function toggleSb(){document.getElementById('sb').classList.toggle('open');document.getElementById('ov').classList.toggle('show')}
    function closeSb(){document.getElementById('sb').classList.remove('open');document.getElementById('ov').classList.remove('show')}

    // NAVIGATION PANELS
    const panels = ['overview','memoire','observations','soutenance','notifications'];
    function goTo(name, navEl){
        panels.forEach(p=>{
            const el = document.getElementById('panel-'+p);
            if(el) el.style.display = p===name ? 'block' : 'none';
        });
        document.querySelectorAll('.ni').forEach(n=>n.classList.remove('on'));
        if(navEl) navEl.classList.add('on');
        closeSb();
        window.scrollTo(0,0);

        // Marquer notifications lues si on va sur notifications
        if(name === 'notifications'){
            fetch('/etudiant/notifications/lire', {
                method:'POST',
                headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}
            }).catch(()=>{});
        }
    }

    // PROGRESS ANIMATION
    window.addEventListener('load',()=>{
        document.querySelectorAll('.pt-fill').forEach(b=>{
            const w=b.style.width; b.style.width='0';
            setTimeout(()=>{b.style.width=w;},300);
        });
    });
</script>

</body>
</html>