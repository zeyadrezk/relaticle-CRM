<div class="space-y-2">
    @foreach($supportedLocales as $localeCode => $localeData)
        <a
            href="{{ url()->current() }}?locale={{ $localeCode }}"
            class="flex items-center gap-3 rounded-lg px-4 py-3 transition hover:bg-gray-100 dark:hover:bg-gray-800 {{ $currentLocale === $localeCode ? 'bg-gray-100 dark:bg-gray-800' : '' }}"
            wire:navigate
        >
            <span class="text-2xl">{{ $localeData['flag'] }}</span>
            <div class="flex-1">
                <div class="font-medium text-gray-900 dark:text-gray-100">
                    {{ $localeData['native'] }}
                </div>
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    {{ $localeData['name'] }}
                </div>
            </div>
            @if($currentLocale === $localeCode)
                <svg class="h-5 w-5 text-primary-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
            @endif
        </a>
    @endforeach
</div>
