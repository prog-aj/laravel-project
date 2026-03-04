<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Student Task Manager') }} — CICS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --cics-red: #C0111F;
            --cics-red-dark: #9A0D18;
            --cics-red-light: #E8303D;
            --cics-red-pale: #FFF0F1;
            --cics-red-border: #F5C6C9;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #F4F5F7;
            color: #1A1A2E;
            min-height: 100vh;
            margin: 0;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: linear-gradient(135deg, var(--cics-red-dark) 0%, var(--cics-red) 60%, var(--cics-red-light) 100%);
            padding: 0 1.5rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 20px rgba(192,17,31,0.35);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 0;
            flex: 1;
            min-width: 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: white;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .navbar-brand .logo-icon {
            width: 38px;
            height: 38px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            border: 1px solid rgba(255,255,255,0.25);
            flex-shrink: 0;
        }

        .navbar-brand .brand-text { line-height: 1.1; }
        .navbar-brand .brand-title { font-size: 0.95rem; font-weight: 700; white-space: nowrap; }
        .navbar-brand .brand-sub { font-size: 0.65rem; opacity: 0.8; white-space: nowrap; }

        /* Desktop Nav Links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .nav-link {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .nav-link:hover { background: rgba(255,255,255,0.18); color: white; }
        .nav-link.active { background: rgba(255,255,255,0.22); color: white; font-weight: 600; }
        .nav-link .nav-icon { font-size: 0.82rem; }

        .nav-badge {
            background: #FFD700;
            color: #7B3F00;
            font-size: 0.6rem;
            font-weight: 800;
            padding: 1px 6px;
            border-radius: 20px;
            margin-left: 2px;
        }

        /* ===== NAVBAR RIGHT ===== */
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        /* Hamburger - hidden on desktop */
        .hamburger {
            display: none;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .hamburger:hover { background: rgba(255,255,255,0.25); }

        /* ===== USER DROPDOWN ===== */
        .nav-user-dropdown { position: relative; }

        .nav-user-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 50px;
            padding: 5px 10px 5px 5px;
            color: white;
            font-size: 0.82rem;
            font-weight: 500;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
        }

        .nav-user-btn:hover { background: rgba(255,255,255,0.25); }

        .nav-user-btn .avatar {
            width: 28px;
            height: 28px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--cics-red);
            font-weight: 700;
            font-size: 0.78rem;
            flex-shrink: 0;
        }

        .nav-user-btn .avatar.admin-avatar { background: #FFD700; color: #7B3F00; }

        .admin-badge {
            background: #FFD700;
            color: #7B3F00;
            font-size: 0.58rem;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .dropdown-arrow {
            font-size: 0.62rem;
            opacity: 0.8;
            transition: transform 0.2s;
        }

        .nav-user-dropdown.open .dropdown-arrow { transform: rotate(180deg); }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background: white;
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
            min-width: 230px;
            overflow: hidden;
            border: 1px solid #E5E7EB;
            z-index: 9999;
            animation: dropdownFade 0.15s ease;
        }

        @keyframes dropdownFade {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .nav-user-dropdown.open .dropdown-menu { display: block; }

        .dropdown-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            background: #F9FAFB;
        }

        .d-avatar {
            width: 38px;
            height: 38px;
            background: var(--cics-red-pale);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--cics-red);
            font-weight: 800;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .d-avatar.admin-avatar { background: #FFF9E6; color: #92400E; }
        .d-name  { font-size: 0.875rem; font-weight: 700; color: #1A1A2E; }
        .d-email { font-size: 0.72rem; color: #9CA3AF; margin-top: 1px; }

        .dropdown-divider { height: 1px; background: #F0F0F5; margin: 4px 0; }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            font-size: 0.85rem;
            color: #374151;
            text-decoration: none;
            transition: background 0.15s;
            font-weight: 500;
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            text-align: left;
        }

        .dropdown-item i { width: 16px; color: #9CA3AF; font-size: 0.82rem; }
        .dropdown-item:hover { background: #F9FAFB; color: var(--cics-red); }
        .dropdown-item:hover i { color: var(--cics-red); }
        .dropdown-logout { color: #DC2626; }
        .dropdown-logout i { color: #DC2626; }
        .dropdown-logout:hover { background: #FEE2E2; color: #B91C1C; }

        /* ===== MOBILE DRAWER ===== */
        .mobile-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1998;
        }

        .mobile-overlay.open { display: block; }

        .mobile-drawer {
            position: fixed;
            top: 0;
            left: -280px;
            width: 280px;
            height: 100vh;
            background: white;
            z-index: 1999;
            transition: left 0.3s ease;
            overflow-y: auto;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
        }

        .mobile-drawer.open { left: 0; }

        .drawer-header {
            background: linear-gradient(135deg, var(--cics-red-dark), var(--cics-red));
            padding: 1.25rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .drawer-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
        }

        .drawer-brand .logo {
            width: 34px;
            height: 34px;
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .drawer-brand .name { font-size: 0.85rem; font-weight: 700; line-height: 1.2; }
        .drawer-brand .sub  { font-size: 0.62rem; opacity: 0.8; }

        .drawer-close {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .drawer-user {
            padding: 1rem;
            background: #F9FAFB;
            border-bottom: 1px solid #E5E7EB;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .drawer-avatar {
            width: 44px;
            height: 44px;
            background: var(--cics-red-pale);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--cics-red);
            font-weight: 800;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .drawer-avatar.admin { background: #FFF9E6; color: #92400E; }
        .drawer-user-name  { font-size: 0.875rem; font-weight: 700; color: #1A1A2E; }
        .drawer-user-email { font-size: 0.72rem; color: #9CA3AF; }

        .drawer-nav { padding: 8px 0; }

        .drawer-section-title {
            font-size: 0.68rem;
            font-weight: 700;
            color: #9CA3AF;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 16px 4px;
        }

        .drawer-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #374151;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background 0.15s;
            border-left: 3px solid transparent;
        }

        .drawer-link:hover { background: #F9FAFB; color: var(--cics-red); border-left-color: var(--cics-red); }
        .drawer-link.active { background: var(--cics-red-pale); color: var(--cics-red); font-weight: 600; border-left-color: var(--cics-red); }
        .drawer-link i { width: 18px; font-size: 0.85rem; color: #9CA3AF; }
        .drawer-link:hover i, .drawer-link.active i { color: var(--cics-red); }

        .drawer-divider { height: 1px; background: #F0F0F5; margin: 8px 0; }

        .drawer-logout {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #DC2626;
            font-size: 0.875rem;
            font-weight: 500;
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            text-align: left;
            transition: background 0.15s;
        }

        .drawer-logout:hover { background: #FEE2E2; }
        .drawer-logout i { width: 18px; font-size: 0.85rem; color: #DC2626; }

        /* ===== MAIN CONTENT ===== */
        .main-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        /* ===== CARDS ===== */
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #F0F0F5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
        }

        .card-header h2 {
            font-size: 1rem;
            font-weight: 600;
            color: #1A1A2E;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-body { padding: 1.5rem; }

        /* ===== STAT CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 1.1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid transparent;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 20px rgba(0,0,0,0.1); }

        .stat-card.total     { border-color: #6366F1; }
        .stat-card.pending   { border-color: #F59E0B; }
        .stat-card.progress  { border-color: #3B82F6; }
        .stat-card.completed { border-color: #10B981; }
        .stat-card.overdue   { border-color: var(--cics-red); }
        .stat-card.approved  { border-color: #10B981; }
        .stat-card.users     { border-color: #8B5CF6; }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .stat-card.total     .stat-icon { background: #EEF2FF; color: #6366F1; }
        .stat-card.pending   .stat-icon { background: #FFFBEB; color: #F59E0B; }
        .stat-card.progress  .stat-icon { background: #EFF6FF; color: #3B82F6; }
        .stat-card.completed .stat-icon { background: #ECFDF5; color: #10B981; }
        .stat-card.overdue   .stat-icon { background: var(--cics-red-pale); color: var(--cics-red); }
        .stat-card.approved  .stat-icon { background: #ECFDF5; color: #10B981; }
        .stat-card.users     .stat-icon { background: #F5F3FF; color: #8B5CF6; }

        .stat-info .stat-num   { font-size: 1.5rem; font-weight: 800; line-height: 1; color: #1A1A2E; }
        .stat-info .stat-label { font-size: 0.72rem; color: #6B7280; font-weight: 500; margin-top: 2px; }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 9px;
            font-size: 0.875rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            line-height: 1;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary   { background: var(--cics-red); color: white; }
        .btn-primary:hover { background: var(--cics-red-dark); color: white; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(192,17,31,0.35); }
        .btn-secondary { background: #F3F4F6; color: #374151; }
        .btn-secondary:hover { background: #E5E7EB; color: #111827; }
        .btn-danger    { background: #FEE2E2; color: #DC2626; }
        .btn-danger:hover { background: #FECACA; color: #B91C1C; }
        .btn-success   { background: #D1FAE5; color: #065F46; }
        .btn-success:hover { background: #A7F3D0; color: #064E3B; }
        .btn-warning   { background: #FFFBEB; color: #92400E; }
        .btn-warning:hover { background: #FDE68A; color: #78350F; }
        .btn-sm { padding: 6px 12px; font-size: 0.78rem; border-radius: 7px; }

        /* ===== FORMS ===== */
        .form-group { margin-bottom: 1.25rem; }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-label .required { color: var(--cics-red); margin-left: 2px; }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #E5E7EB;
            border-radius: 9px;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            color: #1A1A2E;
            background: white;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .form-control:focus { border-color: var(--cics-red); box-shadow: 0 0 0 3px rgba(192,17,31,0.1); }
        .form-control.is-invalid { border-color: #EF4444; }
        textarea.form-control { resize: vertical; min-height: 100px; }

        .invalid-feedback {
            color: #EF4444;
            font-size: 0.8rem;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success { background: #D1FAE5; color: #065F46; border: 1px solid #A7F3D0; }
        .alert-danger  { background: var(--cics-red-pale); color: var(--cics-red-dark); border: 1px solid var(--cics-red-border); }
        .alert-warning { background: #FFFBEB; color: #92400E; border: 1px solid #FDE68A; }
        .alert-info    { background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; }

        /* ===== BADGES ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .badge-pending     { background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; }
        .badge-in_progress { background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; }
        .badge-completed   { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
        .badge-overdue     { background: var(--cics-red-pale); color: var(--cics-red); border: 1px solid var(--cics-red-border); }
        .badge-approved    { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
        .badge-unapproved  { background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; }

        /* ===== TABLE ===== */
        .table-wrapper { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #F9FAFB; }

        th {
            padding: 11px 16px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #6B7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
            border-bottom: 1px solid #E5E7EB;
            white-space: nowrap;
        }

        td {
            padding: 12px 16px;
            font-size: 0.875rem;
            color: #374151;
            border-bottom: 1px solid #F3F4F6;
            vertical-align: middle;
        }

        tbody tr:hover { background: #FAFAFA; }
        tbody tr:last-child td { border-bottom: none; }

        .task-title-cell strong { display: block; font-weight: 600; color: #111827; margin-bottom: 2px; }
        .task-desc-preview {
            font-size: 0.78rem;
            color: #9CA3AF;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 180px;
        }

        /* ===== FILTER BAR ===== */
        .filter-bar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 1.25rem; align-items: center; }
        .filter-bar .form-control { width: auto; flex: 1; min-width: 140px; }
        .filter-bar select.form-control { min-width: 120px; flex: none; }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-title h1 { font-size: 1.4rem; font-weight: 800; color: #1A1A2E; margin: 0 0 4px; }
        .page-title p  { font-size: 0.85rem; color: #6B7280; margin: 0; }

        /* ===== EMPTY STATE ===== */
        .empty-state { text-align: center; padding: 3rem 1.5rem; color: #9CA3AF; }
        .empty-state .empty-icon { font-size: 3rem; margin-bottom: 1rem; opacity: 0.4; }
        .empty-state h3 { font-size: 1.1rem; font-weight: 600; color: #374151; margin-bottom: 8px; }
        .empty-state p  { font-size: 0.875rem; margin-bottom: 1.5rem; }

        /* ===== DUE DATE ===== */
        .due-date { display: flex; align-items: center; gap: 5px; font-size: 0.82rem; }
        .due-date.overdue  { color: var(--cics-red); font-weight: 600; }
        .due-date.due-soon { color: #D97706; font-weight: 600; }
        .due-date.normal   { color: #6B7280; }

        /* ===== DETAIL VIEW ===== */
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem; }
        .detail-item label {
            font-size: 0.75rem; font-weight: 700; color: #9CA3AF;
            text-transform: uppercase; letter-spacing: 0.5px;
            display: block; margin-bottom: 4px;
        }
        .detail-item .value { font-size: 0.9rem; color: #1A1A2E; font-weight: 500; }

        /* ===== PAGINATION ===== */
        .pagination-wrapper { padding: 1rem 1.5rem; border-top: 1px solid #F0F0F5; }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center; padding: 2rem 1rem;
            color: #9CA3AF; font-size: 0.78rem; margin-top: 2rem;
            line-height: 1.8;
        }
        .footer span { color: var(--cics-red); font-weight: 600; }

        /* ===================================================
           RESPONSIVE BREAKPOINTS
        =================================================== */

        /* Tablet: 768px - 1024px */
        @media (max-width: 1024px) {
            .navbar-brand .brand-sub { display: none; }
            .nav-link span { display: none; }
            .nav-link { padding: 8px 10px; }
        }

        /* Mobile: below 768px */
        @media (max-width: 768px) {
            /* Hide desktop nav links on mobile */
            .nav-links { display: none; }

            /* Show hamburger on mobile */
            .hamburger { display: flex; }

            /* Hide username text in nav button on mobile */
            .nav-user-btn .user-name { display: none; }

            .navbar { padding: 0 1rem; }

            .main-wrapper { padding: 1rem; }

            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }

            .stat-card { padding: 0.9rem; gap: 10px; }
            .stat-icon { width: 36px; height: 36px; font-size: 0.9rem; }
            .stat-info .stat-num { font-size: 1.3rem; }

            .page-header { flex-direction: column; align-items: stretch; }
            .page-header .btn { text-align: center; justify-content: center; }

            .page-title h1 { font-size: 1.2rem; }

            .detail-grid { grid-template-columns: 1fr; }

            .filter-bar { flex-direction: column; }
            .filter-bar .form-control,
            .filter-bar select.form-control { width: 100%; min-width: unset; }

            .card-header { flex-direction: column; align-items: flex-start; gap: 8px; }

            /* Stack table action buttons */
            td .btn { padding: 5px 8px; font-size: 0.72rem; }

            .footer { font-size: 0.72rem; }
        }

        /* Small mobile: below 480px */
        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .navbar-brand .brand-title { font-size: 0.82rem; }
            .btn { padding: 8px 14px; font-size: 0.82rem; }
        }
    </style>
</head>
<body>

{{-- ===== NAVBAR ===== --}}
<nav class="navbar">
    <div class="navbar-left">
        {{-- Brand --}}
        <a href="{{ auth()->user()?->isAdmin() ? route('admin.dashboard') : route('tasks.index') }}" class="navbar-brand">
            <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
            <div class="brand-text">
                <div class="brand-title">Student Task Manager</div>
                <div class="brand-sub">College of Information and Computing Sciences</div>
            </div>
        </a>

        {{-- Desktop Nav Links --}}
        @auth
            <div class="nav-links">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.users') }}"
                       class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <span>Manage Users</span>
                        @php
                            $pendingCount = \App\Models\User::where('is_admin', false)->where('is_approved', false)->count();
                        @endphp
                        @if($pendingCount > 0)
                            <span class="nav-badge">{{ $pendingCount }}</span>
                        @endif
                    </a>
                @else
                    <a href="{{ route('tasks.index') }}"
                       class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tasks"></i>
                        <span>My Tasks</span>
                    </a>
                    <a href="{{ route('tasks.create') }}"
                       class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-plus-circle"></i>
                        <span>New Task</span>
                    </a>
                    <a href="{{ route('profile.show') }}"
                       class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-circle"></i>
                        <span>My Profile</span>
                    </a>
                @endif
            </div>
        @endauth
    </div>

    <div class="navbar-right">
        @auth
            {{-- Hamburger (mobile only) --}}
            <button class="hamburger" onclick="toggleDrawer()">
                <i class="fas fa-bars"></i>
            </button>

            {{-- Desktop User Dropdown --}}
            <div class="nav-user-dropdown" id="userDropdown">
                <button class="nav-user-btn" onclick="toggleDropdown()">
                    <div class="avatar {{ auth()->user()->isAdmin() ? 'admin-avatar' : '' }}">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    @if(auth()->user()->isAdmin())
                        <span class="admin-badge">ADMIN</span>
                    @endif
                    <i class="fas fa-chevron-down dropdown-arrow"></i>
                </button>

                <div class="dropdown-menu">
                    <div class="dropdown-header">
                        <div class="d-avatar {{ auth()->user()->isAdmin() ? 'admin-avatar' : '' }}">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="d-name">{{ auth()->user()->name }}</div>
                            <div class="d-email">{{ auth()->user()->email }}</div>
                        </div>
                    </div>

                    <div class="dropdown-divider"></div>

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a href="{{ route('admin.users') }}" class="dropdown-item">
                            <i class="fas fa-users"></i> Manage Users
                        </a>
                    @else
                        <a href="{{ route('profile.show') }}" class="dropdown-item">
                            <i class="fas fa-user-circle"></i> My Profile
                        </a>
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                        <a href="{{ route('tasks.index') }}" class="dropdown-item">
                            <i class="fas fa-tasks"></i> My Tasks
                        </a>
                    @endif

                    <div class="dropdown-divider"></div>

                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="dropdown-item dropdown-logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>

{{-- ===== MOBILE OVERLAY ===== --}}
<div class="mobile-overlay" id="mobileOverlay" onclick="closeDrawer()"></div>

{{-- ===== MOBILE DRAWER ===== --}}
<div class="mobile-drawer" id="mobileDrawer">
    <div class="drawer-header">
        <div class="drawer-brand">
            <div class="logo"><i class="fas fa-graduation-cap"></i></div>
            <div>
                <div class="name">Student Task Manager</div>
                <div class="sub">CICS</div>
            </div>
        </div>
        <button class="drawer-close" onclick="closeDrawer()">
            <i class="fas fa-times"></i>
        </button>
    </div>

    @auth
        <div class="drawer-user">
            <div class="drawer-avatar {{ auth()->user()->isAdmin() ? 'admin' : '' }}">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <div class="drawer-user-name">{{ auth()->user()->name }}</div>
                <div class="drawer-user-email">{{ auth()->user()->email }}</div>
            </div>
        </div>

        <div class="drawer-nav">
            @if(auth()->user()->isAdmin())
                <div class="drawer-section-title">Admin</div>
                <a href="{{ route('admin.dashboard') }}"
                   class="drawer-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   onclick="closeDrawer()">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="{{ route('admin.users') }}"
                   class="drawer-link {{ request()->routeIs('admin.users') ? 'active' : '' }}"
                   onclick="closeDrawer()">
                    <i class="fas fa-users"></i> Manage Users
                    @php $pendingCount = \App\Models\User::where('is_admin', false)->where('is_approved', false)->count(); @endphp
                    @if($pendingCount > 0)
                        <span class="nav-badge" style="margin-left:auto;">{{ $pendingCount }}</span>
                    @endif
                </a>
            @else
                <div class="drawer-section-title">Navigation</div>
                <a href="{{ route('tasks.index') }}"
                   class="drawer-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}"
                   onclick="closeDrawer()">
                    <i class="fas fa-tasks"></i> My Tasks
                </a>
                <a href="{{ route('tasks.create') }}"
                   class="drawer-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}"
                   onclick="closeDrawer()">
                    <i class="fas fa-plus-circle"></i> New Task
                </a>
                <div class="drawer-section-title" style="margin-top:8px;">Account</div>
                <a href="{{ route('profile.show') }}"
                   class="drawer-link {{ request()->routeIs('profile.show') ? 'active' : '' }}"
                   onclick="closeDrawer()">
                    <i class="fas fa-user-circle"></i> My Profile
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="drawer-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}"
                   onclick="closeDrawer()">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            @endif

            <div class="drawer-divider"></div>

            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="drawer-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    @endauth
</div>

{{-- ===== MAIN CONTENT ===== --}}
<div class="main-wrapper">
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if(session('status'))
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            {{ session('status') }}
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            {{ session('info') }}
        </div>
    @endif

    @yield('content')
</div>

<footer class="footer">
    &copy; {{ date('Y') }} <span>CICS</span> — College of Information and Computing Sciences &nbsp;|&nbsp; Student Task Management System
</footer>

<script>
    // ===== DROPDOWN =====
    function toggleDropdown() {
        document.getElementById('userDropdown').classList.toggle('open');
    }

    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('userDropdown');
        if (dropdown && !dropdown.contains(e.target)) {
            dropdown.classList.remove('open');
        }
    });

    // ===== MOBILE DRAWER =====
    function toggleDrawer() {
        document.getElementById('mobileDrawer').classList.toggle('open');
        document.getElementById('mobileOverlay').classList.toggle('open');
        document.body.style.overflow =
            document.getElementById('mobileDrawer').classList.contains('open') ? 'hidden' : '';
    }

    function closeDrawer() {
        document.getElementById('mobileDrawer').classList.remove('open');
        document.getElementById('mobileOverlay').classList.remove('open');
        document.body.style.overflow = '';
    }

    // Close drawer on resize to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) closeDrawer();
    });
</script>

</body>
</html>