@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fas fa-plus-circle" style="color:var(--cics-red);margin-right:8px;"></i>New Task</h1>
        <p>Add a new assignment or to-do item</p>
    </div>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Tasks
    </a>
</div>

<div style="max-width:640px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-edit" style="color:var(--cics-red);"></i> Task Details</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Task Title <span class="required">*</span></label>
                    <input
                        type="text"
                        name="title"
                        class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                        value="{{ old('title') }}"
                        placeholder="e.g. Submit System Project"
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
                        placeholder="Add details, requirements, or notes about this task..."
                    >{{ old('description') }}</textarea>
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
                            value="{{ old('due_date') }}"
                            min="{{ date('Y-m-d') }}"
                        >
                        @error('due_date')
                            <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Priority <span class="required">*</span></label>
                        <select name="priority" class="form-control {{ $errors->has('priority') ? 'is-invalid' : '' }}">
                            <option value="low"    {{ old('priority') == 'low'    ? 'selected' : '' }}>🟢 Low</option>
                            <option value="medium" {{ old('priority','medium') == 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                            <option value="high"   {{ old('priority') == 'high'   ? 'selected' : '' }}>🔴 High</option>
                        </select>
                        @error('priority')
                            <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status <span class="required">*</span></label>
                        <select name="status" class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}">
                            <option value="pending"     {{ old('status','pending') == 'pending'     ? 'selected' : '' }}>🕐 Pending</option>
                            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>🔄 In Progress</option>
                            <option value="completed"   {{ old('status') == 'completed'   ? 'selected' : '' }}>✅ Completed</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:0.5rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Task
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