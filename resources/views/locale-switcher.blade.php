@php
    $locales = config('localization.locales', []);
    $showFlags = (bool) config('localization.show_flags', false);
    $flagsPath = config('localization.flags_path');
    $selectedIcon = config('localization.selected_icon');
    $current = app()->getLocale();
    $currentConfig = $locales[$current] ?? ['name' => strtoupper($current), 'native' => strtoupper($current)];
    $currentLabel = $currentConfig['native'] ?? ($currentConfig['name'] ?? strtoupper($current));

    // Resolve flags_path: support both absolute and relative (to base_path) paths.
    if (is_string($flagsPath) && trim($flagsPath) !== '') {
        $flagsPath = str_starts_with($flagsPath, DIRECTORY_SEPARATOR) || preg_match('#^[a-zA-Z]:[/\\\\]#', $flagsPath) ? $flagsPath : base_path(ltrim($flagsPath, '/\\'));
    }

    $getFlagSvg = static function (array $data, string $code) use ($flagsPath): ?string {
        // 1. If the locale defines a 'flag' key with inline SVG or a file name, try that first.
        $flagValue = $data['flag'] ?? null;
        if (is_string($flagValue) && trim($flagValue) !== '') {
            $flagValue = trim($flagValue);

            // If it looks like inline SVG markup, return it directly.
            if (str_starts_with($flagValue, '<')) {
                return $flagValue;
            }

            // Otherwise treat it as a filename inside the flags_path directory.
            if (is_string($flagsPath) && trim($flagsPath) !== '') {
                $path = rtrim($flagsPath, '/\\') . DIRECTORY_SEPARATOR . $flagValue;
                if (is_file($path) && ($svg = @file_get_contents($path)) !== false && trim($svg) !== '') {
                    return $svg;
                }
            }
        }

        // 2. Auto-detect by country code / locale code inside flags_path.
        $country = $data['country'] ?? ($data['country_code'] ?? null);
        $candidates = array_values(array_unique(array_filter([is_string($country) ? strtolower(trim($country)) : null, strtolower($code)])));

        if (is_string($flagsPath) && trim($flagsPath) !== '') {
            foreach ($candidates as $c) {
                $path = rtrim($flagsPath, '/\\') . DIRECTORY_SEPARATOR . $c . '.svg';
                if (is_file($path) && ($svg = @file_get_contents($path)) !== false && trim($svg) !== '') {
                    return $svg;
                }
            }
        }

        // 3. Fall back to package Blade views (flags/*.blade.php).
        foreach ($candidates as $c) {
            $view = 'filament-language-switch::flags.' . $c;
            if (view()->exists($view)) {
                return view($view)->render();
            }
        }

        return null;
    };

    $currentFlag = $showFlags ? $getFlagSvg($currentConfig, $current) : null;
@endphp

@if (count($locales) > 1)
    <x-filament::dropdown placement="bottom-end" teleport>
        <x-slot name="trigger">
            <button type="button" aria-label="Switch Language" class="fi-topbar-item-btn" style="display: flex; align-items: center; gap: 0.5rem; border-radius: 0.5rem; padding: 0.375rem 0.625rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; border: none; background: transparent;" title="Switch Language">
                @if ($currentFlag)
                    <span style="display: inline-flex; width: 16px; height: 16px; flex-shrink: 0; align-items: center; justify-content: center; overflow: hidden;">
                        {!! $currentFlag !!}
                    </span>
                @endif
                <span style="font-size: 0.875rem; font-weight: 600;">
                    {{ $currentLabel }}
                </span>
                <x-filament::icon icon="heroicon-m-chevron-down" style="width: 16px; height: 16px;" />
            </button>
        </x-slot>

        <x-filament::dropdown.list>
            @foreach ($locales as $code => $data)
                @php
                    $country = $data['country'] ?? ($data['country_code'] ?? null);
                    $localeName = $data['native'] ?? ($data['name'] ?? strtoupper($code));
                    $isSelected = $current === $code;
                    $flag = $showFlags ? $getFlagSvg($data, $code) : null;
                @endphp

                <x-filament::dropdown.list.item :href="route('locale.switch', $code)" tag="a" :color="$isSelected ? 'primary' : 'gray'">
                    <div style="display: flex; width: 100%; align-items: center; justify-content: space-between; gap: 0.75rem;">
                        <div style="display: flex; align-items: center; gap: 0.625rem;">
                            @if ($showFlags)
                                <span style="display: inline-flex; width: 16px; height: 16px; flex-shrink: 0; align-items: center; justify-content: center; overflow: hidden;">
                                    @if ($flag)
                                        {!! $flag !!}
                                    @endif
                                </span>
                            @endif
                            <span style="font-size: 0.875rem; font-weight: {{ $isSelected ? '600' : '500' }};">
                                {{ $localeName }}@if (!empty($country))
                                    <span style="opacity: 0.75;">({{ $country }})</span>
                                @endif
                            </span>
                        </div>
                        @if ($isSelected)
                            @if ($selectedIcon)
                                <x-filament::icon :icon="$selectedIcon" style="margin-inline-start: auto; width: 1rem; height: 1rem; flex-shrink: 0; color: var(--primary-500);" />
                            @else
                                <span style="margin-inline-start: auto; width: 0.5rem; height: 0.5rem; flex-shrink: 0; border-radius: 9999px; background: var(--primary-500)"></span>
                            @endif
                        @endif
                    </div>
                </x-filament::dropdown.list.item>
            @endforeach
        </x-filament::dropdown.list>
    </x-filament::dropdown>
@endif
