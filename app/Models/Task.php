<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'due_date',
        'status',
        'priority',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isOverdue(): bool
    {
        return $this->due_date->isPast() && $this->status !== 'completed';
    }

    public function isDueSoon(): bool
    {
        return $this->due_date->diffInDays(now()) <= 2
            && !$this->due_date->isPast()
            && $this->status !== 'completed';
    }

    public function priorityColor(): string
    {
        return match($this->priority) {
            'high'   => '#DC2626',
            'medium' => '#D97706',
            'low'    => '#059669',
            default  => '#6B7280',
        };
    }

    public function priorityIcon(): string
    {
        return match($this->priority) {
            'high'   => 'fas fa-arrow-up',
            'medium' => 'fas fa-minus',
            'low'    => 'fas fa-arrow-down',
            default  => 'fas fa-minus',
        };
    }
}