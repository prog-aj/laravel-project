@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fas fa-users" style="color:var(--cics-red);margin-right:8px;"></i>Manage Users</h1>
        <p>Approve or reject student account registrations</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-list" style="color:var(--cics-red);"></i> Student Accounts</h2>
    </div>

    <div class="card-body" style="padding-bottom:0;">
        <form method="GET" action="{{ route('admin.users') }}" class="filter-bar">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="&#128269;  Search by name, email or student number..."
                value="{{ request('search') }}"
            >
            <select name="status" class="form-control">
                <option value="">All Status</option>
                <option value="pending"  {{ request('status') == 'pending'  ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
            </select>
            <button type="submit" class="btn btn-secondary">
                <i class="fas fa-filter"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.users') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Clear
                </a>
            @endif
        </form>
    </div>

    @if($users->count())
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Student No.</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Tasks</th>
                        <th>Registered</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $user)
                        <tr>
                            <td style="color:#9CA3AF;font-size:0.78rem;">
                                {{ $users->firstItem() + $index }}
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div style="width:34px;height:34px;background:var(--cics-red-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--cics-red);font-weight:700;font-size:0.85rem;flex-shrink:0;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <strong>{{ $user->name }}</strong>
                                </div>
                            </td>
                            <td>
                                @if($user->student_number)
                                    <span style="font-family:monospace;font-size:0.85rem;background:#F3F4F6;padding:3px 8px;border-radius:6px;font-weight:600;color:#374151;">
                                        {{ $user->student_number }}
                                    </span>
                                @else
                                    <span style="color:#D1D5DB;font-size:0.8rem;">—</span>
                                @endif
                            </td>
                            <td style="color:#6B7280;">{{ $user->email }}</td>
                            <td>
                                @if($user->is_approved)
                                    <span class="badge badge-approved"><i class="fas fa-check-circle"></i> Approved</span>
                                @else
                                    <span class="badge badge-unapproved"><i class="fas fa-clock"></i> Pending</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-in_progress">{{ $user->tasks->count() }}</span>
                            </td>
                            <td style="color:#9CA3AF;font-size:0.8rem;">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;justify-content:center;flex-wrap:wrap;">
                                    @if(!$user->is_approved)
                                        <form method="POST" action="{{ route('admin.users.approve', $user) }}" style="margin:0;">
                                            @csrf
                                            <button class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.reject', $user) }}"
                                              onsubmit="return confirm('Reject and delete {{ $user->name }}\'s account?')" style="margin:0;">
                                            @csrf
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.revoke', $user) }}"
                                              onsubmit="return confirm('Revoke approval for {{ $user->name }}?')" style="margin:0;">
                                            @csrf
                                            <button class="btn btn-warning btn-sm">
                                                <i class="fas fa-ban"></i> Revoke
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="pagination-wrapper">
                {{ $users->links() }}
            </div>
        @endif

    @else
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-users"></i></div>
            <h3>No users found</h3>
            <p>No student accounts match your current filters.</p>
        </div>
    @endif
</div>

@endsection