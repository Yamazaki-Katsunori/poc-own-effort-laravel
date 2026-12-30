<?php

namespace App\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('tasks')]
#[Fillable([
    'issue_id',
    'skill_matrix_id',
    'title',
    'is_completed',
    'optimistic_hours',
    'most_likely_hours',
    'pessimistic_hours',
    'sort_order',
])]
final class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'optimistic_hours' => 'float',
            'most_likely_hours' => 'float',
            'pessimistic_hours' => 'float',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Issue, $this>
     */
    public function issue(): BelongsTo
    {
        return $this->belongsTo(Issue::class);
    }

    /**
     * @return BelongsTo<SkillMatrix, $this>
     */
    public function skillMatrix(): BelongsTo
    {
        return $this->belongsTo(SkillMatrix::class);
    }
}
