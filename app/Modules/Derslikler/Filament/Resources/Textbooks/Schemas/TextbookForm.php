<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\Schemas;

use App\Modules\Derslikler\Models\Textbook;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TextbookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dərslik')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Ad')
                            ->placeholder('WebSocket')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('subtitle')
                            ->label('Alt başlıq')
                            ->placeholder('PHP developer üçün praktik dərslik')
                            ->maxLength(255),
                        // Sərbəst yazı + əvvəlki mövzulardan təklif (yeni mövzu da yazmaq olar)
                        TextInput::make('category')
                            ->label('Mövzu')
                            ->placeholder('PHP')
                            ->maxLength(255)
                            ->datalist(fn () => Textbook::query()
                                ->whereNotNull('category')
                                ->distinct()
                                ->orderBy('category')
                                ->pluck('category')
                                ->all()),
                        TextInput::make('sort')
                            ->label('Sıra')
                            ->numeric()
                            ->default(0),
                        Textarea::make('description')
                            ->label('Təsvir')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('cover')
                            ->label('Örtük şəkli')
                            ->image()
                            ->disk('public')
                            ->directory('derslikler/covers')
                            ->helperText('Yalnız şəkil (kitabın üz qabığı). Word faylından dərslik yaratmaq üçün yuxarıdakı "Word-dan import" düyməsini istifadə edin.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
