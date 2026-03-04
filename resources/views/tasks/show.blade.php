@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fas fa-eye" style="color:var(--cics-red);margin-right:8px;"></i>Task Details</h1>
        <p>Viewing: <strong>{{ $task->title }}</strong></p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit
        </a>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div style="max-width:700px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <h2>
                @if($task->status === 'pending')
                    <span class="badge badge-pending"><i class="fas fa-clock"></i> Pending</span>
                @elseif($task->status === 'in_progress')
                    <span class="badge badge-in_progress"><i class="fas fa-spinner"></i> In Progress</span>
                @else
                    <span class="badge badge-completed"><i class="fas fa-check"></i> Completed</span>
                @endif
                &nbsp;{{ $task->title }}
            </h2>
            <span style="font-size:0.82rem;font-weight:600;color:{{ $task->priorityColor() }};display:flex;align-items:center;gap:5px;">
                <i class="{{ $task->priorityIcon() }}" style="font-size:0.72rem;"></i>
                {{ ucfirst($task->priority) }} Priority
            </span>
        </div>
        <div class="card-body">

            @if($task->isOverdue())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    This task is <strong>overdue</strong>! Please update its status or due date.
                </div>
            @elseif($task->isDueSoon())
                <div class="alert alert-warning">
                    <i class="fas fa-clock"></i>
                    This task is <strong>due soon</strong>! Make sure to complete it in time.
                </div>
            @endif

            @if($task->description)
                <div class="form-group">
                    <label class="form-label" style="color:#9CA3AF;">DESCRIPTION</label>
                    <div style="background:#F9FAFB;border-radius:9px;padding:14px;font-size:0.9rem;color:#374151;line-height:1.6;border:1.5px solid #E5E7EB;">
                        {{ $task->description }}
                    </div>
                </div>
            @endif

            <div class="detail-grid">
                <div class="detail-item">
                    <label>DUE DATE</label>
                    <div class="value due-date {{ $task->isOverdue() ? 'overdue' : ($task->isDueSoon() ? 'due-soon' : 'normal') }}" style="font-size:0.9rem;">
                        <i class="fas fa-calendar-alt"></i>
                        {{ $task->due_date->format('F d, Y') }}
                    </div>
                </div>
                <div class="detail-item">
                    <label>STATUS</label>
                    <div class="value">
                        @if($task->status === 'pending')
                            <span class="badge badge-pending"><i class="fas fa-clock"></i> Pending</span>
                        @elseif($task->status === 'in_progress')
                            <span class="badge badge-in_progress"><i class="fas fa-spinner"></i> In Progress</span>
                        @else
                            <span class="badge badge-completed"><i class="fas fa-check"></i> Completed</span>
                        @endif
                    </div>
                </div>
                <div class="detail-item">
                    <label>PRIORITY</label>
                    <div class="value" style="color:{{ $task->priorityColor() }};font-weight:700;display:flex;align-items:center;gap:6px;">
                        <i class="{{ $task->priorityIcon() }}" style="font-size:0.8rem;"></i>
                        {{ ucfirst($task->priority) }}
                    </div>
                </div>
                <div class="detail-item">
                    <label>CREATED</label>
                    <div class="value">{{ $task->created_at->format('F d, Y \a\t g:i A') }}</div>
                </div>
                <div class="detail-item">
                    <label>LAST UPDATED</label>
                    <div class="value">{{ $task->updated_at->format('F d, Y \a\t g:i A') }}</div>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid #F0F0F5;flex-wrap:wrap;">
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit Task
                </a>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                      onsubmit="return confirm('Are you sure you want to delete this task?')" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Task
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection