{{-- Yuxarı paneldə açıq/tünd rejim seçimi (Filament-in öz mexanizmi ilə: localStorage + "theme-changed" hadisəsi) --}}
<div
    x-data="{ theme: localStorage.getItem('filament:theme:mode') || @js(filament()->getDefaultThemeMode()->value) }"
    class="isy-theme-toggle"
    role="group"
    aria-label="Rəng rejimi"
>
    <button type="button" title="Açıq (ağ)" x-on:click="theme = 'light'; $dispatch('theme-changed', 'light')"
            x-bind:class="{ 'is-on': theme === 'light' }">
        {{ \Filament\Support\generate_icon_html(\Filament\Support\Icons\Heroicon::OutlinedSun) }}
    </button>
    <button type="button" title="Tünd" x-on:click="theme = 'dark'; $dispatch('theme-changed', 'dark')"
            x-bind:class="{ 'is-on': theme === 'dark' }">
        {{ \Filament\Support\generate_icon_html(\Filament\Support\Icons\Heroicon::OutlinedMoon) }}
    </button>
</div>
