<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\Pages;

use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;
use Filament\Resources\Pages\EditRecord;

class EditTextbook extends EditRecord
{
    protected static string $resource = TextbookResource::class;

    public function getBreadcrumb(): string
    {
        return 'Redaktə';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('Dərsliyə bax')
                ->icon(Heroicon::OutlinedBookOpen)
                ->url(TextbookResource::getUrl('view', ['record' => $this->getRecord()])),
            DeleteAction::make()->label('Sil'),
        ];
    }
}
