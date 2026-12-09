@php
    use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
@endphp

<x-filament-panels::page>
    <div class="isy-read">
        <div class="isy-read-meta">
            <span class="isy-meta">{{ $tb->title }} · {{ $position }}/{{ $total }}</span>
            <button type="button" wire:click="toggleRead" class="isy-chip {{ $lesson->isRead() ? 'is-on' : '' }}">
                {{ $lesson->isRead() ? '✓ Oxunub' : 'Oxunmayıb' }}
            </button>
        </div>

        {{-- Dərsin mətni (rəngli kod və "Kopyala" düymələri JS ilə əlavə olunur) --}}
        <article class="isy-prose" wire:ignore x-data x-init="window.isyEnhance && window.isyEnhance($el)">
            @if (filled($lesson->content))
                {!! $lesson->content !!}
            @else
                <p class="isy-meta">Bu dərsin mətni hələ yazılmayıb.</p>
            @endif
        </article>

        @if (filled($lesson->summary))
            <div class="isy-box">
                <div class="isy-box-title">Xülasə</div>
                <ul>
                    @foreach (preg_split('/\R+/', trim($lesson->summary)) as $line)
                        <li>{{ ltrim($line, "•-* \t") }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (filled($lesson->homework))
            <div class="isy-box is-homework">
                <div class="isy-box-head">
                    <div class="isy-box-title">Ev tapşırığı</div>
                    <button type="button" wire:click="toggleHomework" class="isy-chip {{ $lesson->homework_done_at ? 'is-on' : '' }}">
                        {{ $lesson->homework_done_at ? '✓ Etdim' : 'Etdim' }}
                    </button>
                </div>
                <div style="white-space: pre-line">{{ $lesson->homework }}</div>
            </div>
        @endif

        {{-- Öz qeydim --}}
        <div class="isy-box">
            <div class="isy-box-title">Mənim qeydim</div>
            <textarea wire:model="note" rows="4" class="isy-input" placeholder="Bu dərs haqqında öz qeydlərinizi yazın…"></textarea>
            <div style="margin-top: 8px">
                <x-filament::button size="sm" color="gray" wire:click="saveNote">Qeydi saxla</x-filament::button>
            </div>
        </div>

        {{-- Naviqasiya --}}
        <div class="isy-read-nav">
            <div>
                @if ($prev)
                    <x-filament::button color="gray" tag="a" icon="heroicon-o-arrow-left" wire:navigate
                        :href="TextbookResource::getUrl('read', ['record' => $tb, 'lesson' => $prev])">
                        Əvvəlki
                    </x-filament::button>
                @endif
            </div>
            <div style="display:flex; gap: 8px; flex-wrap: wrap; justify-content: flex-end">
                @if ($questionCount)
                    @if ($lastAttempt)
                        <span class="isy-meta" style="align-self:center">son test: {{ $lastAttempt->score }}/{{ $lastAttempt->total }}</span>
                    @endif
                    <x-filament::button wire:click="finish" icon="heroicon-o-check">
                        Oxudum, testə keç
                    </x-filament::button>
                @else
                    <x-filament::button wire:click="finish" icon="heroicon-o-check">
                        {{ $next ? 'Oxudum, növbəti dərs' : 'Oxudum' }}
                    </x-filament::button>
                @endif
                @if ($next)
                    <x-filament::button color="gray" tag="a" icon="heroicon-o-arrow-right" icon-position="after" wire:navigate
                        :href="TextbookResource::getUrl('read', ['record' => $tb, 'lesson' => $next])">
                        Növbəti
                    </x-filament::button>
                @endif
            </div>
        </div>
    </div>
</x-filament-panels::page>
