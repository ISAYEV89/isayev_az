@php
    use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
    $total = $questions->count();
    $letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
@endphp

<x-filament-panels::page>
    <div class="isy-quiz">
        @if (! $finished)
            @php $chosen = $answers[$current->id] ?? null; @endphp

            <div class="isy-read-meta">
                <span class="isy-meta">Sual {{ $index + 1 }} / {{ $total }}</span>
            </div>
            <div class="isy-bar"><i style="width: {{ (int) round($index / max($total, 1) * 100) }}%"></i></div>

            <div class="isy-card" style="margin-top: 14px">
                <div class="isy-quiz-q">{{ $current->question }}</div>

                <div class="isy-options">
                    @foreach ($current->options as $i => $option)
                        <button type="button" wire:click="choose({{ $i }})"
                                class="isy-option {{ $chosen === $i ? 'is-chosen' : '' }}">
                            <span class="isy-option-letter">{{ $letters[$i] ?? $i + 1 }}</span>
                            <span>{{ $option }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="isy-read-nav">
                <div>
                    @if ($index > 0)
                        <x-filament::button color="gray" icon="heroicon-o-arrow-left" wire:click="previousQuestion">Əvvəlki</x-filament::button>
                    @endif
                </div>
                <x-filament::button wire:click="nextQuestion" :disabled="$chosen === null"
                    icon="heroicon-o-arrow-right" icon-position="after">
                    {{ $index + 1 < $total ? 'Növbəti sual' : 'Bitir' }}
                </x-filament::button>
            </div>
        @else
            @php $full = $score === $total; @endphp

            <div class="isy-card isy-result {{ $full ? 'is-full' : '' }}">
                <div class="isy-result-score">{{ $score }} / {{ $total }}</div>
                <div class="isy-meta">
                    @if ($full)
                        Əla! Hamısı düzdür.
                    @elseif ($score >= $total * 0.7)
                        Yaxşı nəticə. Səhvlərə aşağıda baxın.
                    @else
                        Dərsi bir də nəzərdən keçirmək faydalı olar.
                    @endif
                </div>
                <div style="display:flex; gap:8px; justify-content:center; flex-wrap: wrap; margin-top: 14px">
                    <x-filament::button color="gray" icon="heroicon-o-arrow-path" wire:click="restart">Yenidən</x-filament::button>
                    @if ($lesson)
                        <x-filament::button color="gray" tag="a" wire:navigate
                            :href="TextbookResource::getUrl('read', ['record' => $tb, 'lesson' => $lesson])">Dərsə qayıt</x-filament::button>
                    @endif
                    @if ($nextLesson)
                        <x-filament::button tag="a" icon="heroicon-o-arrow-right" icon-position="after" wire:navigate
                            :href="TextbookResource::getUrl('read', ['record' => $tb, 'lesson' => $nextLesson])">Növbəti dərs</x-filament::button>
                    @else
                        <x-filament::button tag="a" wire:navigate
                            :href="TextbookResource::getUrl('view', ['record' => $tb])">Dərslərin siyahısı</x-filament::button>
                    @endif
                </div>
            </div>

            <div class="isy-section-title" style="margin-top: 18px">Cavablar</div>
            @foreach ($questions as $qi => $q)
                @php $a = $answers[$q->id] ?? null; $ok = $a === $q->correct_option; @endphp
                <div class="isy-card isy-review {{ $ok ? 'is-ok' : 'is-bad' }}">
                    <div class="isy-quiz-q" style="font-size: 15px">{{ $qi + 1 }}. {{ $q->question }}</div>
                    <div class="isy-options">
                        @foreach ($q->options as $i => $option)
                            <div class="isy-option is-static {{ $i === $q->correct_option ? 'is-correct' : '' }} {{ $i === $a && ! $ok ? 'is-wrong' : '' }}">
                                <span class="isy-option-letter">{{ $letters[$i] ?? $i + 1 }}</span>
                                <span>{{ $option }}</span>
                                @if ($i === $q->correct_option)
                                    <span class="isy-option-tag">düzgün</span>
                                @elseif ($i === $a)
                                    <span class="isy-option-tag">sizin cavab</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @if ($q->explanation)
                        <div class="isy-meta" style="margin-top: 8px">💡 {{ $q->explanation }}</div>
                    @endif
                </div>
            @endforeach
        @endif

        @if ($history->isNotEmpty())
            <div class="isy-meta" style="margin-top: 18px">
                Əvvəlki nəticələr:
                @foreach ($history as $h)
                    <span class="isy-score {{ $h->score === $h->total ? 'is-full' : '' }}">{{ $h->score }}/{{ $h->total }}</span>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-panels::page>
