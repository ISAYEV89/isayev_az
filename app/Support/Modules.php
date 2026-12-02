<?php

namespace App\Support;

use Filament\Support\Icons\Heroicon;

/**
 * Saytın bütün modullarının siyahısı (bir yerdə).
 * Menyu və idarəetmə panelindəki kartlar buradan qurulur.
 * Modul hazır olanda 'route' yazılır; null olanlar "tezliklə" kimi görünür.
 */
class Modules
{
    public static function all(): array
    {
        return [
            ['key' => 'derslikler', 'label' => 'Dərsliklər', 'icon' => Heroicon::OutlinedAcademicCap, 'desc' => 'Dərs-dərs oxu və test', 'route' => 'filament.admin.resources.derslikler.index', 'sort' => 10],
            ['key' => 'kitablar', 'label' => 'Kitablar', 'icon' => Heroicon::OutlinedBookOpen, 'desc' => 'Oxuduğum kitab və məqalələr', 'route' => null, 'sort' => 20],
            ['key' => 'plan', 'label' => 'Gündəlik plan', 'icon' => Heroicon::OutlinedCalendarDays, 'desc' => 'Günün işləri, saatlarla', 'route' => null, 'sort' => 30],
            ['key' => 'tapsiriqlar', 'label' => 'Tapşırıqlar', 'icon' => Heroicon::OutlinedCheckCircle, 'desc' => 'Ediləcək işlər', 'route' => null, 'sort' => 40],
            ['key' => 'qeydler', 'label' => 'Qeyd dəftəri', 'icon' => Heroicon::OutlinedDocumentText, 'desc' => 'Sərbəst qeydlər', 'route' => null, 'sort' => 50],
            ['key' => 'ingilis', 'label' => 'İngilis dili', 'icon' => Heroicon::OutlinedLanguage, 'desc' => 'Sözlər, qrammatika, dərslər', 'route' => null, 'sort' => 60],
            ['key' => 'kitab-yazma', 'label' => 'Kitab yazma', 'icon' => Heroicon::OutlinedPencilSquare, 'desc' => 'Fəsillər, qeydlər, qaynaqlar', 'route' => null, 'sort' => 70],
            ['key' => 'markalar', 'label' => 'Poçt markaları', 'icon' => Heroicon::OutlinedEnvelope, 'desc' => 'Azərbaycan markaları', 'route' => null, 'sort' => 80],
            ['key' => 'secere', 'label' => 'Şəcərə', 'icon' => Heroicon::OutlinedUserGroup, 'desc' => 'Ailə şəcərə ağacı', 'route' => null, 'sort' => 90],
        ];
    }

    /** Hələ qurulmamış modullar (menyuda "tezliklə") */
    public static function upcoming(): array
    {
        return array_values(array_filter(self::all(), fn ($m) => $m['route'] === null));
    }
}
