<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks;

use App\Modules\Derslikler\Filament\Resources\Textbooks\Pages\CreateTextbook;
use App\Modules\Derslikler\Filament\Resources\Textbooks\Pages\EditTextbook;
use App\Modules\Derslikler\Filament\Resources\Textbooks\Pages\ListTextbooks;
use App\Modules\Derslikler\Filament\Resources\Textbooks\Pages\ReadLesson;
use App\Modules\Derslikler\Filament\Resources\Textbooks\Pages\TakeQuiz;
use App\Modules\Derslikler\Filament\Resources\Textbooks\Pages\ViewTextbook;
use App\Modules\Derslikler\Filament\Resources\Textbooks\RelationManagers\GlossaryRelationManager;
use App\Modules\Derslikler\Filament\Resources\Textbooks\RelationManagers\LessonsRelationManager;
use App\Modules\Derslikler\Filament\Resources\Textbooks\RelationManagers\QuestionsRelationManager;
use App\Modules\Derslikler\Filament\Resources\Textbooks\Schemas\TextbookForm;
use App\Modules\Derslikler\Filament\Resources\Textbooks\Tables\TextbooksTable;
use App\Modules\Derslikler\Models\Textbook;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TextbookResource extends Resource
{
    protected static ?string $model = Textbook::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'Dərsliklər';

    protected static ?string $modelLabel = 'dərslik';

    protected static ?string $pluralModelLabel = 'dərsliklər';

    protected static ?string $slug = 'derslikler';

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return TextbookForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TextbooksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            LessonsRelationManager::class,
            QuestionsRelationManager::class,
            GlossaryRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTextbooks::route('/'),
            'create' => CreateTextbook::route('/create'),
            'view' => ViewTextbook::route('/{record}'),
            'edit' => EditTextbook::route('/{record}/edit'),
            'read' => ReadLesson::route('/{record}/ders/{lesson}'),
            'quiz' => TakeQuiz::route('/{record}/test/{lesson}'),
        ];
    }
}
