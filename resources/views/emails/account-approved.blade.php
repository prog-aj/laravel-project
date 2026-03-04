<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Approved</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #F4F5F7; color: #1A1A2E; }
        .wrapper { max-width: 600px; margin: 40px auto; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #9A0D18, #C0111F, #E8303D); padding: 40px 40px 32px; text-align: center; }
        .header .logo { width: 70px; height: 70px; background: rgba(255,255,255,0.2); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px; font-size: 2rem; border: 3px solid rgba(255,255,255,0.4); }
        .header h1 { color: white; font-size: 1.5rem; font-weight: 800; margin-bottom: 4px; }
        .header p { color: rgba(255,255,255,0.8); font-size: 0.82rem; }
        .body { padding: 36px 40px; }
        .greeting { font-size: 1.15rem; font-weight: 700; color: #1A1A2E; margin-bottom: 12px; }
        .text { font-size: 0.9rem; color: #4B5563; line-height: 1.7; margin-bottom: 16px; }
        .success-banner {
            background: linear-gradient(135deg, #ECFDF5, #D1FAE5);
            border: 1.5px solid #A7F3D0;
            border-radius: 12px;
            padding: 20px 24px;
            margin: 24px 0;
            text-align: center;
        }
        .success-banner .check { font-size: 2.5rem; margin-bottom: 8px; }
        .success-banner h2 { font-size: 1.1rem; font-weight: 800; color: #065F46; margin-bottom: 4px; }
        .success-banner p { font-size: 0.85rem; color: #047857; }
        .info-box { background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 12px; padding: 20px 24px; margin: 20px 0; }
        .info-box h3 { font-size: 0.82rem; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; }
        .info-row { display: flex; justify-content: space-between; padding: 7px 0; border-bottom: 1px solid #E5E7EB; font-size: 0.875rem; }
        .info-row:last-child { border-bottom: none; }
        .info-row .label { color: #6B7280; font-weight: 500; }
        .info-row .value { color: #1A1A2E; font-weight: 600; }
        .steps-box { margin: 24px 0; }
        .steps-box h3 { font-size: 0.82rem; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px; }
        .step { display: flex; gap: 14px; align-items: flex-start; margin-bottom: 14px; }
        .step-num { width: 28px; height: 28px; background: #C0111F; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.78rem; font-weight: 800; flex-shrink: 0; margin-top: 1px; }
        .step-text { font-size: 0.875rem; color: #4B5563; line-height: 1.5; }
        .step-text strong { color: #1A1A2E; }
        .btn-container { text-align: center; margin: 28px 0 16px; }
        .btn { display: inline-block; background: linear-gradient(135deg, #9A0D18, #C0111F); color: white; text-decoration: none; padding: 14px 36px; border-radius: 10px; font-size: 0.95rem; font-weight: 700; letter-spacing: 0.3px; }
        .footer { background: #F9FAFB; padding: 24px 40px; text-align: center; border-top: 1px solid #E5E7EB; }
        .footer p { font-size: 0.78rem; color: #9CA3AF; line-height: 1.6; }
        .footer strong { color: #C0111F; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <div class="logo">🎓</div>
            <h1>Account Approved!</h1>
            <p>College of Information and Computing Sciences</p>
        </div>

        <div class="body">
            <p class="greeting">Congratulations, {{ $user->name }}! 🎉</p>
            <p class="text">
                Great news! Your account for the <strong>CICS Student Task Management System</strong>
                has been reviewed and <strong>approved by an administrator</strong>.
                You can now log in and start managing your tasks.
            </p>

            <div class="success-banner">
                <div class="check">✅</div>
                <h2>Your Account is Now Active</h2>
                <p>You have full access to the Student Task Manager</p>
            </div>

            <div class="info-box">
                <h3>📋 Your Account Details</h3>
                <div class="info-row">
                    <span class="label">Full Name: </span>
                    <span class="value">{{ $user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Student Number: </span>
                    <span class="value">{{ $user->student_number ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Email Address: </span>
                    <span class="value">{{ $user->email }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Approved On: </span>
                    <span class="value">{{ now()->format('F d, Y') }}</span>
                </div>
            </div>

            <div class="steps-box">
                <h3>🚀 Getting Started</h3>
                <div class="step">
                    <div class="step-num">1</div>
                    <div class="step-text"><strong>Log in</strong> using your registered email and password.</div>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <div class="step-text"><strong>Create your first task</strong> by clicking "New Task" in the navigation bar.</div>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <div class="step-text"><strong>Set priorities and due dates</strong> to stay organized with your assignments.</div>
                </div>
                <div class="step">
                    <div class="step-num">4</div>
                    <div class="step-text"><strong>Track your progress</strong> by updating task status as you complete them.</div>
                </div>
            </div>

            <div class="btn-container">
                <a href="{{ url('/login') }}" class="btn">🔐 Log In to Your Account</a>
            </div>

            <p class="text" style="text-align:center;font-size:0.82rem;color:#9CA3AF;">
                If you have any issues logging in, please contact your department administrator.
            </p>
        </div>

        <div class="footer">
            <p>
                This is an automated message from <strong>CICS Student Task Manager</strong>.<br>
                College of Information and Computing Sciences &copy; {{ date('Y') }}
            </p>
        </div>
    </div>
</body>
</html>