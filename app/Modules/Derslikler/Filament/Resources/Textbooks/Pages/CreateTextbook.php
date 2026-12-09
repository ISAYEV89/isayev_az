<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\Pages;

use App\Modules\Derslikler\Filament\Resources\Textbooks\Actions\ImportDocxAction;
use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTextbook extends CreateRecord
{
    protected static string $resource = TextbookResource::class;

    protected static ?string $title = 'Yeni dərslik';

    public function getBreadcrumb(): string
    {
        return 'Yeni';
    }

    /** Word faylı varsa, formu doldurmaq əvəzinə birbaşa import etmək olar */
    protected function getHeaderActions(): array
    {
        return [
            ImportDocxAction::make()->color('primary'),
        ];
    }

    /** Yaradandan sonra dərsliyin öz səhifəsinə keç (dərs əlavə etmək üçün) */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
