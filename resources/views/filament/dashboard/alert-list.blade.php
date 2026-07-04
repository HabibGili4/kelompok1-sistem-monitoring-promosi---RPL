@forelse ($alerts as $alert)
    <div class="flex items-start gap-3 py-3 @if (! $loop->last) border-b border-gray-200 dark:border-gray-700 @endif">
        <div class="flex-shrink-0 mt-0.5">
            @if ($alert['urgency'] === 'high')
                <x-filament::icon icon="heroicon-o-exclamation-circle" class="w-5 h-5 text-danger-500" />
            @else
                <x-filament::icon icon="heroicon-o-clock" class="w-5 h-5 text-warning-500" />
            @endif
        </div>
        <div class="min-w-0 flex-1">
            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $alert['campaign'] }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $alert['message'] }}</p>
        </div>
    </div>
@empty
    <div class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
        Tidak ada alert saat ini.
    </div>
@endforelse
