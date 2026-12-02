@php
    /** @var \App\Modules\Derslikler\Models\Textbook $record */
    $record = $getRecord();
    $total = $record->lessons_count ?? $record->lessons()->count();
    $read = $record->lessons()->whereNotNull('read_at')->count();
    $pct = $total ? (int) round($read / $total * 100) : 0;
    $done = $total > 0 && $read === $total;
@endphp

<div class="isy-card">
    @if ($record->cover)
        <div class="isy-cover" style="background-image: url('{{ \Illuminate\Support\Facades\Storage::disk('public')->url($record->cover) }}')"></div>
    @endif

    <div class="isy-title">{{ $record->title }}</div>
    <div class="isy-meta">
        {{ $record->category ?: 'Mövzusuz' }} · {{ $total }} dərs
    </div>

    <div class="isy-bar {{ $done ? 'is-done' : '' }}"><i style="width: {{ $pct }}%"></i></div>

    <div class="isy-progress-text {{ $done ? 'is-done' : '' }}">
        @if ($total === 0)
            Dərs əlavə edilməyib
        @elseif ($done)
            Bitib
        @elseif ($read === 0)
            Başlanmayıb
        @else
            {{ $read }}/{{ $total }} dərs · {{ $pct }}%
        @endif
    </div>
</div>
