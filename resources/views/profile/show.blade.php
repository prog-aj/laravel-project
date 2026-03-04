@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fas fa-user-circle" style="color:var(--cics-red);margin-right:8px;"></i>My Profile</h1>
        <p>View your account information and task summary</p>
    </div>
    <a href="{{ route('profile.edit') }}" class="btn btn-primary">
        <i class="fas fa-edit"></i> Edit Profile
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.5rem;align-items:start;">

    {{-- LEFT: Profile Card --}}
    <div>
        <div class="card">
            <div style="background:linear-gradient(135deg,var(--cics-red-dark),var(--cics-red));padding:2rem;text-align:center;">
                <div style="width:80px;height:80px;background:rgba(255,255,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:2rem;color:white;font-weight:800;border:3px solid rgba(255,255,255,0.4);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h2 style="color:white;font-size:1.1rem;font-weight:700;margin:0 0 4px;">{{ $user->name }}</h2>
                <p style="color:rgba(255,255,255,0.75);font-size:0.8rem;margin:0;">{{ $user->email }}</p>
                <div style="margin-top:10px;">
                    <span style="background:rgba(255,255,255,0.2);color:white;padding:3px 12px;border-radius:20px;font-size:0.72rem;font-weight:600;">
                        <i class="fas fa-id-card"></i> {{ $user->student_number ?? 'No Student Number' }}
                    </span>
                </div>
            </div>

            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #F0F0F5;">
                        <span style="font-size:0.8rem;color:#6B7280;font-weight:500;"><i class="fas fa-user" style="width:16px;"></i> Full Name</span>
                        <span style="font-size:0.85rem;font-weight:600;color:#1A1A2E;">{{ $user->name }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #F0F0F5;">
                        <span style="font-size:0.8rem;color:#6B7280;font-weight:500;"><i class="fas fa-id-badge" style="width:16px;"></i> Student No.</span>
                        <span style="font-size:0.85rem;font-weight:600;color:#1A1A2E;font-family:monospace;">{{ $user->student_number ?? '—' }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #F0F0F5;">
                        <span style="font-size:0.8rem;color:#6B7280;font-weight:500;"><i class="fas fa-envelope" style="width:16px;"></i> Email</span>
                        <span style="font-size:0.82rem;font-weight:600;color:#1A1A2E;">{{ $user->email }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #F0F0F5;">
                        <span style="font-size:0.8rem;color:#6B7280;font-weight:500;"><i class="fas fa-check-circle" style="width:16px;"></i> Status</span>
                        <span class="badge badge-approved"><i class="fas fa-check"></i> Approved</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;">
                        <span style="font-size:0.8rem;color:#6B7280;font-weight:500;"><i class="fas fa-calendar" style="width:16px;"></i> Joined</span>
                        <span style="font-size:0.82rem;font-weight:600;color:#1A1A2E;">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                </div>

                <div style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid #F0F0F5;display:flex;flex-direction:column;gap:8px;">
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary" style="width:100%;justify-content:center;">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                    <a href="{{ route('tasks.create') }}" class="btn btn-secondary" style="width:100%;justify-content:center;">
                        <i class="fas fa-plus"></i> New Task
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT: Stats + Recent Tasks --}}
    <div style="display:flex;flex-direction:column;gap:1.5rem;">

        {{-- Task Stats --}}
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;">
            <div class="stat-card total">
                <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
                <div class="stat-info">
                    <div class="stat-num">{{ $stats['total'] }}</div>
                    <div class="stat-label">Total Tasks</div>
                </div>
            </div>
            <div class="stat-card pending">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <div class="stat-num">{{ $stats['pending'] }}</div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>
            <div class="stat-card progress">
                <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                <div class="stat-info">
                    <div class="stat-num">{{ $stats['in_progress'] }}</div>
                    <div class="stat-label">In Progress</div>
                </div>
            </div>
            <div class="stat-card completed">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <div class="stat-num">{{ $stats['completed'] }}</div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
            <div class="stat-card overdue">
                <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="stat-info">
                    <div class="stat-num">{{ $stats['overdue'] }}</div>
                    <div class="stat-label">Overdue</div>
                </div>
            </div>
            <div class="stat-card" style="border-color:#DC2626;">
                <div class="stat-icon" style="background:#FEE2E2;color:#DC2626;"><i class="fas fa-fire"></i></div>
                <div class="stat-info">
                    <div class="stat-num">{{ $stats['high'] }}</div>
                    <div class="stat-label">High Priority</div>
                </div>
            </div>
        </div>

        {{-- Recent Tasks --}}
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-tasks" style="color:var(--cics-red);"></i> Recent Tasks</h2>
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">View All</a>
            </div>
            @php
                $recentTasks = $user->tasks()->latest()->take(5)->get();
            @endphp
            @if($recentTasks->count())
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Priority</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTasks as $task)
                                <tr>
                                    <td>
                                        <a href="{{ route('tasks.show', $task) }}" style="font-weight:600;color:#1A1A2E;text-decoration:none;font-size:0.875rem;{{ $task->status === 'completed' ? 'text-decoration:line-through;color:#9CA3AF;' : '' }}">
                                            {{ $task->title }}
                                        </a>
                                    </td>
                                    <td>
                                        <span style="font-size:0.78rem;font-weight:600;color:{{ $task->priorityColor() }};">
                                            <i class="{{ $task->priorityIcon() }}" style="font-size:0.68rem;"></i>
                                            {{ ucfirst($task->priority) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span style="font-size:0.8rem;color:{{ $task->isOverdue() ? 'var(--cics-red)' : '#6B7280' }};font-weight:{{ $task->isOverdue() ? '600' : '400' }};">
                                            {{ $task->due_date->format('M d, Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($task->status === 'pending')
                                            <span class="badge badge-pending"><i class="fas fa-clock"></i> Pending</span>
                                        @elseif($task->status === 'in_progress')
                                            <span class="badge badge-in_progress"><i class="fas fa-spinner"></i> In Progress</span>
                                        @else
                                            <span class="badge badge-completed"><i class="fas fa-check"></i> Completed</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state" style="padding:2rem;">
                    <div class="empty-icon" style="font-size:2rem;"><i class="fas fa-tasks"></i></div>
                    <p style="margin:0;font-size:0.875rem;">No tasks yet.</p>
                </div>
            @endif
        </div>

    </div>
</div>

@endsection