<?php

namespace App\Console\Commands;

use App\Mail\TaskReminderMail;
use App\Models\User;
use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendTaskReminders extends Command
{
    protected $signature   = 'tasks:send-reminders {--debug : Show detailed info without sending}';
    protected $description = 'Send email reminders for tasks due within 2 days or overdue';

    public function handle(): void
    {
        $this->info('====================================');
        $this->info('  CICS Task Deadline Reminder');
        $this->info('====================================');
        $this->info('Current time: ' . now()->format('Y-m-d H:i:s'));
        $this->newLine();

        // Get all approved non-admin users
        $users = User::where('is_admin', false)
            ->where('is_approved', true)
            ->get();

        $this->info("Total approved students found: {$users->count()}");
        $this->newLine();

        if ($users->count() === 0) {
            $this->warn('No approved students found.');
            return;
        }

        $sentCount = 0;

        foreach ($users as $user) {
            $this->info("Checking: {$user->name} ({$user->email})");

            // Get ALL incomplete tasks for this user
            // that are overdue OR due within next 2 days
            $tasks = Task::where('user_id', $user->id)
                ->where('status', '!=', 'completed')
                ->where(function ($q) {
                    $q->where('due_date', '<', now()->addDays(3)->startOfDay());
                })
                ->orderBy('due_date', 'asc')
                ->get();

            if ($tasks->count() === 0) {
                $this->line("  -> No urgent tasks found. Skipping.");
                $this->newLine();
                continue;
            }

            $this->line("  -> Found {$tasks->count()} urgent task(s):");
            foreach ($tasks as $task) {
                $label = $task->due_date->isPast() ? 'OVERDUE' : 'Due Soon';
                $this->line("     * {$task->title} — Due: {$task->due_date->format('M d, Y')} [{$label}]");
            }

            if ($this->option('debug')) {
                $this->line("  -> DEBUG MODE: Email not sent.");
                $this->newLine();
                continue;
            }

            try {
                Mail::to($user->email)->send(new TaskReminderMail($user, $tasks));
                $this->info("  Reminder email sent to {$user->email}");
                $sentCount++;
            } catch (\Exception $e) {
                $this->error("  Failed to send email: {$e->getMessage()}");
            }

            $this->newLine();
        }

        $this->newLine();
        $this->info('====================================');
        $this->info("Done! Reminders sent to {$sentCount} student(s).");
        $this->info('====================================');
    }
}