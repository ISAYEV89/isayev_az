<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\Tables;

use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
use App\Modules\Derslikler\Models\Textbook;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * Dərsliklər kart şəklində (mockup-dakı kimi): ad, mövzu, dərs sayı, irəliləyiş xətti.
 * Karta basanda dərslik açılır.
 */
class TextbooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->extraAttributes(['class' => 'isy-card-table'])
            ->defaultSort('sort')
            ->modifyQueryUsing(fn ($query) => $query->withCount('lessons'))
            // Karta basanda dərslik içi (oxu görünüşü) açılır; redaktə oradan
            ->recordUrl(fn (Textbook $record) => TextbookResource::getUrl('view', ['record' => $record]))
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            ->columns([
                View::make('derslikler::textbook-card'),
            ])
            ->searchable(['title', 'subtitle', 'category'])
            ->searchPlaceholder('Dərslik axtar')
            ->filters([
                SelectFilter::make('category')
                    ->label('Mövzu')
                    ->options(fn () => Textbook::query()
                        ->whereNotNull('category')
                        ->distinct()
                        ->pluck('category', 'category')),
            ])
            ->paginated([12, 24, 48])
            ->emptyStateHeading('Hələ dərslik yoxdur')
            ->emptyStateDescription('İlk dərsliyi yaradın və ya Word faylından import edin.')
            ->emptyStateIcon('heroicon-o-academic-cap');
    }
}
