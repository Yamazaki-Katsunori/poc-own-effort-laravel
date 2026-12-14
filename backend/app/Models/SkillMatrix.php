<?php

namespace App\Models;

use App\Enums\ExperienceType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('skill_matrices')]
#[Fillable([
    'user_id',
    'name',
    'implementation_exp',
    'tech_exp',
    'most_likely_multiplier',
    'pessimistic_multiplier',
    'description',
    'sort_order',
])]
class SkillMatrix extends Model
{
    use HasFactory;

    /**
     *  Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'implementation_exp' => ExperienceType::class,
            'tech_exp' => ExperienceType::class,
            'most_likely_multiplier' => 'decimal:2',
            'pessimistic_multiplier' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Relation with User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
