<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Deadline Reminder</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #F4F5F7; color: #1A1A2E; }
        .wrapper { max-width: 600px; margin: 40px auto; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #9A0D18, #C0111F, #E8303D); padding: 40px 40px 32px; text-align: center; }
        .header-icon { width: 70px; height: 70px; background: rgba(255,255,255,0.2); border-radius: 50%; display: inline-block; line-height: 70px; margin-bottom: 16px; font-size: 2rem; border: 3px solid rgba(255,255,255,0.4); }
        .header h1 { color: white; font-size: 1.5rem; font-weight: 800; margin-bottom: 4px; }
        .header p { color: rgba(255,255,255,0.8); font-size: 0.82rem; }
        .body { padding: 36px 40px; }
        .greeting { font-size: 1.1rem; font-weight: 700; color: #1A1A2E; margin-bottom: 12px; }
        .text { font-size: 0.9rem; color: #4B5563; line-height: 1.7; margin-bottom: 16px; }
        .warning-banner { background: #FFFBEB; border: 1.5px solid #FDE68A; border-radius: 12px; padding: 16px 20px; margin: 20px 0; }
        .warning-text { font-size: 0.875rem; color: #92400E; line-height: 1.5; }
        .warning-text strong { color: #78350F; }
        .section-title { font-size: 0.82rem; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px; }
        .task-item { background: #F9FAFB; border: 1.5px solid #E5E7EB; border-radius: 10px; padding: 16px 18px; margin-bottom: 12px; }
        .task-item.overdue { background: #FFF0F1; border-color: #F5C6C9; border-left: 4px solid #C0111F; }
        .task-item.duesoon { background: #FFFBEB; border-color: #FDE68A; border-left: 4px solid #D97706; }
        .task-name { font-size: 0.95rem; font-weight: 700; color: #1A1A2E; margin-bottom: 8px; }
        .task-desc { font-size: 0.82rem; color: #6B7280; margin-bottom: 10px; line-height: 1.4; }
        .task-meta { font-size: 0.78rem; color: #6B7280; }
        .task-meta span { display: inline-block; margin-right: 12px; font-weight: 600; }
        .task-meta .overdue-label { color: #C0111F; }
        .task-meta .duesoon-label { color: #D97706; }
        .task-meta .priority-high   { color: #DC2626; }
        .task-meta .priority-medium { color: #D97706; }
        .task-meta .priority-low    { color: #059669; }
        .btn-container { text-align: center; margin: 28px 0 16px; }
        .btn { display: inline-block; background: #C0111F; color: white; text-decoration: none; padding: 14px 36px; border-radius: 10px; font-size: 0.95rem; font-weight: 700; }
        .footer { background: #F9FAFB; padding: 24px 40px; text-align: center; border-top: 1px solid #E5E7EB; }
        .footer p { font-size: 0.78rem; color: #9CA3AF; line-height: 1.6; }
        .footer strong { color: #C0111F; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <div class="header-icon">&#9200;</div>
            <h1>Task Deadline Reminder</h1>
            <p>College of Information and Computing Sciences</p>
        </div>

        <div class="body">
            <p class="greeting">Hello, {{ $user->name }}!</p>
            <p class="text">
                This is a friendly reminder that you have
                <strong>{{ $tasks->count() }} task(s)</strong> that are
                due within the next 2 days or are already overdue.
                Please take action as soon as possible!
            </p>

            <div class="warning-banner">
                <div class="warning-text">
                    <strong>Action Required!</strong> The following tasks need your immediate attention.
                    Make sure to complete or update them before their deadlines.
                </div>
            </div>

            <p class="section-title">Tasks Requiring Attention ({{ $tasks->count() }})</p>

            @foreach($tasks as $task)
                @php
                    $isOverdue = $task->due_date->isPast() && $task->status !== 'completed';
                @endphp
                <div class="task-item {{ $isOverdue ? 'overdue' : 'duesoon' }}">
                    <div class="task-name">{{ $task->title }}</div>
                    @if($task->description)
                        <div class="task-desc">{{ Str::limit($task->description, 100) }}</div>
                    @endif
                    <div class="task-meta">
                        <span class="{{ $isOverdue ? 'overdue-label' : 'duesoon-label' }}">
                            {{ $isOverdue ? 'OVERDUE' : 'Due Soon' }}: {{ $task->due_date->format('M d, Y') }}
                        </span>
                        <span class="priority-{{ $task->priority }}">
                            Priority: {{ ucfirst($task->priority) }}
                        </span>
                        <span>
                            Status: {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </div>
                </div>
            @endforeach

            <div class="btn-container">
                <a href="{{ url('/tasks') }}" class="btn">View My Tasks</a>
            </div>

            <p class="text" style="text-align:center;font-size:0.82rem;color:#9CA3AF;">
                You received this reminder because you have tasks due soon in your CICS Student Task Manager account.
            </p>
        </div>

        <div class="footer">
            <p>
                Automated reminder from <strong>CICS Student Task Manager</strong>.<br>
                College of Information and Computing Sciences &copy; {{ date('Y') }}
            </p>
        </div>
    </div>
</body>
</html>