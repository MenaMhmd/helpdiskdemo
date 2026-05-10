@extends('layout.app')
@section('title', 'Home')

@section('content')
<style>/* ── ROOT & RESET ─────────────────────────────────────── */
:root {
    --first-color:        #1C5D57;
    --second-color:       #097168;
    --third-color:        #046D64;
    --fourth-color:       #D1D1D1;
    --fifth-color:        #2BA196;
    --sixth-color:        #84C9C3;
    --link-color:         #000;
    --link-color-reverse: #fff;

    /* Mapped aliases used throughout */
    --green-dark:   #1C5D57;
    --gold:         #D4A017;
    --card-bg:      #ffffff;
    --body-bg:      #f4f7f6;
    --text-main:    #1a1a1a;
    --text-mid:     #444444;
    --text-soft:    #888888;
    --border:       #e0e0e0;
    --shadow:       0 2px 12px rgba(28,93,87,0.08);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Cairo', sans-serif;
    background: var(--body-bg);
    color: var(--text-main);
}

/* ── TOP NAV ──────────────────────────────────────────── */
.top-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--first-color);
    padding: 0 2rem;
    height: 64px;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.nav-logo {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    text-decoration: none;
}

.nav-logo-emblem {
    font-size: 1.5rem;
}

.nav-logo-text .brand {
    display: block;
    color: #fff;
    font-weight: 700;
    font-size: 1rem;
    line-height: 1.1;
}

.nav-logo-text .sub {
    display: block;
    color: var(--sixth-color);
    font-size: 0.7rem;
}

.nav-links {
    display: flex;
    gap: 0.25rem;
}

.nav-link {
    color: rgba(255,255,255,0.75);
    text-decoration: none;
    padding: 0.4rem 0.9rem;
    border-radius: 6px;
    font-size: 0.88rem;
    font-weight: 600;
    transition: all 0.2s;
}

.nav-link:hover,
.nav-link.active {
    color: #fff;
    background: rgba(255,255,255,0.15);
}

.nav-right {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.nav-icon-btn {
    position: relative;
    font-size: 1.2rem;
    cursor: pointer;
    padding: 0.3rem;
}

.notif-dot {
    position: absolute;
    top: 2px;
    right: 2px;
    width: 8px;
    height: 8px;
    background: #dc3545;
    border-radius: 50%;
    border: 1px solid var(--first-color);
}

.nav-new-btn {
    background: var(--gold);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 0.45rem 1.1rem;
    font-weight: 700;
    font-size: 0.85rem;
    cursor: pointer;
    transition: background 0.2s;
    font-family: 'Cairo', sans-serif;
}

.nav-new-btn:hover {
    background: #b8860b;
}

/* ── USER DROPDOWN ────────────────────────────────────── */
.user-dropdown {
    position: relative;
}

.user-avatar {
    width: 38px;
    height: 38px;
    background: var(--fifth-color);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
    border: 2px solid rgba(255,255,255,0.3);
    transition: border 0.2s;
}

.user-avatar:hover {
    border-color: var(--gold);
}

.dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    top: calc(100% + 10px);
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    min-width: 200px;
    overflow: hidden;
    z-index: 200;
    border: 1px solid var(--border);
}

.dropdown-menu.show {
    display: block;
}

.dropdown-header {
    background: var(--first-color);
    padding: 0.9rem 1rem;
}

.dropdown-name {
    color: #fff;
    font-weight: 700;
    font-size: 0.9rem;
}

.dropdown-email {
    color: var(--sixth-color);
    font-size: 0.75rem;
    margin-top: 2px;
}

.dropdown-item {
    display: block;
    padding: 0.65rem 1rem;
    color: var(--text-main);
    text-decoration: none;
    font-size: 0.88rem;
    transition: background 0.15s;
    width: 100%;
    text-align: left;
    background: none;
    border: none;
    cursor: pointer;
    font-family: 'Cairo', sans-serif;
}

