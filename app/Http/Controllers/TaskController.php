<?php

namespace App\Http\Controllers;

use App\Mail\TaskCreatedMail;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = $user->tasks();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $sort      = $request->get('sort', 'due_date');
        $direction = $request->get('direction', 'asc');
        $query->orderBy($sort, $direction);

        $tasks = $query->paginate(10)->withQueryString();

        $stats = [
            'total'       => $user->tasks()->count(),
            'pending'     => $user->tasks()->where('status', 'pending')->count(),
            'in_progress' => $user->tasks()->where('status', 'in_progress')->count(),
            'completed'   => $user->tasks()->where('status', 'completed')->count(),
            'overdue'     => $user->tasks()
                                ->where('due_date', '<', now())
                                ->where('status', '!=', 'completed')
                                ->count(),
        ];

        return view('tasks.index', compact('tasks', 'stats'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'due_date'    => 'required|date|after_or_equal:today',
            'status'      => 'required|in:pending,in_progress,completed',
            'priority'    => 'required|in:low,medium,high',
        ]);

        $validated['user_id'] = Auth::id();

        $task = Task::create($validated);

        try {
            Mail::to(Auth::user()->email)->send(new TaskCreatedMail(Auth::user(), $task));
        } catch (\Exception $e) {
            // Silently fail
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully! A confirmation email has been sent.');
    }

    public function show(Task $task)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($task->user_id !== $user->id) abort(403);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($task->user_id !== $user->id) abort(403);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($task->user_id !== $user->id) abort(403);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'due_date'    => 'required|date',
            'status'      => 'required|in:pending,in_progress,completed',
            'priority'    => 'required|in:low,medium,high',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($task->user_id !== $user->id) abort(403);
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }

    /**
     * Quick toggle: cycles through pending → in_progress → completed → pending
     */
    public function toggle(Task $task)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($task->user_id !== $user->id) abort(403);

        $next = match($task->status) {
            'pending'     => 'in_progress',
            'in_progress' => 'completed',
            'completed'   => 'pending',
            default       => 'pending',
        };

        $task->update(['status' => $next]);

        $labels = [
            'pending'     => 'Pending',
            'in_progress' => 'In Progress',
            'completed'   => 'Completed',
        ];

        return redirect()->back()
            ->with('success', "\"{$task->title}\" marked as {$labels[$next]}!");
    }
}