<?php

namespace App\Filament\Widgets;

use App\Modules\Derslikler\Models\Lesson;
use App\Modules\Derslikler\Models\Textbook;
use App\Support\Modules;
use Filament\Widgets\Widget;

/**
 * İdarəetmə paneli: xoş gəldin, "davam et" və modul kartları.
 */
class ModulesWidget extends Widget
{
    protected string $view = 'filament.widgets.modules';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected function getViewData(): array
    {
        // Hər modul üçün qısa say (hazır olanlar üçün)
        $counts = [
            'derslikler' => Textbook::count() . ' dərslik',
        ];

        // Davam et: oxunmamış ilk dərs (son yenilənmiş dərslikdən)
        $next = Lesson::query()
            ->whereNull('read_at')
            ->whereHas('textbook')
            ->with('textbook')
            ->join('textbooks', 'textbooks.id', '=', 'lessons.textbook_id')
            ->orderByDesc('textbooks.updated_at')
            ->orderBy('lessons.sort')
            ->select('lessons.*')
            ->first();

        return [
            'modules' => Modules::all(),
            'counts' => $counts,
            'next' => $next,
            'name' => auth()->user()?->name,
        ];
    }
}
