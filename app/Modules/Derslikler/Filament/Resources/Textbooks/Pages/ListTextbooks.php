<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\Pages;

use App\Modules\Derslikler\Filament\Resources\Textbooks\Actions\ImportDocxAction;
use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
use Filament\Actions\CreateAction;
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
            ImportDocxAction::make(),
            CreateAction::make()
                ->label('Yeni dərslik')
                ->icon(Heroicon::OutlinedPlus),
        ];
    }
}
