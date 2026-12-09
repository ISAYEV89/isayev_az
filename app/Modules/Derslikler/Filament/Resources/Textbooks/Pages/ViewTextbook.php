<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\Pages;

use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
use App\Modules\Derslikler\Models\Lesson;
use App\Modules\Derslikler\Models\Textbook;
use Filament\Actions\Action;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Dərslik içi: dərslərin siyahısı, irəliləyiş, test balları, "davam et", yekun test, lüğət.
 */
class ViewTextbook extends Page
{
    use InteractsWithRecord;

    protected static string $resource = TextbookResource::class;

    protected string $view = 'derslikler::pages.view-textbook';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string|Htmlable
    {
        return $this->getRecord()->title;
    }

    public function getSubheading(): string|Htmlable|null
    {
        return $this->getRecord()->subtitle;
    }

    public function getBreadcrumb(): string
    {
        return 'Dərslik';
    }

    protected function getHeaderActions(): array
    {
        /** @var Textbook $tb */
        $tb = $this->getRecord();
        $next = $tb->nextLesson();

        return [
            Action::make('edit')
                ->label('Redaktə')
                ->icon(Heroicon::OutlinedPencilSquare)
                ->color('gray')
                ->url(TextbookResource::getUrl('edit', ['record' => $tb])),
            Action::make('final')
                ->label('Yekun test')
                ->icon(Heroicon::OutlinedTrophy)
                ->color('gray')
                ->visible($tb->finalQuestions()->exists())
                ->url(TextbookResource::getUrl('quiz', ['record' => $tb, 'lesson' => 'yekun'])),
            Action::make('continue')
                ->label($next && $tb->lessons()->whereNotNull('read_at')->exists() ? 'Davam et' : 'Başla')
                ->icon(Heroicon::OutlinedPlay)
                ->visible($next !== null)
                ->url($next ? TextbookResource::getUrl('read', ['record' => $tb, 'lesson' => $next]) : null),
        ];
    }

    protected function getViewData(): array
    {
        /** @var Textbook $tb */
        $tb = $this->getRecord();

        $lessons = $tb->lessons()
            ->withCount('questions')
            ->with(['attempts' => fn ($q) => $q->latest('id')])
            ->get();

        $finalAttempt = $tb->attempts()->whereNull('lesson_id')->latest('id')->first();

        return [
            'tb' => $tb,
            'lessons' => $lessons,
            'next' => $tb->nextLesson(),
            'progress' => $tb->progressPercent(),
            'readCount' => $lessons->filter(fn (Lesson $l) => $l->isRead())->count(),
            'finalCount' => $tb->finalQuestions()->count(),
            'finalAttempt' => $finalAttempt,
            'glossary' => $tb->glossary()->get(),
        ];
    }
}
