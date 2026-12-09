<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\RelationManagers;

use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
use App\Modules\Derslikler\Models\Lesson;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LessonsRelationManager extends RelationManager
{
    protected static string $relationship = 'lessons';

    protected static ?string $title = 'Dərslər';

    protected static ?string $modelLabel = 'dərs';

    protected static ?string $pluralModelLabel = 'dərslər';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(4)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Başlıq')
                            ->placeholder('Dərs 1. HTTP və WebSocket fərqi')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(2),
                        Select::make('kind')
                            ->label('Növ')
                            ->options(Lesson::KINDS)
                            ->default('lesson')
                            ->required(),
                        TextInput::make('sort')
                            ->label('Sıra')
                            ->numeric()
                            ->default(fn () => ($this->getOwnerRecord()->lessons()->max('sort') ?? 0) + 1),
                    ]),
                RichEditor::make('content')
                    ->label('Dərsin mətni')
                    ->columnSpanFull()
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('derslikler/images'),
                Textarea::make('summary')
                    ->label('Xülasə')
                    ->rows(4)
                    ->columnSpanFull(),
                Textarea::make('homework')
                    ->label('Ev tapşırığı')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->defaultSort('sort')
            ->reorderable('sort')
            ->paginated(false)
            ->columns([
                IconColumn::make('read_at')
                    ->label('')
                    ->state(fn (Lesson $record) => $record->isRead())
                    ->boolean()
                    ->trueIcon(Heroicon::OutlinedCheckCircle)
                    ->falseIcon(Heroicon::OutlinedMinusCircle)
                    ->width('1%'),
                TextColumn::make('title')
                    ->label('Dərs')
                    ->searchable(),
                TextColumn::make('kind')
                    ->label('Növ')
                    ->formatStateUsing(fn (string $state) => Lesson::KINDS[$state] ?? $state)
                    ->badge()
                    ->color('gray'),
                TextColumn::make('questions_count')
                    ->label('Test sualı')
                    ->counts('questions')
                    ->alignCenter(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Yeni dərs')
                    ->slideOver(),
            ])
            ->recordActions([
                Action::make('read')
                    ->label('Oxu')
                    ->icon(Heroicon::OutlinedBookOpen)
                    ->color('primary')
                    ->url(fn (Lesson $record) => TextbookResource::getUrl('read', [
                        'record' => $this->getOwnerRecord(),
                        'lesson' => $record,
                    ])),
                Action::make('toggleRead')
                    ->label(fn (Lesson $record) => $record->isRead() ? 'Oxunmayıb et' : 'Oxudum')
                    ->icon(Heroicon::OutlinedCheck)
                    ->color(fn (Lesson $record) => $record->isRead() ? 'gray' : 'success')
                    ->action(fn (Lesson $record) => $record->update([
                        'read_at' => $record->isRead() ? null : now(),
                    ])),
                EditAction::make()->slideOver(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
