<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to CICS Student Task Manager</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #F4F5F7; color: #1A1A2E; }
        .wrapper { max-width: 600px; margin: 40px auto; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #9A0D18, #C0111F, #E8303D); padding: 40px 40px 32px; text-align: center; }
        .header .logo { width: 64px; height: 64px; background: rgba(255,255,255,0.2); border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px; font-size: 1.8rem; }
        .header h1 { color: white; font-size: 1.4rem; font-weight: 800; margin-bottom: 4px; }
        .header p { color: rgba(255,255,255,0.8); font-size: 0.82rem; }
        .body { padding: 36px 40px; }
        .greeting { font-size: 1.1rem; font-weight: 700; color: #1A1A2E; margin-bottom: 12px; }
        .text { font-size: 0.9rem; color: #4B5563; line-height: 1.7; margin-bottom: 16px; }
        .info-box { background: #FFF0F1; border: 1px solid #F5C6C9; border-radius: 12px; padding: 20px 24px; margin: 24px 0; }
        .info-box h3 { font-size: 0.82rem; font-weight: 700; color: #9A0D18; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; }
        .info-row { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #F5C6C9; font-size: 0.875rem; }
        .info-row:last-child { border-bottom: none; }
        .info-row .label { color: #6B7280; font-weight: 500; }
        .info-row .value { color: #1A1A2E; font-weight: 600; }
        .status-box { background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 12px; padding: 16px 20px; margin: 20px 0; display: flex; gap: 12px; align-items: flex-start; }
        .status-icon { font-size: 1.4rem; }
        .status-text { font-size: 0.875rem; color: #92400E; line-height: 1.6; }
        .status-text strong { color: #78350F; }
        .footer { background: #F9FAFB; padding: 24px 40px; text-align: center; border-top: 1px solid #E5E7EB; }
        .footer p { font-size: 0.78rem; color: #9CA3AF; line-height: 1.6; }
        .footer strong { color: #C0111F; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <div class="logo">🎓</div>
            <h1>Student Task Manager</h1>
            <p>College of Information and Computing Sciences</p>
        </div>

        <div class="body">
            <p class="greeting">Hello, {{ $user->name }}! 👋</p>
            <p class="text">
                Thank you for registering at the <strong>CICS Student Task Management System</strong>.
                Your account has been successfully created and is now awaiting administrator approval.
            </p>

            <div class="info-box">
                <h3>📋 Your Account Details</h3>
                <div class="info-row">
                    <span class="label">Full Name</span>
                    <span class="value">{{ $user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Student Number</span>
                    <span class="value">{{ $user->student_number ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Email Address</span>
                    <span class="value">{{ $user->email }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Registration Date</span>
                    <span class="value">{{ $user->created_at->format('F d, Y') }}</span>
                </div>
            </div>

            <div class="status-box">
                <div class="status-icon">⏳</div>
                <div class="status-text">
                    <strong>Your account is pending approval.</strong><br>
                    An administrator will review your registration and approve your account.
                    You will be able to log in once your account has been approved.
                </div>
            </div>

            <p class="text">
                Once approved, you can log in and start managing your tasks and assignments.
                If you have any questions, please contact your department administrator.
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