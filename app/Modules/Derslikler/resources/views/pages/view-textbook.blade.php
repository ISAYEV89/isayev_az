@php
    use App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource;
    use App\Modules\Derslikler\Models\Lesson;
    $done = $lessons->count() > 0 && $readCount === $lessons->count();
@endphp

<x-filament-panels::page>
    {{-- İrəliləyiş --}}
    <div class="isy-card isy-tb-head">
        <div class="isy-tb-head-row">
            <div>
                <div class="isy-meta">{{ $tb->category ?: 'Mövzusuz' }} · {{ $lessons->count() }} dərs</div>
                <div class="isy-progress-text {{ $done ? 'is-done' : '' }}" style="margin-top: 4px">
                    @if ($lessons->isEmpty())
                        Dərs əlavə edilməyib — "Redaktə" bölməsindən əlavə edin.
                    @elseif ($done)
                        Bütün dərslər oxunub ✓
                    @else
                        {{ $readCount }}/{{ $lessons->count() }} dərs oxunub · {{ $progress }}%
                    @endif
                </div>
            </div>
            @if ($finalCount)
                <div class="isy-meta" style="text-align: right">
                    Yekun test: {{ $finalCount }} sual
                    @if ($finalAttempt)
                        <br><span class="isy-score {{ $finalAttempt->score === $finalAttempt->total ? 'is-full' : '' }}">son nəticə {{ $finalAttempt->score }}/{{ $finalAttempt->total }}</span>
                    @endif
                </div>
            @endif
        </div>
        <div class="isy-bar {{ $done ? 'is-done' : '' }}"><i style="width: {{ $progress }}%"></i></div>
        @if ($tb->description)
            <div class="isy-meta" style="margin-top: 10px; white-space: pre-line">{{ $tb->description }}</div>
        @endif
    </div>

    {{-- Dərslər --}}
    <div class="isy-lessons">
        @php $n = 0; @endphp
        @foreach ($lessons as $lesson)
            @php
                $attempt = $lesson->attempts->first();
                if ($lesson->kind === 'lesson') { $n++; }
                $isNext = $next && $next->id === $lesson->id;
            @endphp
            <a class="isy-lesson {{ $lesson->isRead() ? 'is-read' : '' }} {{ $isNext ? 'is-next' : '' }}"
               href="{{ TextbookResource::getUrl('read', ['record' => $tb, 'lesson' => $lesson]) }}" wire:navigate>
                <span class="isy-lesson-mark">
                    @if ($lesson->isRead())
                        {{ \Filament\Support\generate_icon_html(\Filament\Support\Icons\Heroicon::Check) }}
                    @else
                        {{ $lesson->kind === 'lesson' ? $n : mb_substr(Lesson::KINDS[$lesson->kind] ?? '•', 0, 1) }}
                    @endif
                </span>
                <span class="isy-lesson-title">
                    {{ $lesson->title }}
                    @if ($isNext)
                        <span class="isy-pill">{{ $readCount ? 'davam et' : 'buradan başla' }}</span>
                    @endif
                </span>
                <span class="isy-lesson-side">
                    @if ($lesson->homework && $lesson->homework_done_at)
                        <span class="isy-meta" title="Ev tapşırığı edilib">📝✓</span>
                    @endif
                    @if ($attempt)
                        <span class="isy-score {{ $attempt->score === $attempt->total ? 'is-full' : '' }}">{{ $attempt->score }}/{{ $attempt->total }}</span>
                    @elseif ($lesson->questions_count)
                        <span class="isy-meta">{{ $lesson->questions_count }} sual</span>
                    @endif
                </span>
            </a>
        @endforeach
    </div>

    {{-- Lüğət --}}
    @if ($glossary->isNotEmpty())
        <div x-data="{ open: false, q: '' }" class="isy-card">
            <button type="button" class="isy-glossary-toggle" @click="open = !open">
                <span class="isy-title">Lüğət</span>
                <span class="isy-meta">{{ $glossary->count() }} termin</span>
                <span class="isy-meta" style="margin-left:auto" x-text="open ? 'bağla' : 'aç'"></span>
            </button>
            <div x-show="open" x-cloak style="margin-top: 12px">
                <input type="search" x-model="q" placeholder="Termin axtar" class="isy-input">
                <dl class="isy-glossary">
                    @foreach ($glossary as $term)
                        <div x-show="!q || @js(mb_strtolower($term->term . ' ' . $term->definition)).includes(q.toLowerCase())">
                            <dt>{{ $term->term }}</dt>
                            <dd>{{ $term->definition }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    @endif
</x-filament-panels::page>
