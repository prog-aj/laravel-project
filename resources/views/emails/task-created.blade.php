<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Task Created</title>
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
        .task-box { background: #F9FAFB; border: 1.5px solid #E5E7EB; border-radius: 12px; padding: 20px 24px; margin: 24px 0; }
        .task-box h3 { font-size: 0.82rem; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px; }
        .task-title { font-size: 1.1rem; font-weight: 800; color: #1A1A2E; margin-bottom: 8px; }
        .task-desc { font-size: 0.875rem; color: #4B5563; line-height: 1.6; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid #E5E7EB; }
        .task-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .meta-item .meta-label { font-size: 0.72rem; font-weight: 700; color: #9CA3AF; text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 3px; }
        .meta-item .meta-value { font-size: 0.875rem; font-weight: 600; color: #1A1A2E; }
        .priority-high   { color: #DC2626; }
        .priority-medium { color: #D97706; }
        .priority-low    { color: #059669; }
        .due-box { background: #FFF0F1; border: 1px solid #F5C6C9; border-radius: 10px; padding: 14px 18px; margin: 16px 0; display: flex; gap: 10px; align-items: center; font-size: 0.875rem; color: #9A0D18; }
        .footer { background: #F9FAFB; padding: 24px 40px; text-align: center; border-top: 1px solid #E5E7EB; }
        .footer p { font-size: 0.78rem; color: #9CA3AF; line-height: 1.6; }
        .footer strong { color: #C0111F; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <div class="logo">📋</div>
            <h1>New Task Created</h1>
            <p>College of Information and Computing Sciences</p>
        </div>

        <div class="body">
            <p class="greeting">Hello, {{ $user->name }}! ✅</p>
            <p class="text">
                A new task has been added to your <strong>CICS Student Task Manager</strong> account.
                Here are the details of your new task:
            </p>

            <div class="task-box">
                <h3>📌 Task Details</h3>
                <div class="task-title">{{ $task->title }}</div>

                @if($task->description)
                    <div class="task-desc">{{ $task->description }}</div>
                @endif

                <div class="task-meta">
                    <div class="meta-item">
                        <div class="meta-label">Due Date: </div>
                        <div class="meta-value">{{ $task->due_date->format('F d, Y') }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Status: </div>
                        <div class="meta-value">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Priority: </div>
                        <div class="meta-value priority-{{ $task->priority }}">
                            @if($task->priority === 'high') 🔴 High
                            @elseif($task->priority === 'medium') 🟡 Medium
                            @else 🟢 Low
                            @endif
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Created: </div>
                        <div class="meta-value">{{ $task->created_at->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>

            <div class="due-box">
                📅 <span>This task is due on <strong>{{ $task->due_date->format('F d, Y') }}</strong>
                ({{ $task->due_date->diffForHumans() }}). Make sure to complete it on time!</span>
            </div>

            <p class="text">
                Log in to your account to view, edit, or update the status of this task anytime.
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