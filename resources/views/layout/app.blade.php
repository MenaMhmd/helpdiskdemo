<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HelpDesk — @yield('title', 'Support Ticketing System')</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-dark: #1a5c2a;
            --green-mid: #246b34;
            --green-light: #2e7d3e;
            --gold: #c9a227;
            --gold-light: #e0b83a;
            --gold-pale: #f5e9c0;
            --white: #ffffff;
            --bg: #f4f6f4;
            --bg2: #edf0ed;
            --text: #1a1a1a;
            --text-mid: #3d3d3d;
            --text-soft: #6b7280;
            --border: #d1d9d1;
            --shadow: rgba(26, 92, 42, 0.10);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* TOP NAV */
        .top-nav {
            background: var(--green-dark);
            display: flex;
            align-items: center;
            padding: 0 2.5rem;
            height: 62px;
            position: sticky;
            top: 0;
            z-index: 200;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.18);
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            border-right: 1px solid rgba(255, 255, 255, 0.18);
            padding-right: 1.5rem;
            margin-right: 1.5rem;
            text-decoration: none;
        }

        .nav-logo-emblem {
            width: 42px;
            height: 42px;
            background: var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 0 0 3px rgba(201, 162, 39, 0.3);
        }

        .nav-logo-text {
            color: #fff;
        }

        .nav-logo-text .brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            font-weight: 700;
            display: block;
        }

        .nav-logo-text .sub {
            font-size: 0.7rem;
            opacity: 0.7;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex: 1;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0 1.1rem;
            height: 62px;
            display: flex;
            align-items: center;
            cursor: pointer;
            border: none;
            background: none;
            font-family: 'Cairo', sans-serif;
            transition: background 0.2s, color 0.2s;
            white-space: nowrap;
            text-decoration: none;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .nav-link.active {
            background: var(--gold);
            color: #fff;
            font-weight: 700;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-left: auto;
            border-left: 1px solid rgba(255, 255, 255, 0.18);
            padding-left: 1.25rem;
        }

        .nav-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            transition: background 0.2s;
            text-decoration: none;
        }

        .nav-icon-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .nav-new-btn {
            background: var(--gold);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 0.45rem 1rem;
            font-size: 0.82rem;
            font-weight: 700;
            font-family: 'Cairo', sans-serif;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            white-space: nowrap;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .nav-new-btn:hover {
            background: var(--gold-light);
            transform: translateY(-1px);
        }

        .notif-wrap {
            position: relative;
        }

        .notif-dot {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #e74c3c;
            border: 1.5px solid var(--green-dark);
        }

        /* GOLD BAR */
        .quick-bar {
            background: var(--gold);
            display: flex;
            height: 50px;
        }

        .quick-link {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #fff;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            transition: background 0.2s;
            padding: 0 1rem;
            white-space: nowrap;
            text-decoration: none;
        }

        .quick-link:last-child {
            border-right: none;
        }

        .quick-link:hover {
            background: rgba(0, 0, 0, 0.12);
            color: #fff;
        }

        /* AUTH FORMS */
        .auth-wrapper {
            min-height: calc(100vh - 62px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.5rem;
            background: radial-gradient(ellipse 50% 60% at 80% 50%, rgba(26, 92, 42, 0.06) 0%, transparent 70%), var(--bg);
        }

        .auth-box {
            width: 100%;
            max-width: 480px;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .auth-emblem {
            width: 72px;
            height: 72px;
            background: var(--green-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 1rem;
            box-shadow: 0 4px 20px rgba(26, 92, 42, 0.25), 0 0 0 6px rgba(26, 92, 42, 0.08);
        }

        .auth-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--green-dark);
            margin-bottom: 0.35rem;
        }

        .auth-sub {
            color: var(--text-soft);
            font-size: 0.9rem;
        }

        .auth-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2.25rem 2.5rem;
            box-shadow: 0 4px 30px var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--green-dark), var(--gold));
        }

        /* FORM ELEMENTS */
        .field {
            margin-bottom: 1.25rem;
        }

        .field label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-mid);
            margin-bottom: 0.45rem;
            letter-spacing: 0.02em;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .i-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-soft);
            font-size: 15px;
            pointer-events: none;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 0.75rem 1rem 0.75rem 2.6rem;
            color: var(--text);
            font-family: 'Cairo', sans-serif;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: var(--green-dark);
            box-shadow: 0 0 0 3px rgba(26, 92, 42, 0.1);
            background: #fff;
        }

        input::placeholder {
            color: #b0b8b0;
        }

        input.is-invalid {
            border-color: #dc3545;
        }

        .eye-btn {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-soft);
            cursor: pointer;
            font-size: 15px;
            background: none;
            border: none;
            transition: color 0.2s;
        }

        .eye-btn:hover {
            color: var(--green-dark);
        }

        .field-row2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .btn-main {
            width: 100%;
            background: var(--green-dark);
            border: none;
            border-radius: 8px;
            padding: 0.85rem;
            color: #fff;
            font-family: 'Cairo', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            margin-top: 0.5rem;
        }

        .btn-main:hover {
            background: var(--green-mid);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(26, 92, 42, 0.2);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
            color: var(--text-soft);
            font-size: 0.8rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .social-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .btn-social {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 0.65rem;
            font-family: 'Cairo', sans-serif;
            font-size: 0.85rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: var(--text-mid);
            transition: border-color 0.2s, background 0.2s;
        }

        .btn-social:hover {
            border-color: var(--green-dark);
            background: #f0f5f0;
        }

        .check-wrap {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 0.85rem;
            color: var(--text-soft);
            cursor: pointer;
            margin-bottom: 1.25rem;
        }

        .check-wrap input[type="checkbox"] {
            display: none;
        }

        .check-box {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 1.5px solid var(--border);
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .check-wrap input:checked+.check-box {
            background: var(--green-dark);
            border-color: var(--green-dark);
        }

        .check-box::after {
            content: '✓';
            font-size: 11px;
            color: #fff;
            display: none;
            font-weight: 700;
        }

        .check-wrap input:checked+.check-box::after {
            display: block;
        }

        .link-green {
            color: var(--green-dark);
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
        }

        .link-green:hover {
            text-decoration: underline;
        }

        .link-gold {
            color: var(--gold);
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
        }

        .switch-txt {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.88rem;
            color: var(--text-soft);
        }

        .forgot-link {
            font-size: 0.8rem;
            color: var(--green-dark);
            font-weight: 600;
            text-decoration: none;
        }

        .str-bars {
            display: flex;
            gap: 4px;
            margin-top: 8px;
        }

        .str-bar {
            height: 3px;
            flex: 1;
            border-radius: 2px;
            background: var(--border);
            transition: background 0.3s;
        }

        .str-lbl {
            font-size: 0.73rem;
            color: var(--text-soft);
            margin-top: 4px;
        }

        /* ERROR MESSAGES */
        .error-msg {
            color: #dc3545;
            font-size: 0.78rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .alert {
            padding: 0.85rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-size: 0.88rem;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.08);
            border: 1px solid rgba(220, 53, 69, 0.25);
            color: #b91c1c;
        }

        .alert-success {
            background: rgba(26, 92, 42, 0.08);
            border: 1px solid rgba(26, 92, 42, 0.25);
            color: var(--green-dark);
        }

        /* DASHBOARD */
        .hero-banner {
            background: linear-gradient(100deg, var(--green-dark) 0%, var(--green-mid) 55%, rgba(26, 92, 42, 0.85) 100%);
            padding: 2.5rem 3rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            min-height: 160px;
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .hero-greeting {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #fff;
            margin-bottom: 0.4rem;
        }

        .hero-greeting span {
            color: var(--gold-light);
        }

        .hero-sub {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.92rem;
        }

        .hero-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 1rem 1.5rem;
        }

        .hb-num {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--gold-light);
            line-height: 1;
        }

        .hb-lbl {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.8rem;
        }

        .hb-icon {
            font-size: 2rem;
        }

        .dash-body {
            padding: 2rem 2.5rem;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.35rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 2px 10px var(--shadow);
            transition: transform 0.2s, box-shadow 0.2s;
            animation: slideUp 0.5s ease both;
        }

        .stat-card:nth-child(1) {
            animation-delay: .05s
        }

        .stat-card:nth-child(2) {
            animation-delay: .1s
        }

        .stat-card:nth-child(3) {
            animation-delay: .15s
        }

        .stat-card:nth-child(4) {
            animation-delay: .2s
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px var(--shadow);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(16px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .stat-icon-wrap {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .si-g {
            background: rgba(26, 92, 42, 0.1)
        }

        .si-o {
            background: rgba(201, 162, 39, 0.12)
        }

        .si-r {
            background: rgba(220, 53, 69, 0.1)
        }

        .si-t {
            background: rgba(32, 178, 170, 0.1)
        }

        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--green-dark);
            line-height: 1;
        }

        .stat-lbl {
            font-size: 0.8rem;
            color: var(--text-soft);
            margin-top: 2px;
        }

        .stat-chg {
            font-size: 0.75rem;
            margin-top: 5px;
            font-weight: 600;
        }

        .up {
            color: #1a9e3f
        }

        .dn {
            color: #dc3545
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 1.5rem;
        }

        .panel-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px var(--shadow);
        }

        .panel-head {
            background: var(--green-dark);
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .panel-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            color: #fff;
        }

        .panel-action {
            font-size: 0.78rem;
            color: var(--gold-light);
            cursor: pointer;
            text-decoration: none;
        }

        .panel-action:hover {
            text-decoration: underline;
        }

        .gold-bar {
            height: 3px;
            background: var(--gold);
        }

        .panel-toolbar {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-inp {
            flex: 1;
            min-width: 160px;
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 7px;
            padding: 0.45rem 0.9rem;
            transition: border-color 0.2s;
        }

        .search-inp:focus-within {
            border-color: var(--green-dark);
        }

        .search-inp input {
            background: none;
            border: none;
            outline: none;
            font-family: 'Cairo', sans-serif;
            font-size: 0.88rem;
            color: var(--text);
            width: 100%;
        }

        .chip {
            padding: 0.3rem 0.9rem;
            border-radius: 20px;
            font-size: 0.78rem;
            cursor: pointer;
            border: 1.5px solid var(--border);
            background: #fff;
            color: var(--text-soft);
            font-family: 'Cairo', sans-serif;
            font-weight: 600;
            transition: all 0.2s;
        }

        .chip:hover {
            border-color: var(--green-dark);
            color: var(--green-dark)
        }

        .chip.on {
            background: var(--green-dark);
            border-color: var(--green-dark);
            color: #fff
        }

        .tkt-row {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding: 0.9rem 1.5rem;
            border-bottom: 1px solid var(--bg2);
            cursor: pointer;
            transition: background 0.15s;
        }

        .tkt-row:last-child {
            border-bottom: none
        }

        .tkt-row:hover {
            background: #f0f5f0
        }

        .tkt-id {
            font-size: 0.72rem;
            color: var(--text-soft);
            font-weight: 600;
            min-width: 54px;
        }

        .tkt-prio {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .pr-h {
            background: #dc3545
        }

        .pr-m {
            background: var(--gold)
        }

        .pr-l {
            background: #1a9e3f
        }

        .tkt-info {
            flex: 1;
            min-width: 0;
        }

        .tkt-name {
            font-size: 0.88rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: var(--text);
            margin-bottom: 2px;
        }

        .tkt-meta {
            font-size: 0.73rem;
            color: var(--text-soft);
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .dot3 {
            width: 3px;
            height: 3px;
            border-radius: 50%;
            background: var(--border);
        }

        .badge {
            padding: 0.22rem 0.65rem;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .b-open {
            background: rgba(26, 92, 42, 0.1);
            color: var(--green-dark)
        }

        .b-pending {
            background: rgba(201, 162, 39, 0.15);
            color: #8a6b00
        }

        .b-closed {
            background: rgba(32, 178, 170, 0.12);
            color: #1a7a75
        }

        .b-urgent {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545
        }

        .right-col {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .sm-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px var(--shadow);
        }

        .sm-head {
            background: var(--green-dark);
            padding: 0.8rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sm-head-title {
            font-family: 'Playfair Display', serif;
            font-size: 0.95rem;
            color: #fff;
        }

        .sm-action {
            font-size: 0.72rem;
            color: var(--gold-light);
            cursor: pointer;
            text-decoration: none;
        }

        .sm-body {
            padding: 1rem 1.25rem;
        }

        .donut-wrap {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            margin-top: 0.5rem;
        }

        .donut {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            flex-shrink: 0;
            background: conic-gradient(var(--green-dark) 0deg 158deg, var(--gold) 158deg 258deg, #dc3545 258deg 298deg, #20b2aa 298deg 360deg);
            position: relative;
            box-shadow: 0 0 16px rgba(26, 92, 42, 0.2);
        }

        .donut::after {
            content: '';
            position: absolute;
            inset: 18px;
            background: #fff;
            border-radius: 50%;
        }

        .legend {
            display: flex;
            flex-direction: column;
            gap: 6px
        }

        .leg-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.78rem;
            color: var(--text-soft)
        }

        .leg-dot {
            width: 8px;
            height: 8px;
            border-radius: 2px;
            flex-shrink: 0
        }

        .act-item {
            display: flex;
            gap: 0.8rem;
            align-items: flex-start;
            padding: 0.65rem 0;
            border-bottom: 1px solid var(--bg2)
        }

        .act-item:last-child {
            border-bottom: none
        }

        .act-icon {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0
        }

        .a-g {
            background: rgba(26, 92, 42, 0.1)
        }

        .a-o {
            background: rgba(201, 162, 39, 0.12)
        }

        .a-r {
            background: rgba(220, 53, 69, 0.1)
        }

        .a-t {
            background: rgba(32, 178, 170, 0.1)
        }

        .act-txt {
            font-size: 0.8rem;
            color: var(--text-soft);
            line-height: 1.4
        }

        .act-txt strong {
            color: var(--text);
            font-weight: 600
        }

        .act-time {
            font-size: 0.7rem;
            color: #b0b8b0;
            margin-top: 2px
        }

        .agt-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.6rem 0;
            border-bottom: 1px solid var(--bg2)
        }

        .agt-item:last-child {
            border-bottom: none
        }

        .agt-av {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            font-weight: 700;
            flex-shrink: 0
        }

        .agt-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text)
        }

        .agt-role {
            font-size: 0.72rem;
            color: var(--text-soft)
        }

        .agt-num {
            margin-left: auto;
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            font-weight: 700
        }

        .prog {
            height: 3px;
            background: var(--bg2);
            border-radius: 2px;
            margin-top: 3px
        }

        .prog-fill {
            height: 100%;
            border-radius: 2px
        }

        /* MODAL */
        .overlay {
            position: fixed;
            inset: 0;
            z-index: 500;
            background: rgba(0, 0, 0, 0.55);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 2rem
        }

        .overlay.open {
            display: flex;
            animation: fadeIn 0.2s ease
        }

        @keyframes fadeIn {
            from {
                opacity: 0
            }

            to {
                opacity: 1
            }
        }

        .modal {
            background: var(--white);
            border-radius: 12px;
            width: 100%;
            max-width: 560px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            animation: slideUp 0.3s ease
        }

        .modal-head {
            background: var(--green-dark);
            padding: 1.25rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: #fff
        }

        .modal-close-btn {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s
        }

        .modal-close-btn:hover {
            background: rgba(255, 255, 255, 0.2)
        }

        .modal-body {
            padding: 1.75rem
        }

        select,
        textarea {
            width: 100%;
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 0.7rem 1rem;
            color: var(--text);
            font-family: 'Cairo', sans-serif;
            font-size: 0.92rem;
            outline: none;
            transition: border-color 0.2s
        }

        select:focus,
        textarea:focus {
            border-color: var(--green-dark)
        }

        textarea {
            min-height: 110px;
            resize: vertical
        }

        textarea::placeholder {
            color: #b0b8b0
        }

        .form-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem
        }

        /* TOAST */
        .toast {
            position: fixed;
            bottom: 1.75rem;
            right: 1.75rem;
            background: var(--green-dark);
            color: #fff;
            border-left: 4px solid var(--gold);
            border-radius: 8px;
            padding: 0.9rem 1.25rem;
            font-size: 0.88rem;
            z-index: 999;
            box-shadow: 0 8px 30px rgba(26, 92, 42, 0.3);
            max-width: 300px;
            display: none
        }

        /* FOOTER */
        .footer-bar {
            background: var(--green-dark);
            color: rgba(255, 255, 255, 0.6);
            text-align: center;
            font-size: 0.78rem;
            padding: 1rem;
            margin-top: 2rem
        }

        .footer-bar span {
            color: var(--gold-light)
        }

        /* USER DROPDOWN */
        .user-dropdown {
            position: relative;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.72rem;
            transition: background 0.2s;
        }

        .user-avatar:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .dropdown-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            min-width: 200px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            display: none;
            overflow: hidden;
            z-index: 300;
        }

        .dropdown-menu.show {
            display: block;
            animation: slideUp 0.2s ease;
        }

        .dropdown-header {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border);
            background: var(--bg);
        }

        .dropdown-name {
            font-weight: 700;
            font-size: 0.88rem;
            color: var(--text);
        }

        .dropdown-email {
            font-size: 0.75rem;
            color: var(--text-soft);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0.65rem 1rem;
            font-size: 0.85rem;
            color: var(--text-mid);
            cursor: pointer;
            transition: background 0.15s;
            text-decoration: none;
            border: none;
            background: none;
            width: 100%;
            font-family: 'Cairo', sans-serif;
        }

        .dropdown-item:hover {
            background: var(--bg);
            color: var(--green-dark);
        }

        .dropdown-item.logout {
            color: #dc3545;
            border-top: 1px solid var(--border);
        }

        .dropdown-item.logout:hover {
            background: rgba(220, 53, 69, 0.06);
        }

        @media(max-width:1100px) {
            .content-grid {
                grid-template-columns: 1fr
            }

            .right-col {
                display: grid;
                grid-template-columns: 1fr 1fr
            }
        }

        @media(max-width:768px) {
            .stats-row {
                grid-template-columns: 1fr 1fr
            }

            .top-nav {
                padding: 0 1rem
            }

            .dash-body {
                padding: 1.25rem
            }

            .hero-banner {
                flex-direction: column;
                gap: 1.5rem;
                padding: 1.5rem
            }

            .nav-links {
                display: none
            }

            .right-col {
                grid-template-columns: 1fr
            }
        }
    </style>
    <style>
    .donut {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.donut-hole {
    width: 70px;
    height: 70px;
    background: var(--card-bg, #fff);
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.donut-total {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--text-main);
}

.donut-lbl {
    font-size: 0.75rem;
    color: var(--text-soft);
}
    </style>
</head>

<body>
    @yield('content')

    <script>
        function togglePass(id, btn) {
            const i = document.getElementById(id);
            i.type = i.type === 'password' ? 'text' : 'password';
            btn.textContent = i.type === 'password' ? '👁' : '🙈';
        }

        function checkStr(v) {
            const bars = [1, 2, 3, 4].map(i => document.getElementById('s' + i));
            const lbl = document.getElementById('strLbl');
            const cols = ['#dc3545', '#e67e22', 'var(--gold)', '#1a9e3f'];
            const txts = ['Too weak', 'Fair', 'Good password', 'Strong 🔒'];
            let s = 0;
            if (v.length >= 8) s++;
            if (/[A-Z]/.test(v)) s++;
            if (/[0-9]/.test(v)) s++;
            if (/[^a-zA-Z0-9]/.test(v)) s++;
            bars.forEach((b, i) => b.style.background = i < s ? cols[s - 1] : 'var(--border)');
            lbl.textContent = s > 0 ? txts[s - 1] : 'Enter a password';
            lbl.style.color = s > 0 ? cols[s - 1] : 'var(--text-soft)';
        }

        function openModal() {
            document.getElementById('overlay').classList.add('open');
        }

        function closeModal() {
            document.getElementById('overlay').classList.remove('open');
        }

        function closeIfOut(e) {
            if (e.target === document.getElementById('overlay')) closeModal();
        }

        function submitTicket() {
            closeModal();
            showToast('🎫 Ticket submitted successfully!');
        }

        function showToast(msg) {
            const t = document.getElementById('toast');
            if (!t) return;
            t.textContent = msg;
            t.style.display = 'block';
            clearTimeout(t._t);
            t._t = setTimeout(() => {
                t.style.display = 'none';
            }, 2800);
        }
        // User dropdown
        const avatarBtn = document.getElementById('avatarBtn');
        const dropMenu = document.getElementById('dropMenu');
        if (avatarBtn) {
            avatarBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                dropMenu.classList.toggle('show');
            });
            document.addEventListener('click', () => dropMenu.classList.remove('show'));
        }
        // Nav chips
        document.querySelectorAll('.chip').forEach(c => c.addEventListener('click', () => {
            c.closest('div').querySelectorAll('.chip').forEach(x => x.classList.remove('on'));
            c.classList.add('on');
        }));
    </script>
    @stack('scripts')
</body>

</html>