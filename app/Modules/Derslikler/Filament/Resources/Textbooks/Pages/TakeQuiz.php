<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\Pages;

use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
use App\Modules\Derslikler\Models\Lesson;
use App\Modules\Derslikler\Models\Question;
use App\Modules\Derslikler\Models\QuizAttempt;
use App\Modules\Derslikler\Models\Textbook;
use Filament\Actions\Action;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Locked;

/**
 * Test: çoxseçimli, sual-sual. Nəticə saxlanır, səhvlər düzgün cavabla göstərilir, təkrar etmək olur.
 * {lesson} = dərsin id-si və ya "yekun" (dərsliyin yekun testi).
 */
class TakeQuiz extends Page
{
    use InteractsWithRecord;

    protected static string $resource = TextbookResource::class;

    protected string $view = 'derslikler::pages.take-quiz';

    #[Locked]
    public ?int $lessonId = null;

    /** Hazırkı sualın indeksi */
    public int $index = 0;

    /** Sual id => seçilmiş variantın indeksi */
    public array $answers = [];

    public bool $finished = false;

    public function mount(int|string $record, int|string $lesson): void
    {
        $this->record = $this->resolveRecord($record);

        if ($lesson !== 'yekun') {
            $this->lessonId = $this->getRecord()->lessons()->whereKey($lesson)->firstOrFail()->id;
        }

        abort_if($this->questions()->isEmpty(), 404);
    }

    /** @return Collection<int, Question> */
    public function questions(): Collection
    {
        /** @var Textbook $tb */
        $tb = $this->getRecord();

        return $this->lessonId
            ? Question::query()->where('lesson_id', $this->lessonId)->orderBy('sort')->orderBy('id')->get()
            : $tb->finalQuestions()->orderBy('id')->get();
    }

    public function getLesson(): ?Lesson
    {
        return $this->lessonId ? Lesson::find($this->lessonId) : null;
    }

    public function getTitle(): string|Htmlable
    {
        return $this->lessonId ? 'Test: ' . $this->getLesson()->title : 'Yekun test';
    }

    public function getBreadcrumbs(): array
    {
        $tb = $this->getRecord();

        return [
            TextbookResource::getUrl('index') => 'Dərsliklər',
            TextbookResource::getUrl('view', ['record' => $tb]) => $tb->title,
            'Test',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Dərslərin siyahısı')
                ->icon(Heroicon::OutlinedListBullet)
                ->color('gray')
                ->url(TextbookResource::getUrl('view', ['record' => $this->getRecord()])),
        ];
    }

    public function choose(int $option): void
    {
        if ($this->finished) {
            return;
        }

        $question = $this->questions()->values()->get($this->index);

        if ($question) {
            $this->answers[$question->id] = $option;
        }
    }

    public function nextQuestion(): void
    {
        $questions = $this->questions();
        $current = $questions->values()->get($this->index);

        if (! $current || ! array_key_exists($current->id, $this->answers)) {
            return;
        }

        if ($this->index < $questions->count() - 1) {
            $this->index++;

            return;
        }

        $this->finish($questions);
    }

    public function previousQuestion(): void
    {
        $this->index = max(0, $this->index - 1);
    }

    protected function finish(Collection $questions): void
    {
        $score = $questions->filter(fn (Question $q) => ($this->answers[$q->id] ?? null) === $q->correct_option)->count();

        QuizAttempt::create([
            'textbook_id' => $this->getRecord()->getKey(),
            'lesson_id' => $this->lessonId,
            'score' => $score,
            'total' => $questions->count(),
            'answers' => $this->answers,
        ]);

        $this->finished = true;
    }

    public function restart(): void
    {
        $this->reset('index', 'answers', 'finished');
    }

    protected function getViewData(): array
    {
        $questions = $this->questions()->values();
        $score = $questions->filter(fn (Question $q) => ($this->answers[$q->id] ?? null) === $q->correct_option)->count();

        $nextLesson = null;
        if ($this->lessonId) {
            $ids = $this->getRecord()->lessons()->pluck('id')->values();
            $i = $ids->search($this->lessonId);
            $nextLesson = $i !== false && $i < $ids->count() - 1 ? Lesson::find($ids[$i + 1]) : null;
        }

        return [
            'tb' => $this->getRecord(),
            'lesson' => $this->getLesson(),
            'questions' => $questions,
            'current' => $questions->get($this->index),
            'score' => $score,
            'nextLesson' => $nextLesson,
            'history' => QuizAttempt::query()
                ->where('textbook_id', $this->getRecord()->getKey())
                ->where('lesson_id', $this->lessonId)
                ->latest('id')
                ->limit(5)
                ->get(),
        ];
    }
}
