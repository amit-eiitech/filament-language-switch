@php
    $locales = config('localization.locales', []);
    $current = app()->getLocale();
    $currentConfig = $locales[$current] ?? [
        'name' => strtoupper($current),
        'native' => strtoupper($current),
        'flag' => '🌐',
    ];
@endphp

@if (count($locales) > 1)
    <x-filament::dropdown placement="bottom-end" teleport>
        <x-slot name="trigger">
            <button type="button" aria-label="Switch Language" class="fi-topbar-item-btn flex items-center gap-x-2 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-500/10 focus-visible:outline-none dark:text-gray-200 dark:hover:bg-white/10" title="Switch Language">
                <span class="text-base leading-none">{{ $currentConfig['flag'] ?? '🌐' }}</span>
                <span class="hidden sm:inline font-bold uppercase tracking-wider text-[11px]">{{ $current }}</span>
                <x-filament::icon icon="heroicon-m-chevron-down" class="h-4 w-4 text-gray-400 dark:text-gray-500" />
            </button>
        </x-slot>

        <x-filament::dropdown.list>
            @foreach ($locales as $code => $data)
                <x-filament::dropdown.list.item :href="route('locale.switch', $code)" tag="a" :color="$current === $code ? 'primary' : 'gray'" :badge="$current === $code ? '✓' : null" :badge-color="$current === $code ? 'primary' : null">
                    <div class="flex items-center gap-x-2.5">
                        <span class="text-base leading-none">{{ $data['flag'] ?? '🌐' }}</span>
                        <span class="flex-1 text-left font-medium">
                            {{ $data['native'] ?? $data['name'] }}
                        </span>
                    </div>
                </x-filament::dropdown.list.item>
            @endforeach
        </x-filament::dropdown.list>
    </x-filament::dropdown>
@endif
