<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\Pages;

use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
use App\Modules\Derslikler\Models\Lesson;
use App\Modules\Derslikler\Models\Textbook;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Livewire\Attributes\Locked;

/**
 * Dərs oxu: mətn, rəngli kod + "Kopyala", xülasə, ev tapşırığı, öz qeydim, əvvəlki/növbəti.
 */
class ReadLesson extends Page
{
    use InteractsWithRecord;

    protected static string $resource = TextbookResource::class;

    protected string $view = 'derslikler::pages.read-lesson';

    #[Locked]
    public int $lessonId;

    public string $note = '';

    public function mount(int|string $record, int|string $lesson): void
    {
        $this->record = $this->resolveRecord($record);

        $model = $this->getRecord()->lessons()->whereKey($lesson)->firstOrFail();
        $this->lessonId = $model->id;
        $this->note = (string) $model->note;
    }

    public function getLesson(): Lesson
    {
        return Lesson::query()->where('textbook_id', $this->getRecord()->getKey())->findOrFail($this->lessonId);
    }

    public function getTitle(): string|Htmlable
    {
        return $this->getLesson()->title;
    }

    public function getBreadcrumbs(): array
    {
        $tb = $this->getRecord();

        return [
            TextbookResource::getUrl('index') => 'Dərsliklər',
            TextbookResource::getUrl('view', ['record' => $tb]) => $tb->title,
            'Dərs',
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

    public function saveNote(): void
    {
        $this->getLesson()->update(['note' => trim($this->note) ?: null]);

        Notification::make()->title('Qeyd saxlanıldı')->success()->send();
    }

    public function toggleHomework(): void
    {
        $lesson = $this->getLesson();
        $lesson->update(['homework_done_at' => $lesson->homework_done_at ? null : now()]);
    }

    public function toggleRead(): void
    {
        $lesson = $this->getLesson();
        $lesson->update(['read_at' => $lesson->isRead() ? null : now()]);
    }

    /** "Oxudum": dərsi oxunmuş et, test varsa testə, yoxdursa növbəti dərsə keç */
    public function finish(): void
    {
        $lesson = $this->getLesson();

        if (! $lesson->isRead()) {
            $lesson->update(['read_at' => now()]);
        }

        if ($lesson->questions()->exists()) {
            $this->redirect(TextbookResource::getUrl('quiz', ['record' => $this->getRecord(), 'lesson' => $lesson]), navigate: true);

            return;
        }

        [, $next] = $this->neighbours($lesson);

        $this->redirect($next
            ? TextbookResource::getUrl('read', ['record' => $this->getRecord(), 'lesson' => $next])
            : TextbookResource::getUrl('view', ['record' => $this->getRecord()]), navigate: true);
    }

    /** @return array{0: ?Lesson, 1: ?Lesson} */
    protected function neighbours(Lesson $lesson): array
    {
        /** @var Textbook $tb */
        $tb = $this->getRecord();
        $ids = $tb->lessons()->pluck('id')->values();
        $i = $ids->search($lesson->id);

        $prev = $i > 0 ? Lesson::find($ids[$i - 1]) : null;
        $next = $i !== false && $i < $ids->count() - 1 ? Lesson::find($ids[$i + 1]) : null;

        return [$prev, $next];
    }

    protected function getViewData(): array
    {
        $lesson = $this->getLesson();
        [$prev, $next] = $this->neighbours($lesson);
        $ids = $this->getRecord()->lessons()->pluck('id')->values();

        return [
            'tb' => $this->getRecord(),
            'lesson' => $lesson,
            'prev' => $prev,
            'next' => $next,
            'position' => $ids->search($lesson->id) + 1,
            'total' => $ids->count(),
            'questionCount' => $lesson->questions()->count(),
            'lastAttempt' => $lesson->lastAttempt(),
        ];
    }
}
