@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fas fa-tasks" style="color:var(--cics-red);margin-right:8px;"></i>My Tasks</h1>
        <p>Manage and track all your assignments and to-dos</p>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Task
    </a>
</div>

{{-- Stats Row --}}
<div class="stats-grid">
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
</div>

{{-- Task Table Card --}}
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-list" style="color:var(--cics-red);"></i> Task List</h2>
        <div style="font-size:0.75rem;color:#9CA3AF;display:flex;align-items:center;gap:6px;">
            <i class="fas fa-info-circle"></i>
            Click the status button to quickly change task status
        </div>
    </div>

    <div class="card-body" style="padding-bottom:0;">
        <form method="GET" action="{{ route('tasks.index') }}" class="filter-bar">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="&#128269;  Search tasks..."
                value="{{ request('search') }}"
            >
            <select name="status" class="form-control">
                <option value="">All Status</option>
                <option value="pending"     {{ request('status') == 'pending'     ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed"   {{ request('status') == 'completed'   ? 'selected' : '' }}>Completed</option>
            </select>
            <select name="priority" class="form-control">
                <option value="">All Priority</option>
                <option value="high"   {{ request('priority') == 'high'   ? 'selected' : '' }}>🔴 High</option>
                <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                <option value="low"    {{ request('priority') == 'low'    ? 'selected' : '' }}>🟢 Low</option>
            </select>
            <button type="submit" class="btn btn-secondary">
                <i class="fas fa-filter"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'priority']))
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Clear
                </a>
            @endif
        </form>
    </div>

    @if($tasks->count())
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Task</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Quick Toggle</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $index => $task)
                        @php
                            $isOverdue = $task->isOverdue();
                            $isDueSoon = $task->isDueSoon();
                        @endphp
                        <tr style="{{ $task->status === 'completed' ? 'opacity:0.65;' : '' }}">
                            <td style="color:#9CA3AF;font-size:0.78rem;">
                                {{ $tasks->firstItem() + $index }}
                            </td>
                            <td class="task-title-cell">
                                <strong style="{{ $task->status === 'completed' ? 'text-decoration:line-through;color:#9CA3AF;' : '' }}">
                                    {{ $task->title }}
                                </strong>
                                @if($task->description)
                                    <div class="task-desc-preview">{{ $task->description }}</div>
                                @endif
                            </td>
                            <td>
                                <span style="display:inline-flex;align-items:center;gap:5px;font-size:0.82rem;font-weight:600;color:{{ $task->priorityColor() }};">
                                    <i class="{{ $task->priorityIcon() }}" style="font-size:0.72rem;"></i>
                                    {{ ucfirst($task->priority) }}
                                </span>
                            </td>
                            <td>
                                <div class="due-date {{ $isOverdue ? 'overdue' : ($isDueSoon ? 'due-soon' : 'normal') }}">
                                    <i class="fas fa-{{ $isOverdue ? 'exclamation-circle' : ($isDueSoon ? 'clock' : 'calendar-alt') }}"></i>
                                    {{ $task->due_date->format('M d, Y') }}
                                    @if($isOverdue)
                                        <span style="font-size:0.7rem;">(Overdue)</span>
                                    @elseif($isDueSoon)
                                        <span style="font-size:0.7rem;">(Soon!)</span>
                                    @endif
                                </div>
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

                            {{-- QUICK TOGGLE BUTTON --}}
                            <td>
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}" style="margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    @if($task->status === 'pending')
                                        <button type="submit" class="toggle-btn toggle-pending" title="Click to mark as In Progress">
                                            <i class="fas fa-clock"></i>
                                            <span>Pending</span>
                                            <i class="fas fa-arrow-right toggle-arrow"></i>
                                        </button>
                                    @elseif($task->status === 'in_progress')
                                        <button type="submit" class="toggle-btn toggle-progress" title="Click to mark as Completed">
                                            <i class="fas fa-spinner fa-spin"></i>
                                            <span>In Progress</span>
                                            <i class="fas fa-arrow-right toggle-arrow"></i>
                                        </button>
                                    @else
                                        <button type="submit" class="toggle-btn toggle-completed" title="Click to mark as Pending">
                                            <i class="fas fa-check-circle"></i>
                                            <span>Completed</span>
                                            <i class="fas fa-undo toggle-arrow"></i>
                                        </button>
                                    @endif
                                </form>
                            </td>

                            <td>
                                <div style="display:flex;gap:6px;justify-content:center;flex-wrap:wrap;">
                                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-secondary btn-sm" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                          onsubmit="return confirm('Delete this task?')" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($tasks->hasPages())
            <div class="pagination-wrapper">
                {{ $tasks->links() }}
            </div>
        @endif

    @else
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-clipboard-list"></i></div>
            <h3>No tasks found</h3>
            <p>
                @if(request()->hasAny(['search', 'status', 'priority']))
                    No tasks match your current filters.
                @else
                    You haven't created any tasks yet. Start by adding your first task!
                @endif
            </p>
            @if(!request()->hasAny(['search', 'status', 'priority']))
                <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create Your First Task
                </a>
            @endif
        </div>
    @endif
</div>

<style>
    /* ===== QUICK TOGGLE BUTTON ===== */
    .toggle-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1.5px solid transparent;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .toggle-arrow {
        font-size: 0.65rem;
        opacity: 0;
        transition: opacity 0.2s, transform 0.2s;
        transform: translateX(-4px);
    }

    .toggle-btn:hover .toggle-arrow {
        opacity: 1;
        transform: translateX(0);
    }

    /* Pending → blue hover (will become in_progress) */
    .toggle-pending {
        background: #FFFBEB;
        color: #B45309;
        border-color: #FDE68A;
    }

    .toggle-pending:hover {
        background: #EFF6FF;
        color: #1D4ED8;
        border-color: #BFDBFE;
        transform: scale(1.03);
    }

    /* In Progress → green hover (will become completed) */
    .toggle-progress {
        background: #EFF6FF;
        color: #1D4ED8;
        border-color: #BFDBFE;
    }

    .toggle-progress:hover {
        background: #ECFDF5;
        color: #047857;
        border-color: #A7F3D0;
        transform: scale(1.03);
    }

    /* Completed → grey hover (will reset to pending) */
    .toggle-completed {
        background: #ECFDF5;
        color: #047857;
        border-color: #A7F3D0;
    }

    .toggle-completed:hover {
        background: #F3F4F6;
        color: #6B7280;
        border-color: #E5E7EB;
        transform: scale(1.03);
    }
</style>

@endsection