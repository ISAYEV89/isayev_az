<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * Dərslik lüğəti: termin + izah.
 */
class GlossaryRelationManager extends RelationManager
{
    protected static string $relationship = 'glossary';

    protected static ?string $title = 'Lüğət';

    protected static ?string $modelLabel = 'termin';

    protected static ?string $pluralModelLabel = 'terminlər';

    public static function getBadge(Model $ownerRecord, string $pageClass): ?string
    {
        return (string) $ownerRecord->glossary()->count();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('term')
                    ->label('Termin')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('definition')
                    ->label('İzah')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('term')
            ->defaultSort('term')
            ->paginated([25, 50, 100])
            ->emptyStateHeading('Lüğət boşdur')
            ->emptyStateDescription('Terminləri "Yeni termin" ilə əlavə edin.')
            ->columns([
                TextColumn::make('term')
                    ->label('Termin')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('definition')
                    ->label('İzah')
                    ->wrap()
                    ->searchable(),
            ])
            ->headerActions([
                CreateAction::make()->label('Yeni termin'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}
