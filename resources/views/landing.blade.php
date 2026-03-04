<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CICS Student Task Manager</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --cics-red: #C0111F;
            --cics-red-dark: #9A0D18;
            --cics-red-light: #E8303D;
            --cics-red-pale: #FFF0F1;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            color: #1A1A2E;
            overflow-x: hidden;
        }

        /* ===== NAVBAR ===== */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s;
            background: transparent;
        }

        .nav.scrolled {
            background: rgba(154, 13, 24, 0.97);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(192,17,31,0.3);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: white;
        }

        .nav-brand .logo {
            width: 38px;
            height: 38px;
            background: rgba(255,255,255,0.2);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .nav-brand .brand-name {
            font-size: 0.95rem;
            font-weight: 700;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-nav-outline {
            color: white;
            border: 1.5px solid rgba(255,255,255,0.6);
            padding: 7px 18px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-nav-outline:hover {
            background: rgba(255,255,255,0.15);
            border-color: white;
            color: white;
        }

        .btn-nav-solid {
            background: white;
            color: var(--cics-red);
            padding: 7px 18px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-nav-solid:hover {
            background: #F3F4F6;
            color: var(--cics-red-dark);
            transform: translateY(-1px);
        }

        /* ===== HERO ===== */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #6B0A12 0%, #9A0D18 30%, #C0111F 65%, #E8303D 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 100px 2rem 60px;
            position: relative;
            overflow: hidden;
        }

        /* Decorative circles */
        .hero::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
            top: -200px;
            right: -150px;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
            bottom: -100px;
            left: -100px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 780px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(4px);
        }

        .hero-badge .dot {
            width: 6px;
            height: 6px;
            background: #FFD700;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.3); }
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 900;
            color: white;
            line-height: 1.1;
            margin-bottom: 1.25rem;
            letter-spacing: -1px;
        }

        .hero h1 span {
            color: #FFD700;
        }

        .hero p {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.85);
            line-height: 1.7;
            margin-bottom: 2.5rem;
            max-width: 580px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            background: white;
            color: var(--cics-red);
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .btn-hero-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.25);
            color: var(--cics-red-dark);
        }

        .btn-hero-outline {
            background: transparent;
            color: white;
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            border: 2px solid rgba(255,255,255,0.6);
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-hero-outline:hover {
            background: rgba(255,255,255,0.12);
            border-color: white;
            color: white;
            transform: translateY(-2px);
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            justify-content: center;
            margin-top: 3.5rem;
            padding-top: 2.5rem;
            border-top: 1px solid rgba(255,255,255,0.15);
            flex-wrap: wrap;
        }

        .hero-stat .num {
            font-size: 1.8rem;
            font-weight: 900;
            color: white;
            line-height: 1;
        }

        .hero-stat .label {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.65);
            margin-top: 4px;
            font-weight: 500;
        }

        /* ===== FEATURES SECTION ===== */
        .section {
            padding: 80px 2rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3.5rem;
        }

        .section-tag {
            display: inline-block;
            background: var(--cics-red-pale);
            color: var(--cics-red);
            padding: 5px 14px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-header h2 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1A1A2E;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .section-header p {
            font-size: 0.95rem;
            color: #6B7280;
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.7;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            max-width: 1100px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 16px rgba(0,0,0,0.04);
            border: 1.5px solid #F0F0F5;
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border-color: var(--cics-red-pale);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 1.25rem;
        }

        .icon-red    { background: var(--cics-red-pale); color: var(--cics-red); }
        .icon-blue   { background: #EFF6FF; color: #2563EB; }
        .icon-green  { background: #ECFDF5; color: #059669; }
        .icon-yellow { background: #FFFBEB; color: #D97706; }
        .icon-purple { background: #F5F3FF; color: #7C3AED; }
        .icon-indigo { background: #EEF2FF; color: #4F46E5; }

        .feature-card h3 {
            font-size: 1rem;
            font-weight: 700;
            color: #1A1A2E;
            margin-bottom: 8px;
        }

        .feature-card p {
            font-size: 0.875rem;
            color: #6B7280;
            line-height: 1.65;
        }

        /* ===== HOW IT WORKS ===== */
        .how-section {
            background: #F9FAFB;
            padding: 80px 2rem;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
        }

        .step-card {
            text-align: center;
            padding: 1.5rem;
        }

        .step-num {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, var(--cics-red-dark), var(--cics-red));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: 900;
            margin: 0 auto 1rem;
            box-shadow: 0 4px 14px rgba(192,17,31,0.35);
        }

        .step-card h3 {
            font-size: 0.95rem;
            font-weight: 700;
            color: #1A1A2E;
            margin-bottom: 8px;
        }

        .step-card p {
            font-size: 0.82rem;
            color: #6B7280;
            line-height: 1.6;
        }

        /* ===== CTA SECTION ===== */
        .cta-section {
            background: linear-gradient(135deg, #6B0A12, #9A0D18, #C0111F);
            padding: 80px 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
            top: -200px;
            right: -100px;
        }

        .cta-section h2 {
            font-size: 2.2rem;
            font-weight: 900;
            color: white;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .cta-section p {
            font-size: 0.95rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .cta-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        /* ===== FOOTER ===== */
        .footer {
            background: #1A1A2E;
            padding: 3rem 2rem 2rem;
        }

        .footer-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 2rem;
            flex-wrap: wrap;
            max-width: 1100px;
            margin: 0 auto 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .footer-brand .logo-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .footer-brand .logo-icon {
            width: 36px;
            height: 36px;
            background: var(--cics-red);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .footer-brand .name {
            font-size: 0.95rem;
            font-weight: 700;
            color: white;
        }

        .footer-brand p {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.45);
            line-height: 1.6;
            max-width: 260px;
        }

        .footer-links h4 {
            font-size: 0.78rem;
            font-weight: 700;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .footer-links a {
            display: block;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            margin-bottom: 8px;
            transition: color 0.2s;
        }

        .footer-links a:hover { color: white; }

        .footer-bottom {
            text-align: center;
            font-size: 0.78rem;
            color: rgba(255,255,255,0.35);
            max-width: 1100px;
            margin: 0 auto;
        }

        .footer-bottom span { color: var(--cics-red); font-weight: 600; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.2rem; }
            .hero p { font-size: 0.95rem; }
            .section-header h2 { font-size: 1.6rem; }
            .cta-section h2 { font-size: 1.6rem; }
            .hero-stats { gap: 24px; }
            .nav { padding: 0 1rem; }
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="nav" id="navbar">
    <a href="{{ route('landing') }}" class="nav-brand">
        <div class="logo"><i class="fas fa-graduation-cap"></i></div>
        <span class="brand-name">CICS Task Manager</span>
    </a>
    <div class="nav-actions">
        <a href="{{ route('login') }}" class="btn-nav-outline">
            <i class="fas fa-sign-in-alt"></i> Log In
        </a>
        <a href="{{ route('register') }}" class="btn-nav-solid">
            <i class="fas fa-user-plus"></i> Register
        </a>
    </div>
</nav>

{{-- HERO --}}
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge">
            <span class="dot"></span>
            College of Information and Computing Sciences
        </div>

        <h1>
            Manage Your<br>
            <span>Student Tasks</span><br>
            Smarter
        </h1>

        <p>
            A modern task management system built exclusively for CICS students.
            Stay organized, meet your deadlines, and never miss an assignment again.
        </p>

        <div class="hero-buttons">
            <a href="{{ route('register') }}" class="btn-hero-primary">
                <i class="fas fa-user-plus"></i> Get Started Free
            </a>
            <a href="{{ route('login') }}" class="btn-hero-outline">
                <i class="fas fa-sign-in-alt"></i> Log In
            </a>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <div class="num">100%</div>
                <div class="label">Free for Students</div>
            </div>
            <div class="hero-stat">
                <div class="num">3</div>
                <div class="label">Priority Levels</div>
            </div>
            <div class="hero-stat">
                <div class="num">24/7</div>
                <div class="label">Access Anywhere</div>
            </div>
            <div class="hero-stat">
                <div class="num">Email</div>
                <div class="label">Deadline Reminders</div>
            </div>
        </div>
    </div>
</section>

{{-- FEATURES --}}
<section class="section" style="background:white;">
    <div class="section-header">
        <div class="section-tag">Features</div>
        <h2>Everything You Need to Stay on Track</h2>
        <p>Powerful tools designed specifically for CICS students to manage their academic workload.</p>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon icon-red">
                <i class="fas fa-tasks"></i>
            </div>
            <h3>Task Management</h3>
            <p>Create, edit, and delete tasks with ease. Add titles, descriptions, due dates, and track completion status in one place.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon icon-yellow">
                <i class="fas fa-flag"></i>
            </div>
            <h3>Priority Levels</h3>
            <p>Set Low, Medium, or High priority on every task so you always know what needs attention first.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon icon-blue">
                <i class="fas fa-bell"></i>
            </div>
            <h3>Email Reminders</h3>
            <p>Automatic email notifications remind you of upcoming deadlines and overdue tasks so nothing slips through.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon icon-green">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h3>Secure Access</h3>
            <p>Your account requires admin approval before login. Only verified CICS students can access the system.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon icon-purple">
                <i class="fas fa-chart-bar"></i>
            </div>
            <h3>Progress Tracking</h3>
            <p>View your task stats at a glance — pending, in progress, completed, and overdue tasks all in one dashboard.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon icon-indigo">
                <i class="fas fa-search"></i>
            </div>
            <h3>Search & Filter</h3>
            <p>Quickly find any task by title or filter by status and priority to focus on what matters most right now.</p>
        </div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="how-section">
    <div class="section-header">
        <div class="section-tag">How It Works</div>
        <h2>Up and Running in Minutes</h2>
        <p>Getting started is simple. Follow these steps to start managing your tasks today.</p>
    </div>

    <div class="steps-grid">
        <div class="step-card">
            <div class="step-num">1</div>
            <h3>Register Your Account</h3>
            <p>Sign up with your name, student number, and email address in under a minute.</p>
        </div>
        <div class="step-card">
            <div class="step-num">2</div>
            <h3>Wait for Approval</h3>
            <p>An administrator reviews and approves your account. You'll get an email when you're approved.</p>
        </div>
        <div class="step-card">
            <div class="step-num">3</div>
            <h3>Create Your Tasks</h3>
            <p>Add your assignments and projects with due dates, priority levels, and descriptions.</p>
        </div>
        <div class="step-card">
            <div class="step-num">4</div>
            <h3>Stay on Track</h3>
            <p>Update task status as you progress and receive email reminders before deadlines.</p>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta-section">
    <h2>Ready to Get Organized?</h2>
    <p>Join your fellow CICS students and start managing your tasks smarter today.</p>
    <div class="cta-buttons">
        <a href="{{ route('register') }}" class="btn-hero-primary">
            <i class="fas fa-user-plus"></i> Create Free Account
        </a>
        <a href="{{ route('login') }}" class="btn-hero-outline">
            <i class="fas fa-sign-in-alt"></i> Log In
        </a>
    </div>
</section>

{{-- FOOTER --}}
<footer class="footer">
    <div class="footer-top">
        <div class="footer-brand">
            <div class="logo-wrap">
                <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
                <span class="name">CICS Student Task Manager</span>
            </div>
            <p>A task management system built for the College of Information and Computing Sciences students.</p>
        </div>

        <div class="footer-links">
            <h4>Quick Links</h4>
            <a href="{{ route('landing') }}"><i class="fas fa-home" style="width:14px;"></i> Home</a>
            <a href="{{ route('login') }}"><i class="fas fa-sign-in-alt" style="width:14px;"></i> Log In</a>
            <a href="{{ route('register') }}"><i class="fas fa-user-plus" style="width:14px;"></i> Register</a>
        </div>

        <div class="footer-links">
            <h4>Features</h4>
            <a href="#"><i class="fas fa-tasks" style="width:14px;"></i> Task Management</a>
            <a href="#"><i class="fas fa-flag" style="width:14px;"></i> Priority Levels</a>
            <a href="#"><i class="fas fa-bell" style="width:14px;"></i> Email Reminders</a>
        </div>
    </div>

    <div class="footer-bottom">
        &copy; {{ date('Y') }} <span>CICS</span> — College of Information and Computing Sciences &nbsp;|&nbsp; Student Task Management System
    </div>
</footer>

<script>
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Animate elements on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.feature-card, .step-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });
</script>

</body>
</html>