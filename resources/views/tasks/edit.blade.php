@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fas fa-edit" style="color:var(--cics-red);margin-right:8px;"></i>Edit Task</h1>
        <p>Update the details for: <strong>{{ $task->title }}</strong></p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('tasks.show', $task) }}" class="btn btn-secondary">
            <i class="fas fa-eye"></i> View
        </a>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div style="max-width:640px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-pen" style="color:var(--cics-red);"></i> Task Details</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Task Title <span class="required">*</span></label>
                    <input
                        type="text"
                        name="title"
                        class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                        value="{{ old('title', $task->title) }}"
                        autofocus
                    >
                    @error('title')
                        <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea
                        name="description"
                        class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                    >{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;">
                    <div class="form-group">
                        <label class="form-label">Due Date <span class="required">*</span></label>
                        <input
                            type="date"
                            name="due_date"
                            class="form-control {{ $errors->has('due_date') ? 'is-invalid' : '' }}"
                            value="{{ old('due_date', $task->due_date->format('Y-m-d')) }}"
                        >
                        @error('due_date')
                            <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Priority <span class="required">*</span></label>
                        <select name="priority" class="form-control {{ $errors->has('priority') ? 'is-invalid' : '' }}">
                            <option value="low"    {{ old('priority', $task->priority) == 'low'    ? 'selected' : '' }}>🟢 Low</option>
                            <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                            <option value="high"   {{ old('priority', $task->priority) == 'high'   ? 'selected' : '' }}>🔴 High</option>
                        </select>
                        @error('priority')
                            <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status <span class="required">*</span></label>
                        <select name="status" class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}">
                            <option value="pending"     {{ old('status', $task->status) == 'pending'     ? 'selected' : '' }}>🕐 Pending</option>
                            <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>🔄 In Progress</option>
                            <option value="completed"   {{ old('status', $task->status) == 'completed'   ? 'selected' : '' }}>✅ Completed</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:0.5rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Task
                    </button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection