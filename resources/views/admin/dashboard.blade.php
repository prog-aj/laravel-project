@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fas fa-tachometer-alt" style="color:var(--cics-red);margin-right:8px;"></i>Admin Dashboard</h1>
        <p>Overview of students and task statistics</p>
    </div>
    <a href="{{ route('admin.users') }}" class="btn btn-primary">
        <i class="fas fa-users"></i> Manage Users
    </a>
</div>

{{-- User Stats --}}
<div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
    <div class="stat-card users">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-num">{{ $stats['total_users'] }}</div>
            <div class="stat-label">Total Students</div>
        </div>
    </div>
    <div class="stat-card pending">
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
            <div class="stat-num">{{ $stats['pending_users'] }}</div>
            <div class="stat-label">Pending Approval</div>
        </div>
    </div>
    <div class="stat-card approved">
        <div class="stat-icon"><i class="fas fa-user-check"></i></div>
        <div class="stat-info">
            <div class="stat-num">{{ $stats['approved_users'] }}</div>
            <div class="stat-label">Approved Students</div>
        </div>
    </div>
    <div class="stat-card total">
        <div class="stat-icon"><i class="fas fa-tasks"></i></div>
        <div class="stat-info">
            <div class="stat-num">{{ $stats['total_tasks'] }}</div>
            <div class="stat-label">Total Tasks</div>
        </div>
    </div>
    <div class="stat-card completed">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <div class="stat-num">{{ $stats['completed'] }}</div>
            <div class="stat-label">Completed Tasks</div>
        </div>
    </div>
    <div class="stat-card overdue">
        <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="stat-info">
            <div class="stat-num">{{ $stats['overdue'] }}</div>
            <div class="stat-label">Overdue Tasks</div>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">

    {{-- Task Status Doughnut --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-pie" style="color:var(--cics-red);"></i> Task Status Overview</h2>
        </div>
        <div class="card-body" style="display:flex;align-items:center;justify-content:center;flex-direction:column;gap:1rem;">
            <div style="position:relative;width:220px;height:220px;">
                <canvas id="taskStatusChart"></canvas>
                <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                    <div style="font-size:1.8rem;font-weight:800;color:#1A1A2E;">{{ $stats['total_tasks'] }}</div>
                    <div style="font-size:0.72rem;color:#9CA3AF;font-weight:500;">Total Tasks</div>
                </div>
            </div>
            <div style="display:flex;gap:16px;flex-wrap:wrap;justify-content:center;">
                <div style="display:flex;align-items:center;gap:6px;font-size:0.78rem;color:#6B7280;">
                    <span style="width:10px;height:10px;background:#F59E0B;border-radius:50%;display:inline-block;"></span> Pending ({{ $stats['pending_tasks'] }})
                </div>
                <div style="display:flex;align-items:center;gap:6px;font-size:0.78rem;color:#6B7280;">
                    <span style="width:10px;height:10px;background:#3B82F6;border-radius:50%;display:inline-block;"></span> In Progress ({{ $stats['in_progress'] }})
                </div>
                <div style="display:flex;align-items:center;gap:6px;font-size:0.78rem;color:#6B7280;">
                    <span style="width:10px;height:10px;background:#10B981;border-radius:50%;display:inline-block;"></span> Completed ({{ $stats['completed'] }})
                </div>
                <div style="display:flex;align-items:center;gap:6px;font-size:0.78rem;color:#6B7280;">
                    <span style="width:10px;height:10px;background:#C0111F;border-radius:50%;display:inline-block;"></span> Overdue ({{ $stats['overdue'] }})
                </div>
            </div>
        </div>
    </div>

    {{-- User Status Bar --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-bar" style="color:var(--cics-red);"></i> Student Account Status</h2>
        </div>
        <div class="card-body" style="display:flex;align-items:center;justify-content:center;">
            <canvas id="userStatusChart" style="max-height:240px;"></canvas>
        </div>
    </div>

</div>

{{-- Second Charts Row --}}
<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">

    {{-- Tasks Per Student Bar --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-bar" style="color:var(--cics-red);"></i> Tasks Per Student</h2>
        </div>
        <div class="card-body">
            <canvas id="tasksPerStudentChart" style="max-height:260px;"></canvas>
        </div>
    </div>

    {{-- Priority Breakdown --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-pie" style="color:var(--cics-red);"></i> Task Priority</h2>
        </div>
        <div class="card-body" style="display:flex;align-items:center;justify-content:center;flex-direction:column;gap:1rem;">
            <div style="position:relative;width:180px;height:180px;">
                <canvas id="priorityChart"></canvas>
            </div>
            <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;">
                <div style="display:flex;align-items:center;gap:6px;font-size:0.78rem;color:#6B7280;">
                    <span style="width:10px;height:10px;background:#DC2626;border-radius:50%;display:inline-block;"></span> High ({{ $stats['high_priority'] }})
                </div>
                <div style="display:flex;align-items:center;gap:6px;font-size:0.78rem;color:#6B7280;">
                    <span style="width:10px;height:10px;background:#D97706;border-radius:50%;display:inline-block;"></span> Medium ({{ $stats['medium_priority'] }})
                </div>
                <div style="display:flex;align-items:center;gap:6px;font-size:0.78rem;color:#6B7280;">
                    <span style="width:10px;height:10px;background:#059669;border-radius:50%;display:inline-block;"></span> Low ({{ $stats['low_priority'] }})
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Bottom Row: Pending Approvals + Recent Users --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">

    {{-- Pending Approvals --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-user-clock" style="color:var(--cics-red);"></i> Pending Approvals</h2>
            <a href="{{ route('admin.users') }}?status=pending" class="btn btn-secondary btn-sm">View All</a>
        </div>
        @if($pending_users->count())
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Student No.</th>
                            <th>Registered</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pending_users as $user)
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <div style="width:30px;height:30px;background:var(--cics-red-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--cics-red);font-weight:700;font-size:0.78rem;flex-shrink:0;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight:600;font-size:0.85rem;color:#1A1A2E;">{{ $user->name }}</div>
                                            <div style="font-size:0.72rem;color:#9CA3AF;">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-family:monospace;font-size:0.82rem;font-weight:600;color:#374151;">
                                        {{ $user->student_number ?? '—' }}
                                    </span>
                                </td>
                                <td style="font-size:0.78rem;color:#9CA3AF;">
                                    {{ $user->created_at->format('M d, Y') }}
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.users.approve', $user) }}" style="margin:0;">
                                        @csrf
                                        <button class="btn btn-success btn-sm">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state" style="padding:2rem;">
                <div class="empty-icon" style="font-size:2rem;"><i class="fas fa-check-circle" style="color:#10B981;opacity:1;"></i></div>
                <h3 style="color:#10B981;">All caught up!</h3>
                <p style="margin:0;">No pending approvals at the moment.</p>
            </div>
        @endif
    </div>

    {{-- Recently Approved --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-user-check" style="color:var(--cics-red);"></i> Recently Approved</h2>
            <a href="{{ route('admin.users') }}?status=approved" class="btn btn-secondary btn-sm">View All</a>
        </div>
        @if($recent_users->count())
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Student No.</th>
                            <th>Tasks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent_users as $user)
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <div style="width:30px;height:30px;background:var(--cics-red-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--cics-red);font-weight:700;font-size:0.78rem;flex-shrink:0;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight:600;font-size:0.85rem;color:#1A1A2E;">{{ $user->name }}</div>
                                            <div style="font-size:0.72rem;color:#9CA3AF;">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-family:monospace;font-size:0.82rem;font-weight:600;color:#374151;">
                                        {{ $user->student_number ?? '—' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-in_progress">{{ $user->tasks->count() }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state" style="padding:2rem;">
                <div class="empty-icon" style="font-size:2rem;"><i class="fas fa-users"></i></div>
                <p style="margin:0;font-size:0.875rem;">No approved students yet.</p>
            </div>
        @endif
    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
    Chart.defaults.font.family = 'Inter, sans-serif';
    Chart.defaults.plugins.legend.display = false;

    // ===== 1. Task Status Doughnut =====
    new Chart(document.getElementById('taskStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'In Progress', 'Completed', 'Overdue'],
            datasets: [{
                data: [
                    {{ $stats['pending_tasks'] }},
                    {{ $stats['in_progress'] }},
                    {{ $stats['completed'] }},
                    {{ $stats['overdue'] }}
                ],
                backgroundColor: ['#F59E0B', '#3B82F6', '#10B981', '#C0111F'],
                borderWidth: 3,
                borderColor: '#fff',
                hoverOffset: 6,
            }]
        },
        options: {
            cutout: '72%',
            responsive: true,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(c) {
                            const total = c.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = total > 0 ? Math.round(c.parsed / total * 100) : 0;
                            return ` ${c.label}: ${c.parsed} (${pct}%)`;
                        }
                    }
                }
            }
        }
    });

    // ===== 2. User Status Bar =====
    new Chart(document.getElementById('userStatusChart'), {
        type: 'bar',
        data: {
            labels: ['Total Students', 'Approved', 'Pending'],
            datasets: [{
                data: [
                    {{ $stats['total_users'] }},
                    {{ $stats['approved_users'] }},
                    {{ $stats['pending_users'] }}
                ],
                backgroundColor: ['#6366F1', '#10B981', '#F59E0B'],
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, color: '#9CA3AF', font: { size: 11 } },
                    grid: { color: '#F3F4F6' }
                },
                x: {
                    ticks: { color: '#6B7280', font: { size: 11 } },
                    grid: { display: false }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(c) { return ` ${c.parsed.y} students`; }
                    }
                }
            }
        }
    });

    // ===== 3. Tasks Per Student Bar =====
    new Chart(document.getElementById('tasksPerStudentChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($tasks_per_student->pluck('name')) !!},
            datasets: [
                {
                    label: 'Completed',
                    data: {!! json_encode($tasks_per_student->pluck('completed')) !!},
                    backgroundColor: '#10B981',
                    borderRadius: 6,
                    borderSkipped: false,
                },
                {
                    label: 'In Progress',
                    data: {!! json_encode($tasks_per_student->pluck('in_progress')) !!},
                    backgroundColor: '#3B82F6',
                    borderRadius: 6,
                    borderSkipped: false,
                },
                {
                    label: 'Pending',
                    data: {!! json_encode($tasks_per_student->pluck('pending')) !!},
                    backgroundColor: '#F59E0B',
                    borderRadius: 6,
                    borderSkipped: false,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { font: { size: 11 }, color: '#6B7280', boxWidth: 12, padding: 16 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    stacked: false,
                    ticks: { stepSize: 1, color: '#9CA3AF', font: { size: 11 } },
                    grid: { color: '#F3F4F6' }
                },
                x: {
                    ticks: { color: '#6B7280', font: { size: 11 }, maxRotation: 30 },
                    grid: { display: false }
                }
            }
        }
    });

    // ===== 4. Priority Doughnut =====
    new Chart(document.getElementById('priorityChart'), {
        type: 'doughnut',
        data: {
            labels: ['High', 'Medium', 'Low'],
            datasets: [{
                data: [
                    {{ $stats['high_priority'] }},
                    {{ $stats['medium_priority'] }},
                    {{ $stats['low_priority'] }}
                ],
                backgroundColor: ['#DC2626', '#D97706', '#059669'],
                borderWidth: 3,
                borderColor: '#fff',
                hoverOffset: 6,
            }]
        },
        options: {
            cutout: '65%',
            responsive: true,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(c) {
                            const total = c.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = total > 0 ? Math.round(c.parsed / total * 100) : 0;
                            return ` ${c.label}: ${c.parsed} (${pct}%)`;
                        }
                    }
                }
            }
        }
    });
</script>

<style>
    @media (max-width: 768px) {
        .charts-row-1, .charts-row-2 { grid-template-columns: 1fr !important; }
    }
</style>

@endsection