.dropdown-item:hover {
    background: #f0faf9;
    color: var(--first-color);
}

.dropdown-item.logout {
    color: #dc3545;
    border-top: 1px solid var(--border);
}

/* ── HERO BANNER ──────────────────────────────────────── */
.hero-banner {
    background: linear-gradient(135deg, var(--first-color) 0%, var(--third-color) 60%, var(--fifth-color) 100%);
    padding: 2rem 2.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.hero-banner::before {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.04);
    border-radius: 50%;
    top: -80px;
    right: -60px;
}

.hero-greeting {
    font-size: 1.6rem;
    font-weight: 700;
    color: #fff;
    font-family: 'Playfair Display', serif;
}

.hero-greeting span {
    color: var(--sixth-color);
}

.hero-sub {
    color: rgba(255,255,255,0.75);
    font-size: 0.9rem;
    margin-top: 0.3rem;
}

/* ── MAIN BODY ────────────────────────────────────────── */
.dash-body {
    padding: 2rem 2.5rem;
    max-width: 1400px;
    margin: 0 auto;
}

/* ── ALERT ────────────────────────────────────────────── */
.alert {
    padding: 0.85rem 1.2rem;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 600;
}

.alert-success {
    background: #e6f4f1;
    color: var(--first-color);
    border-left: 4px solid var(--fifth-color);
}

/* ── STATS ROW ────────────────────────────────────────── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.25rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: var(--card-bg);
    border-radius: 14px;
    padding: 1.25rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    transition: transform 0.2s, box-shadow 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(28,93,87,0.12);
}

.stat-icon-wrap {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    flex-shrink: 0;
}

.si-g { background: #e6f4f1; }
.si-o { background: #fff8e1; }
.si-r { background: #fdecea; }
.si-t { background: #e8f5e9; }

.stat-num {
    font-size: 1.8rem;
    font-weight: 800;
    color: var(--first-color);
    line-height: 1;
}

.stat-lbl {
    font-size: 0.8rem;
    color: var(--text-soft);
    margin-top: 0.25rem;
}

.stat-chg {
    font-size: 0.75rem;
    font-weight: 600;
    margin-top: 0.3rem;
}

.stat-chg.up { color: var(--fifth-color); }
.stat-chg.dn { color: #e67e22; }

/* ── CONTENT GRID ─────────────────────────────────────── */
.content-grid {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 1.5rem;
}

/* ── PANEL CARD ───────────────────────────────────────── */
.panel-card {
    background: var(--card-bg);
    border-radius: 14px;
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    overflow: hidden;
}

.panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 1.5rem 0.6rem;
}

.panel-title {
    font-weight: 700;
    font-size: 1rem;
    color: var(--first-color);
    font-family: 'Playfair Display', serif;
}

.panel-action {
    color: var(--fifth-color);
    font-size: 0.82rem;
    text-decoration: none;
    font-weight: 600;
}

.panel-action:hover {
    color: var(--first-color);
}

.gold-bar {
    height: 3px;
    background: linear-gradient(90deg, var(--gold), transparent);
    margin: 0 1.5rem 0.75rem;
}

/* ── TOOLBAR / CHIPS ──────────────────────────────────── */
.panel-toolbar {
    padding: 0 1.5rem 0.75rem;
}

.chip {
    background: #f0faf9;
    border: 1px solid var(--sixth-color);
    color: var(--first-color);
    border-radius: 20px;
    padding: 0.3rem 0.9rem;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-family: 'Cairo', sans-serif;
}

.chip:hover,
.chip.on {
    background: var(--first-color);
    color: #fff;
    border-color: var(--first-color);
}

/* ── TICKET ROW ───────────────────────────────────────── */
.tkt-row {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.85rem 1.5rem;
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.15s;
}

.tkt-row:hover {
    background: #f8fffe;
}

.tkt-row:last-child {
    border-bottom: none;
}

.tkt-id {
    font-size: 0.75rem;
    color: var(--text-soft);
    font-weight: 700;
    min-width: 42px;
}

