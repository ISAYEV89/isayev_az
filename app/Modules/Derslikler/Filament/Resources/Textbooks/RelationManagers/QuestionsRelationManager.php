<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\RelationManagers;

use App\Modules\Derslikler\Models\Lesson;
use App\Modules\Derslikler\Models\Question;
use App\Modules\Derslikler\Models\Textbook;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * Test sualları: hər dərsin öz testi + dərsliyin yekun testi (dərs seçilməyəndə).
 */
class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'Test sualları';

    protected static ?string $modelLabel = 'sual';

    protected static ?string $pluralModelLabel = 'suallar';

    public static function getBadge(Model $ownerRecord, string $pageClass): ?string
    {
        return (string) $ownerRecord->questions()->count();
    }

    protected function lessonOptions(): array
    {
        return $this->getOwnerRecord()->lessons()->pluck('title', 'id')->all();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('lesson_id')
                    ->label('Dərs')
                    ->options(fn () => $this->lessonOptions())
                    ->placeholder('Yekun test (bütün dərslik üzrə)')
                    ->columnSpanFull(),
                Textarea::make('question')
                    ->label('Sual')
                    ->required()
                    ->rows(2)
                    ->columnSpanFull(),
                Repeater::make('options')
                    ->label('Variantlar')
                    ->simple(TextInput::make('text')->required())
                    ->minItems(2)
                    ->maxItems(6)
                    ->default(['', '', '', ''])
                    ->reorderable(false)
                    ->addActionLabel('Variant əlavə et')
                    ->live()
                    ->columnSpanFull(),
                Select::make('correct_option')
                    ->label('Düzgün variant')
                    ->required()
                    ->options(fn (Get $get) => collect($get('options') ?? [])
                        ->values()
                        ->mapWithKeys(fn ($text, $i) => [$i => chr(65 + $i) . ') ' . (is_array($text) ? ($text['text'] ?? '') : $text)])
                        ->all()),
                TextInput::make('sort')
                    ->label('Sıra')
                    ->numeric()
                    ->default(0),
                Textarea::make('explanation')
                    ->label('İzah (nəticədə göstərilir)')
                    ->rows(2)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('question')
            ->modifyQueryUsing(fn ($query) => $query->with('lesson'))
            ->defaultSort('sort')
            ->paginated([25, 50, 100])
            ->emptyStateHeading('Hələ sual yoxdur')
            ->emptyStateDescription('"Yeni sual" ilə əlavə edin və ya Claude-un hazırladığı JSON-u yapışdırın.')
            ->columns([
                TextColumn::make('lesson.title')
                    ->label('Dərs')
                    ->placeholder('Yekun test')
                    ->badge()
                    ->color(fn (Question $record) => $record->lesson_id ? 'gray' : 'warning')
                    ->limit(30),
                TextColumn::make('question')
                    ->label('Sual')
                    ->wrap()
                    ->limit(120)
                    ->searchable(),
                TextColumn::make('correct_option')
                    ->label('Cavab')
                    ->formatStateUsing(fn (Question $record) => chr(65 + (int) $record->correct_option) . ') ' . ($record->options[$record->correct_option] ?? '—'))
                    ->limit(40)
                    ->color('success'),
            ])
            ->filters([
                SelectFilter::make('lesson_id')
                    ->label('Dərs')
                    ->options(fn () => $this->lessonOptions()),
            ])
            ->headerActions([
                $this->importJsonAction(),
                CreateAction::make()->label('Yeni sual')->slideOver(),
            ])
            ->recordActions([
                EditAction::make()->slideOver(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    /**
     * Claude-un hazırladığı sualları JSON kimi yapışdırıb bir dəfəyə əlavə etmək.
     * Format: [{"lesson": 1 | "Dərs 1. ..." | null, "question": "...", "options": ["..",".."], "correct": 0, "explanation": "..."}]
     * "lesson": rəqəm = siyahıdakı sıra (1-dən), mətn = dərsin adı, null = yekun test.
     */
    protected function importJsonAction(): Action
    {
        return Action::make('importJson')
            ->label('JSON-dan əlavə et')
            ->icon(Heroicon::OutlinedClipboardDocumentList)
            ->color('gray')
            ->modalHeading('Sualları JSON-dan əlavə et')
            ->modalDescription('Claude-un hazırladığı sual siyahısını buraya yapışdırın. "lesson": dərsin sırası (1, 2, …) və ya adı; boş/null — yekun test.')
            ->schema([
                Textarea::make('json')
                    ->label('JSON')
                    ->rows(14)
                    ->required()
                    ->placeholder('[{"lesson": 1, "question": "…", "options": ["…", "…", "…", "…"], "correct": 0, "explanation": "…"}]'),
            ])
            ->action(function (array $data): void {
                $items = json_decode($data['json'], true);

                if (! is_array($items)) {
                    Notification::make()->title('JSON oxunmadı')->body(json_last_error_msg())->danger()->send();

                    return;
                }

                /** @var Textbook $tb */
                $tb = $this->getOwnerRecord();
                $lessons = $tb->lessons()->get()->values();
                $added = 0;
                $skipped = 0;

                foreach ($items as $i => $item) {
                    $options = array_values(array_filter((array) ($item['options'] ?? []), fn ($o) => filled($o)));
                    $correct = (int) ($item['correct'] ?? $item['correct_option'] ?? -1);

                    if (blank($item['question'] ?? null) || count($options) < 2 || ! isset($options[$correct])) {
                        $skipped++;

                        continue;
                    }

                    $ref = $item['lesson'] ?? null;
                    $lesson = match (true) {
                        is_int($ref) || (is_string($ref) && ctype_digit($ref)) => $lessons->get((int) $ref - 1),
                        is_string($ref) && $ref !== '' => $lessons->first(fn (Lesson $l) => mb_strtolower(trim($l->title)) === mb_strtolower(trim($ref))),
                        default => null,
                    };

                    if ($ref !== null && $ref !== '' && ! $lesson) {
                        $skipped++;

                        continue;
                    }

                    $tb->questions()->create([
                        'lesson_id' => $lesson?->id,
                        'question' => trim($item['question']),
                        'options' => $options,
                        'correct_option' => $correct,
                        'explanation' => $item['explanation'] ?? null,
                        'sort' => $i + 1,
                    ]);
                    $added++;
                }

                Notification::make()
                    ->title("{$added} sual əlavə olundu")
                    ->body($skipped ? "{$skipped} sual buraxıldı (natamam və ya dərs tapılmadı)." : null)
                    ->success()
                    ->send();
            });
    }
}
