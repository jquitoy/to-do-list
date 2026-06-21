<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'category',
        'due_date',
        'user_id',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var list<string>
     */
    protected $appends = [
        'createdAt',
        'dueDate',
        'userId',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'due_date' => 'date',
        ];
    }



    /**
     * Get the user that owns the task.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the created at timestamp in camelCase (maps to frontend's createdAt).
     */
    public function getCreatedAtAttribute(): string
    {
        return $this->attributes['created_at'] ?? '';
    }

    /**
     * Get the user ID in camelCase (maps to frontend's userId).
     */
    public function getUserIdAttribute(): int
    {
        return (int) ($this->attributes['user_id'] ?? 0);
    }

    /**
     * Get the due date in camelCase (maps to frontend's dueDate).
     */
    public function getDueDateAttribute(): ?string
    {
        return $this->attributes['due_date'] ?? null;
    }
}