.tkt-prio {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}

.pr-urgent { background: #dc3545; }
.pr-medium { background: var(--fifth-color); }
.pr-low    { background: var(--gold); }

.tkt-info {
    flex: 1;
    min-width: 0;
}

.tkt-name {
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--text-main);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.tkt-meta {
    font-size: 0.76rem;
    color: var(--text-soft);
    margin-top: 0.2rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    flex-wrap: wrap;
}

.dot3 {
    width: 3px;
    height: 3px;
    background: var(--fourth-color);
    border-radius: 50%;
    display: inline-block;
}

/* ── BADGES ───────────────────────────────────────────── */
.badge {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 0.25rem 0.65rem;
    border-radius: 20px;
    white-space: nowrap;
}

.badge-urgent  { background: #fdecea; color: #dc3545; }
.badge-medium  { background: #e6f4f1; color: var(--first-color); }
.badge-low     { background: #fff8e1; color: #b8860b; }

/* ── RIGHT COLUMN / SM-PANEL ──────────────────────────── */
.right-col {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.sm-panel {
    background: var(--card-bg);
    border-radius: 14px;
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    overflow: hidden;
}

.sm-head {
    padding: 1rem 1.25rem 0.5rem;
}

.sm-head-title {
    font-weight: 700;
    font-size: 0.95rem;
    color: var(--first-color);
    font-family: 'Playfair Display', serif;
}

.sm-body {
    padding: 1rem 1.25rem 1.25rem;
}

/* ── DONUT CHART ──────────────────────────────────────── */
.donut-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.donut {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.donut-hole {
    width: 100px;
    height: 100px;
    background: #fff;
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 0 3px var(--border);
}

.donut-total {
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--first-color);
}

.donut-lbl {
    font-size: 0.72rem;
    color: var(--text-soft);
}

/* ── LEGEND ───────────────────────────────────────────── */
.legend {
    width: 100%;
}

.leg-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.82rem;
    color: var(--text-mid);
    padding: 0.3rem 0;
}

.leg-dot {
    width: 11px;
    height: 11px;
    border-radius: 50%;
    flex-shrink: 0;
}

/* ── MODAL / OVERLAY ──────────────────────────────────── */
.overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 500;
    align-items: center;
    justify-content: center;
}

.overlay.open {
    display: flex;
}

.modal {
    background: #fff;
    border-radius: 16px;
    width: 100%;
    max-width: 520px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
}

.modal-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.2rem 1.5rem 0.5rem;
}

.modal-title {
    font-weight: 700;
    font-size: 1.05rem;
    color: var(--first-color);
    font-family: 'Playfair Display', serif;
}

.modal-close-btn {
    background: none;
    border: none;
    font-size: 1.1rem;
    cursor: pointer;
    color: var(--text-soft);
    transition: color 0.2s;
}

.modal-close-btn:hover {
    color: #dc3545;
}

.modal-body {
    padding: 0.5rem 1.5rem 1.5rem;
}

/* ── FORM FIELDS ──────────────────────────────────────── */
.field {
    margin-bottom: 1rem;
}

.field label {
    display: block;
    font-size: 0.83rem;
    font-weight: 700;
    color: var(--text-mid);
    margin-bottom: 0.4rem;
}

.input-wrap {
    position: relative;
}

.input-wrap input,
.input-wrap textarea {
    padding-right: 2.5rem;
}

.i-icon {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1rem;
    pointer-events: none;
}

.field input,
.field select,
.field textarea {
    width: 100%;
  
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-size: 0.88rem;
    font-family: 'Cairo', sans-serif;
    color: var(--text-main);
    background: #fff;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
}

.field input:focus,
.field select:focus,
.field textarea:focus {
    border-color: var(--fifth-color);
    box-shadow: 0 0 0 3px rgba(43,161,150,0.12);
}

.field textarea {
    min-height: 90px;
    resize: vertical;
}

.form-2col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.btn-main {
    width: 100%;
    background: var(--first-color);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 0.75rem;
    font-size: 0.95rem;
    font-weight: 700;
    font-family: 'Cairo', sans-serif;
    cursor: pointer;
    transition: background 0.2s;
    margin-top: 0.5rem;
}

.btn-main:hover {
    background: var(--third-color);
}

/* ── TOAST ────────────────────────────────────────────── */
.toast {
    display: none;
    position: fixed;
    bottom: 1.5rem;
    right: 1.5rem;
    background: var(--first-color);
    color: #fff;
    padding: 0.85rem 1.25rem;
    border-radius: 10px;
    border-left: 4px solid var(--gold);
    font-size: 0.9rem;
    font-weight: 600;
    z-index: 999;
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}

/* ── DELETE FORM ──────────────────────────────────────── */
.delete-form {
    display: inline;
}

/* ── FOOTER ───────────────────────────────────────────── */
.footer-bar {
    text-align: center;
    padding: 1.25rem;
    font-size: 0.8rem;
    color: var(--text-soft);
    border-top: 1px solid var(--border);
    margin-top: 2rem;
}

.footer-bar span {
    color: var(--first-color);
    font-weight: 700;
}

/* ── RESPONSIVE ───────────────────────────────────────── */
@media (max-width: 1024px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .stats-row {
        grid-template-columns: repeat(2, 1fr);
    }

    .nav-links {
        display: none;
    }

    .dash-body {
        padding: 1.25rem;
    }

    .hero-banner {
        padding: 1.5rem;
    }

    .form-2col {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .stats-row {
        grid-template-columns: 1fr;
    }
}</style>
{{-- TOP NAV --}}
<nav class="top-nav">
    <a href="" class="nav-logo">
        <div class="nav-logo-emblem">🎫</div>
        <div class="nav-logo-text">
            <span class="brand">HelpDesk</span>
            <span class="sub">Support Ticketing System</span>
        </div>
    </a>
    <div class="nav-links">
        <a href="" class="nav-link active">Home</a>
        <a href="#" class="nav-link">Tickets</a>
        <a href="#" class="nav-link">Knowledge Base</a>
        <a href="#" class="nav-link">Reports</a>
        <a href="#" class="nav-link">Settings</a>
    </div>
    <div class="nav-right">

        <div class="notif-wrap">
            <div class="nav-icon-btn">🔔<span class="notif-dot"></span></div>
        </div>
        <button class="nav-new-btn" onclick="openModal()">+ New Ticket</button>

        {{-- USER DROPDOWN --}}
        <div class="user-dropdown">
            <div class="user-avatar" id="avatarBtn">
                {{ strtoupper(substr(Auth::user()?->name ?? 'GU', 0, 2)) }}
            </div>
            <div class="dropdown-menu" id="dropMenu">
                <div class="dropdown-header">
                    <div class="dropdown-name">{{ Auth::user()?->name ?? 'Guest User' }}</div>
                    <div class="dropdown-email">{{ Auth::user()?->email ?? 'guest@example.com' }}</div>
                </div>
                <a href="#" class="dropdown-item">👤 My Profile</a>
                <a href="#" class="dropdown-item">🎫 My Tickets</a>
                <a href="#" class="dropdown-item">⚙️ Settings</a>
                <form method="POST" action="{{ Auth::check() ? route('logout') : '#' }}">
                    @csrf
                    <button type="submit" class="dropdown-item logout">🚪 Sign Out</button>
                </form>
            </div>
        </div>
    </div>
</nav>



{{-- HERO BANNER --}}
<div class="hero-banner">
    <div style="position:relative">
        <div class="hero-greeting">
            Good
            @php
            $hour = now()->hour;
            echo $hour < 12 ? 'morning' : ($hour < 17 ? 'afternoon' : 'evening' );
                @endphp,
                <span>{{ Auth::user()?->name ?? 'Guest' }}</span> 👋
        </div>
        <div class="hero-sub">Here's your support queue overview for today — {{ now()->format('l, F j, Y') }}</div>
    </div>

</div>

{{-- MAIN BODY --}}
<div class="dash-body">

    {{-- Session messages --}}
    @if (session('success'))
    <div class="alert alert-success" style="margin-bottom:1.5rem">✅ {{ session('success') }}</div>
    @endif

    {{-- STATS --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon-wrap si-g">🎫</div>
            <div>
                <div class="stat-num">{{ $totalTickets ?? 248 }}</div>
                <div class="stat-lbl">Total Tickets</div>
                <div class="stat-chg up">▲ 12% this week</div>
            </div>
        </div>
     
        <div class="stat-card">
            <div class="stat-icon-wrap si-r">🔥</div>
            <div>
                <div class="stat-num">{{ $urgentCount ?? 9 }}</div>
                <div class="stat-lbl">Critical / Urgent</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap si-o">🟢</div>
            <div>
                <div class="stat-num">{{ $mediumCount ?? 0 }}</div>
                <div class="stat-lbl">Medium Priority</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap si-g">🟡</div>
            <div>
                <div class="stat-num">{{ $lowCount ?? 0 }}</div>
                <div class="stat-lbl">Low Priority</div>
            </div>
        </div>
    </div>

    {{-- CONTENT GRID --}}
    <div class="content-grid">

        {{-- TICKETS PANEL --}}
        <div class="panel-card">
            <div class="panel-head">
                <span class="panel-title">Recent Support Tickets</span>
                <a href="#" class="panel-action">View All →</a>
            </div>
            <div class="gold-bar"></div>
            <div class="panel-toolbar">

                <div style="display:flex;gap:0.5rem;flex-wrap:wrap" id="chipRow">
                    <button class="chip on" onclick="filterByStatus('all',this)">All</button>
                    <button class="chip" onclick="filterByStatus('urgent',this)">Urgent</button>
                    <button class="chip" onclick="filterByStatus('medium',this)">Medium</button>
                    <button class="chip" onclick="filterByStatus('low',this)">Low</button>
                </div>
            </div>
            <div id="ticketList">
                @forelse ($tickets as $ticket)
                <div class="tkt-row" data-priority="{{ $ticket->priority }}">

                    {{-- ID --}}
                    <div class="tkt-id">#{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}</div>

                    {{-- Priority dot --}}
                    <div class="tkt-prio pr-{{ $ticket->priorityClass }}"></div>

                    {{-- Info --}}
                    <div class="tkt-info">
                        <div class="tkt-name">{{ $ticket->name }}</div>
                        <div class="tkt-meta">
                            {{-- Assigned to --}}
                            @if($ticket->assigned_to)
                            <span>👤 {{ $ticket->assigned_to }}</span>
                            <span class="dot3"></span>
                            @endif
                            {{-- Due date --}}
                            @if($ticket->date)
                            <span>📅 {{ \Carbon\Carbon::parse($ticket->date)->format('M d, Y') }}</span>
                            <span class="dot3"></span>
                            @endif
                            {{-- Description preview --}}
                            <span>{{ Str::limit($ticket->description, 40) }}</span>
                        </div>
                    </div>

                    {{-- Priority badge --}}
                    <span class="badge {{ $ticket->priorityBadge }}">
                        {{ ucfirst($ticket->priority) }}
                    </span>

                </div>
                @empty

                {{-- Empty state --}}
                <div style="text-align:center;padding:3rem 1.5rem;color:var(--text-soft)">
                    <div style="font-size:3rem;margin-bottom:1rem">🎫</div>
                    <div style="font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--text-mid);margin-bottom:0.5rem">
                        No tickets yet
                    </div>
                    <div style="font-size:0.85rem;margin-bottom:1.5rem">
                        Submit your first support ticket using the button above
                    </div>
                    <button
                        onclick="openModal()"
                        style="background:var(--green-dark);color:#fff;border:none;border-radius:8px;padding:0.65rem 1.5rem;font-family:'Cairo',sans-serif;font-weight:700;cursor:pointer;font-size:0.88rem">
                        + Create First Ticket
                    </button>
                </div>

                @endforelse
            </div>
        </div>

        {{-- RIGHT COLUMN --}}
       {{-- RIGHT COLUMN --}}
<div class="right-col">

    {{-- DONUT CHART --}}
    <div class="sm-panel">
        <div class="sm-head">
            <div class="sm-head-title">Ticket Priority Overview</div>
        </div>
        <div class="gold-bar"></div>
        <div class="sm-body">
            @php
                $total     = $totalTickets > 0 ? $totalTickets : 1;
                $urgentPct = round(($urgentCount / $total) * 100);
                $mediumPct = round(($mediumCount / $total) * 100);
                $lowPct    = round(($lowCount    / $total) * 100);

                // Build conic-gradient stops
                $u = $urgentPct;
                $m = $urgentPct + $mediumPct;
                $donutGradient = "conic-gradient(
                    #dc3545 0% {$u}%,
                    var(--green-dark) {$u}% {$m}%,
                    var(--gold) {$m}% 100%
                )";
            @endphp

            <div class="donut-wrap">
                <div class="donut" style="background: {{ $donutGradient }}">
                    <div class="donut-hole">
                        <div class="donut-total">{{ $totalTickets ?? 0 }}</div>
                        <div class="donut-lbl">Tickets</div>
                    </div>
                </div>
            </div>

            <div class="legend" style="margin-top:1rem">
                <div class="leg-item">
                    <span class="leg-dot" style="background:#dc3545"></span>
                    Urgent — {{ $urgentPct }}%
                </div>
                <div class="leg-item">
                    <span class="leg-dot" style="background:var(--green-dark)"></span>
                    Medium — {{ $mediumPct }}%
                </div>
                <div class="leg-item">
                    <span class="leg-dot" style="background:var(--gold)"></span>
                    Low — {{ $lowPct }}%
                </div>
            </div>
        </div>
    </div>

</div>
    </div>
</div>

{{-- FOOTER --}}
<div class="footer-bar">© {{ date('Y') }} <span>HelpDesk Portal</span> — All Rights Reserved | Logged in as {{ Auth::user()?->name ?? 'Guest' }}</div>

{{-- NEW TICKET MODAL --}}
<div class="overlay" id="overlay" onclick="closeIfOut(event)">
    <div class="modal">
        <div class="modal-head">
            <span class="modal-title" style="color:white">🎫 Submit New Support Ticket</span>
            <button type="button" class="modal-close-btn" onclick="closeModal()">✕</button>
        </div>
        <div class="gold-bar"></div>
        <div class="modal-body">
         <form id="ticketForm">
    @csrf

    <div class="field">
        <label>Ticket Subject</label>
        <div class="input-wrap">
            <input type="text" name="name" id="ticketName"
                placeholder="Describe the issue briefly...">
            <span class="i-icon">📝</span>
        </div>
    </div>

    <div class="form-2col">
        <div class="field">
            <label>Priority Level</label>
            <select name="priority" id="ticketPriority">
                <option value="urgent">🔴 Urgent</option>
                <option value="medium">🟡 Medium</option>
                <option value="low">🟢 Low</option>
            </select>
        </div>
        <div class="field">
            <label>Due Date</label>
            <div class="input-wrap">
                <input type="date" name="date" id="ticketDate">
                <span class="i-icon">📅</span>
            </div>
        </div>
    </div>

    <div class="field">
        <label>Description</label>
        <textarea name="description" id="ticketDesc"
            placeholder="Provide detailed information: steps to reproduce, expected vs actual behavior...">
        </textarea>
    </div>

  <div class="field">
    <label>Assign To</label>
    <select name="assigned_to" id="ticketAssign">
        <option value="">Select Employee Name</option>
        @forelse ($employees as $employee)
            <option value="{{ $employee->name }}">{{ $employee->name }}</option>
        @empty
            <option value="" disabled>No employees available</option>
        @endforelse
    </select>
</div>

    <button type="button" class="btn-main" onclick="submitTicket()">Submit Ticket →</button>
</form>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

@push('scripts')
<script>
    // Filter tickets by status chip
    function filterByStatus(status, btn) {
        document.querySelectorAll('#chipRow .chip').forEach(c => c.classList.remove('on'));
        btn.classList.add('on');
        document.querySelectorAll('.tkt-row').forEach(row => {
            row.style.display = (status === 'all' || row.dataset.priority === status) ? 'flex' : 'none';
        });
    }
    // Filter tickets by search
    function filterTickets(query) {
        const q = query.toLowerCase();
        document.querySelectorAll('.tkt-row').forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? 'flex' : 'none';
        });
    }

    // ── TOAST FUNCTION ──────────────────────────────────────
    function showToast(msg, type = 'ok') {
        const t = document.getElementById('toast');
        t.textContent = msg;
        t.style.display = 'block';
        t.style.background = type === 'ok' ? 'var(--green-dark)' : '#7a6000';
        t.style.borderLeft = type === 'ok' ? '4px solid var(--gold)' : '4px solid #ffc107';
        clearTimeout(t._timer);
        t._timer = setTimeout(() => {
            t.style.display = 'none';
        }, 3500);
    }

    // ── AUTO-SHOW TOAST AFTER TICKET SUBMIT ─────────────────
    @if(session('ticket_created'))
    document.addEventListener('DOMContentLoaded', () => {
        showToast('🎫 Ticket submitted successfully!');
    });
    @endif

    // ── AUTO-SHOW TOAST FOR ANY SUCCESS MESSAGE ──────────────
    @if(session('success'))
    document.addEventListener('DOMContentLoaded', () => {
        showToast('{{ session('
            success ') }}');
    });
    @endif
</script>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // ── FILTER BY CHIP ───────────────────────────────────────
    function filterByStatus(status, btn) {
        document.querySelectorAll('#chipRow .chip').forEach(c => c.classList.remove('on'));
        btn.classList.add('on');
        document.querySelectorAll('.tkt-row').forEach(row => {
            row.style.display = (status === 'all' || row.dataset.priority === status) ? 'flex' : 'none';
        });
    }

    // ── FILTER BY SEARCH ─────────────────────────────────────
    function filterTickets(query) {
        const q = query.toLowerCase();
        document.querySelectorAll('.tkt-row').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? 'flex' : 'none';
        });
    }

    // ── SUBMIT TICKET ────────────────────────────────────────
    function submitTicket() {
        const name     = document.getElementById('ticketName').value.trim();
        const priority = document.getElementById('ticketPriority').value.trim();

        // Validation
        if (!name) {
            Swal.fire({
                title: 'Missing Fields!',
                text: 'Please fill in the Ticket Subject before submitting.',
                icon: 'warning',
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'OK, got it',
            });
            return;
        }

        const form     = document.getElementById('ticketForm');
        const formData = new FormData(form);

        fetch('{{ route('tickets.store') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData,
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                closeModal();
                form.reset();
                Swal.fire({
                    title: '🎫 Ticket Submitted!',
                    text: 'Your support ticket has been created successfully.',
                    icon: 'success',
                    confirmButtonColor: 'var(--green-dark)',
                    confirmButtonText: 'Great!',
                }).then(() => {
                    window.location.reload();
                });
            }
        })
        .catch(() => {
            Swal.fire({
                title: 'Something went wrong!',
                text: 'Please try again.',
                icon: 'error',
                confirmButtonColor: '#dc3545',
            });
        });
    }

    // ── DELETE CONFIRM ───────────────────────────────────────
    function confirmDelete(btn) {
        const form = btn.closest('.delete-form');
        Swal.fire({
            title: 'Delete Ticket?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '🗑️ Yes, Delete it!',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    }
</script>
@endpush
@endsection