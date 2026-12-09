<?php

namespace App\Modules\Derslikler\Filament\Resources\Textbooks\Actions;

use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
use App\Modules\Derslikler\Models\Textbook;
use App\Modules\Derslikler\Support\DocxImporter;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Throwable;

/**
 * "Word-dan import" düyməsi: .docx faylından dərslik (dərslər + lüğət) yaradır.
 * Siyahı və "Yeni dərslik" səhifələrində istifadə olunur.
 */
class ImportDocxAction
{
    public static function make(): Action
    {
        return Action::make('import')
            ->label('Word-dan import')
            ->icon(Heroicon::OutlinedArrowUpTray)
            ->color('gray')
            ->modalHeading('Word (.docx) faylından dərslik yarat')
            ->modalDescription('"Başlıq 1" (Heading 1) = dərs, "Başlıq 2" = bölmə. Kod blokları, cədvəllər, xülasə, ev tapşırığı və lüğət avtomatik tanınır.')
            ->modalSubmitActionLabel('Import et')
            ->schema([
                FileUpload::make('file')
                    ->label('Word faylı')
                    ->disk('local')
                    ->directory('derslikler/import')
                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                    ->maxSize(51200)
                    ->required(),
            ])
            ->action(function (array $data, Component $livewire): void {
                $disk = Storage::disk('local');

                try {
                    $parsed = (new DocxImporter())->parse($disk->path($data['file']));
                } catch (Throwable $e) {
                    Notification::make()->title('Import alınmadı')->body($e->getMessage())->danger()->send();

                    return;
                } finally {
                    $disk->delete($data['file']);
                }

                $textbook = DB::transaction(function () use ($parsed) {
                    $tb = Textbook::create([
                        'title' => $parsed['title'],
                        'subtitle' => $parsed['subtitle'],
                        'description' => $parsed['description'],
                    ]);

                    foreach ($parsed['lessons'] as $i => $lesson) {
                        $tb->lessons()->create($lesson + ['sort' => $i + 1]);
                    }

                    foreach ($parsed['glossary'] as $term) {
                        $tb->glossary()->create($term);
                    }

                    return $tb;
                });

                Notification::make()
                    ->title('Dərslik yaradıldı: ' . $textbook->title)
                    ->body(count($parsed['lessons']) . ' dərs' . ($parsed['glossary'] ? ', ' . count($parsed['glossary']) . ' lüğət termini' : '') . '.')
                    ->success()
                    ->send();

                $livewire->redirect(TextbookResource::getUrl('view', ['record' => $textbook]));
            });
    }
}
