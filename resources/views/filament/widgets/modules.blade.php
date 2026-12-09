<x-filament-widgets::widget>
    <div class="isy-hello">
        <h2>Xoş gəldin, {{ $name }}</h2>
        <span class="isy-meta">{{ now()->translatedFormat('j F Y, l') }}</span>
    </div>

    @if ($next)
        <div class="isy-section-title">Davam et</div>
        <a class="isy-card" style="margin-bottom: 20px; max-width: 520px"
           href="{{ \App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource::getUrl('read', ['record' => $next->textbook_id, 'lesson' => $next->id]) }}" wire:navigate>
            <div class="isy-card-head">
                <span class="isy-icon">{{ \Filament\Support\generate_icon_html(\Filament\Support\Icons\Heroicon::OutlinedPlay) }}</span>
                <div>
                    <div class="isy-title">{{ $next->title }}</div>
                    <div class="isy-meta">{{ $next->textbook->title }} · {{ $next->textbook->progressPercent() }}%</div>
                </div>
            </div>
        </a>
    @endif

    <div class="isy-section-title">Bölmələr</div>
    <div class="isy-grid">
        @foreach ($modules as $m)
            @if ($m['route'])
                <a class="isy-card" href="{{ route($m['route']) }}" wire:navigate>
            @else
                <div class="isy-card is-soon">
            @endif
                <div class="isy-card-head">
                    <span class="isy-icon">{{ \Filament\Support\generate_icon_html($m['icon']) }}</span>
                    <div class="isy-title">{{ $m['label'] }}</div>
                    <span class="isy-count">{{ $counts[$m['key']] ?? ($m['route'] ? '' : 'tezliklə') }}</span>
                </div>
                <div class="isy-meta">{{ $m['desc'] }}</div>
            @if ($m['route'])
                </a>
            @else
                </div>
            @endif
        @endforeach
    </div>
</x-filament-widgets::widget>
