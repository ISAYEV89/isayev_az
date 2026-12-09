<?php

namespace App\Modules\Derslikler\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Textbook extends Model
{
    protected $guarded = [];

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('sort');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    /** Yekun testin sualları (heç bir dərsə aid olmayanlar) */
    public function finalQuestions(): HasMany
    {
        return $this->hasMany(Question::class)->whereNull('lesson_id')->orderBy('sort');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function glossary(): HasMany
    {
        return $this->hasMany(GlossaryTerm::class)->orderBy('term');
    }

    /** Oxunmamış ilk dərs ("davam et" üçün); hamısı oxunubsa null */
    public function nextLesson(): ?Lesson
    {
        return $this->lessons()->whereNull('read_at')->first();
    }

    /** İrəliləyiş faizi: oxunmuş dərs / bütün dərslər */
    public function progressPercent(): int
    {
        $total = $this->lessons()->count();

        if ($total === 0) {
            return 0;
        }

        $read = $this->lessons()->whereNotNull('read_at')->count();

        return (int) round($read / $total * 100);
    }
}
