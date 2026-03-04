<?php

namespace App\Http\Controllers;

use App\Mail\AccountApprovedMail;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users'     => User::where('is_admin', false)->count(),
            'pending_users'   => User::where('is_admin', false)->where('is_approved', false)->count(),
            'approved_users'  => User::where('is_admin', false)->where('is_approved', true)->count(),
            'total_tasks'     => Task::count(),
            'pending_tasks'   => Task::where('status', 'pending')->count(),
            'in_progress'     => Task::where('status', 'in_progress')->count(),
            'completed'       => Task::where('status', 'completed')->count(),
            'overdue'         => Task::where('due_date', '<', now())->where('status', '!=', 'completed')->count(),
            'high_priority'   => Task::where('priority', 'high')->count(),
            'medium_priority' => Task::where('priority', 'medium')->count(),
            'low_priority'    => Task::where('priority', 'low')->count(),
        ];

        $pending_users = User::where('is_admin', false)
            ->where('is_approved', false)
            ->latest()
            ->take(5)
            ->get();

        $recent_users = User::where('is_admin', false)
            ->where('is_approved', true)
            ->with('tasks')
            ->latest()
            ->take(5)
            ->get();

        // Tasks per student for chart
        $tasks_per_student = User::where('is_admin', false)
            ->where('is_approved', true)
            ->withCount([
                'tasks',
                'tasks as completed'   => fn($q) => $q->where('status', 'completed'),
                'tasks as in_progress' => fn($q) => $q->where('status', 'in_progress'),
                'tasks as pending'     => fn($q) => $q->where('status', 'pending'),
            ])
            ->having('tasks_count', '>', 0)
            ->latest()
            ->take(8)
            ->get()
            ->map(fn($u) => [
                'name'        => $u->name,
                'completed'   => $u->completed,
                'in_progress' => $u->in_progress,
                'pending'     => $u->pending,
            ]);

        return view('admin.dashboard', compact(
            'stats',
            'pending_users',
            'recent_users',
            'tasks_per_student'
        ));
    }

    public function users(Request $request)
    {
        $query = User::where('is_admin', false)->with('tasks');

        if ($request->filled('status')) {
            if ($request->status === 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->status === 'pending') {
                $query->where('is_approved', false);
            }
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('student_number', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function approve(User $user)
    {
        $user->update(['is_approved' => true]);

        try {
            Mail::to($user->email)->send(new AccountApprovedMail($user));
        } catch (\Exception $e) {
            // Silently fail
        }

        return redirect()->back()
            ->with('success', "Account of {$user->name} ({$user->student_number}) has been approved and notified by email!");
    }

    public function reject(User $user)
    {
        $name = $user->name;
        $user->delete();
        return redirect()->back()
            ->with('success', "Account of {$name} has been rejected and removed.");
    }

    public function revokeApproval(User $user)
    {
        $user->update(['is_approved' => false]);
        return redirect()->back()
            ->with('success', "Approval for {$user->name} has been revoked.");
    }
}