<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\Pages;

use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListTextbooks extends ListRecords
{
    protected static string $resource = TextbookResource::class;

    public function getBreadcrumb(): ?string
    {
        return 'Siyahı';
    }

    protected function getHeaderActions(): array
    {
        return [
            // Word import növbəti addımda qurulacaq
            Action::make('import')
                ->label('Word-dan import')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->color('gray')
                ->action(fn () => Notification::make()
                    ->title('Word import növbəti addımda əlavə olunacaq')
                    ->info()
                    ->send()),
            CreateAction::make()
                ->label('Yeni dərslik')
                ->icon(Heroicon::OutlinedPlus),
        ];
    }
}
