@forelse ($activities as $log)
    <div class="flex items-start gap-3 py-3 @if (! $loop->last) border-b border-gray-200 dark:border-gray-700 @endif">
        <div class="flex-shrink-0 mt-0.5">
            <x-filament::icon icon="heroicon-o-user-circle" class="w-5 h-5 text-gray-400" />
        </div>
        <div class="min-w-0 flex-1">
            <p class="text-sm text-gray-900 dark:text-gray-100">
                <span class="font-medium">{{ $log['user_name'] }}</span>
                {{ $log['jenis_aktivitas'] }}
                <span class="text-gray-500 dark:text-gray-400">{{ $log['nama_modul'] }}</span>
            </p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $log['waktu'] }}</p>
        </div>
    </div>
@empty
    <div class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
        Belum ada aktivitas tercatat.
    </div>
@endforelse
