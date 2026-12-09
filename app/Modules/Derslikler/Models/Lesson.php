<?php

namespace App\Modules\Derslikler\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    public const KINDS = [
        'intro' => 'Giriş',
        'lesson' => 'Dərs',
        'appendix' => 'Əlavə',
    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'homework_done_at' => 'datetime',
        ];
    }

    public function textbook(): BelongsTo
    {
        return $this->belongsTo(Textbook::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('sort');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    /** Bu dərsin son test cəhdi */
    public function lastAttempt(): ?QuizAttempt
    {
        return $this->attempts()->latest('id')->first();
    }
}
