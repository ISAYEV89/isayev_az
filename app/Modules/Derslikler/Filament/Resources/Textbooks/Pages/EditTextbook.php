<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\Pages;

use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
use Filament\Actions\DeleteAction;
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
            DeleteAction::make()->label('Sil'),
        ];
    }
}
